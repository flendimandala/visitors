<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Visitor;
use App\Models\Visit;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class VisitorController extends Controller
{
    /**
     * Menampilkan halaman scan KTP.
     */
    public function index(): View
    {
        $activeVisits = Visit::with('visitor')
            ->whereNull('check_out')
            ->whereDate('check_in', Carbon::today())
            ->orderBy('check_in', 'desc')
            ->get();

        return view('scan', compact('activeVisits'));
    }

    /**
     * Memproses foto KTP (Simulasi OCR).
     */
    public function processOcr(Request $request): View|RedirectResponse
    {
        $request->validate([
            'ktp_image' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        try {
            $path = $request->file('ktp_image')->store('ktp_images', 'public');

            $ocrData = [
                'nik'            => '3201010101010001',
                'nama'           => 'BUDI SANTOSO',
                'ttl'            => 'PALEMBANG, 12-05-1990',
                'jenis_kelamin'  => 'Laki-laki',
                'alamat'         => 'JL. KERTAPATI NO. 10',
                'rt'             => '001',
                'rw'             => '002',
                'kelurahan_desa' => 'KERTAPATI',
                'kecamatan'      => 'KERTAPATI',
                'agama'          => 'ISLAM',
                'pekerjaan'      => 'WIRASWASTA',
                'foto_ktp'       => $path
            ];

            $visitor = Visitor::find($ocrData['nik']);

            return view('visit-form', compact('ocrData', 'visitor'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memproses gambar: ' . $e->getMessage());
        }
    }

    /**
     * Menyimpan data tamu dan log kunjungan.
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Validasi Input Ketat
        $request->validate([
            'nik' => 'required|numeric|digits:16', // Wajib angka & tepat 16 digit
            'nama' => 'required|string|max:255',
            'instansi' => 'required|string|min:3',
            'tujuan' => 'required|string|min:5',
            'foto_ktp' => 'required|string',
        ], [
            'nik.digits' => 'NIK harus berjumlah tepat 16 digit.',
            'nik.numeric' => 'NIK hanya boleh berisi angka.',
            'instansi.required' => 'Asal instansi wajib diisi.',
            'tujuan.required' => 'Tujuan kunjungan minimal 5 karakter.',
        ]);

        // 2. Simpan atau Update Data Pengunjung
        $visitor = Visitor::updateOrCreate(
            ['nik' => $request->nik],
            [
                'nama' => strtoupper($request->nama), // Paksa uppercase di backend
                'ttl' => $request->ttl,
                'jenis_kelamin' => $request->jenis_kelamin,
                'alamat' => $request->alamat,
                'rt' => $request->rt,
                'rw' => $request->rw,
                'kelurahan_desa' => $request->kelurahan_desa,
                'kecamatan' => $request->kecamatan,
                'agama' => $request->agama,
                'pekerjaan' => $request->pekerjaan,
                'foto_ktp' => $request->foto_ktp,
            ]
        );

        // 3. Simpan Log Kunjungan
        Visit::create([
            'visitor_nik' => $visitor->nik,
            'instansi' => $request->instansi,
            'tujuan' => $request->tujuan,
            'check_in' => now(),
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('scan.index')->with('success', 'Tamu ' . $visitor->nama . ' berhasil didaftarkan!');
    }

    public function checkout($id): RedirectResponse
    {
        $visit = Visit::findOrFail($id);
        $visit->update([
            'check_out' => Carbon::now()
        ]);

        return redirect()->route('dashboard')->with('success', 'Tamu berhasil Check-Out.');
    }

    public function export()
    {
        $fileName = 'Laporan_Tamu_' . date('Y-m-d') . '.csv';
        $visits = Visit::with('visitor')->orderBy('check_in', 'desc')->get();

        $headers = array(
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

        $columns = array('Tanggal', 'Jam Masuk', 'Jam Keluar', 'Nama Tamu', 'NIK', 'Instansi', 'Tujuan');

        $callback = function () use ($visits, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($visits as $visit) {
                fputcsv($file, array(
                    Carbon::parse($visit->check_in)->format('d-m-Y'),
                    Carbon::parse($visit->check_in)->format('H:i'),
                    $visit->check_out ? Carbon::parse($visit->check_out)->format('H:i') : '-',
                    $visit->visitor->nama,
                    $visit->visitor->nik,
                    $visit->instansi,
                    $visit->tujuan,
                ));
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf()
    {
        $visits = Visit::with('visitor')->orderBy('check_in', 'desc')->get();
        $pdf = Pdf::loadView('visits-pdf', compact('visits'));
        return $pdf->stream('Laporan_Tamu_PTBA.pdf');
    }

    public function history(Request $request): View
    {
        $query = Visit::with('visitor');

        // Filter berdasarkan Nama/NIK (via relasi visitor) atau Instansi
        if ($request->has('search')) {
            $search = $request->get('search');
            $query->whereHas('visitor', function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%");
            })->orWhere('instansi', 'like', "%{$search}%");
        }

        // Filter berdasarkan Rentang Tanggal
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('check_in', [$request->start_date . ' 00:00:00', $request->end_date . ' 23:59:59']);
        }

        $visits = $query->orderBy('check_in', 'desc')->paginate(15);

        return view('history', compact('visits'));
    }
}
