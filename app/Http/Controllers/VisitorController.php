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
        // Mengambil tamu yang check_in hari ini dan belum check_out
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
        // Validasi file
        $request->validate([
            'ktp_image' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        try {
            // 1. Simpan Gambar KTP ke folder storage/app/public/ktp_images
            $path = $request->file('ktp_image')->store('ktp_images', 'public');

            /** * 2. LOGIKA OCR (Simulasi)
             * Data ini nantinya diisi oleh hasil ekstraksi API OCR.
             */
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

            // 3. Cek apakah NIK sudah pernah terdaftar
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
        // 1. Validasi Input
        $request->validate([
            'nik' => 'required|string|size:16',
            'nama' => 'required|string',
            'instansi' => 'required|string',
            'tujuan' => 'required|string',
        ]);

        // 2. Simpan atau Update Data Pengunjung (Tabel visitors)
        $visitor = Visitor::updateOrCreate(
            ['nik' => $request->nik],
            [
                'nama' => $request->nama,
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

        // 3. Simpan Log Kunjungan (Tabel visits)
        Visit::create([
            'visitor_nik' => $visitor->nik,
            'instansi' => $request->instansi,
            'tujuan' => $request->tujuan,
            'check_in' => now(), // Mencatat jam masuk sekarang
            'user_id' => auth()->id(), // Security yang bertugas
        ]);

        return redirect()->route('scan.index')->with('success', 'Tamu ' . $visitor->nama . ' berhasil didaftarkan!');
    }

    public function checkout($id): RedirectResponse
    {
        $visit = Visit::findOrFail($id);
        $visit->update([
            'check_out' => Carbon::now()
        ]);

        return redirect()->route('scan.index')->with('success', 'Tamu berhasil Check-Out.');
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

        // Ganti ->download() menjadi ->stream()
        // 'browser' di sini adalah nama file default jika user klik icon save di previewer
        return $pdf->stream('Laporan_Tamu_PTBA.pdf');
    }
}
