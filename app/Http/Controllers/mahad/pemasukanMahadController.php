<?php

namespace App\Http\Controllers\mahad;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DateTime;
use App\Models\pemasukan;
use App\Models\bank;
use App\Models\siswa;
use App\Services\WaService;
use Illuminate\Validation\ValidationException;

class pemasukanMahadController extends Controller
{
    public function index()
    {
        return view('pages.mahad.pemasukan.index');
    }

    public function store(Request $request)
    {
try{
        $request->merge([
            'mahad' => preg_replace('/\D/', '', $request->mahad),

            'konsumsi' => preg_replace('/\D/', '', $request->konsumsi),
            'operasional' => preg_replace('/\D/', '', $request->operasional),
            'dpp_mahad' => preg_replace('/\D/', '', $request->dpp_mahad),
            'jas' => preg_replace('/\D/', '', $request->jas),
            'kesehatan' => preg_replace('/\D/', '', $request->kesehatan),
            'kitab' => preg_replace('/\D/', '', $request->kitab),

        ]);

        $validated = $request->validate([
            'siswa_id' => 'required',
            'user_id' => 'required',
            'kategori' => 'required',
            'jumlah' => 'nullable|numeric',
            'dpp' => 'nullable|numeric',
            'spp' => 'nullable|numeric',
            'tabungan' => 'nullable|numeric',
            'mahad' => 'nullable|numeric',
            'tabungan' => 'nullable|numeric',
            'konsumsi' => 'nullable|numeric',
            'operasional' => 'nullable|numeric',
            'dpp_mahad' => 'nullable|numeric',
            'jas' => 'nullable|numeric',
            'kesehatan' => 'nullable|numeric',
            'kitab' => 'nullable|numeric',
            'keterangan' => 'nullable|string|max:255',
            'metode_pembayaran' => 'required',
            'pembayaran_bulan' => 'required|date_format:Y-m',
            'tanggal_bayar' => 'required|date_format:Y-m-d'
        ]);


        // Set the date to the first day of the month
        $date = DateTime::createFromFormat('Y-m', $validated['pembayaran_bulan']);
        $validated['pembayaran_bulan'] = $date->format('Y-m-01');

        // Ambil bulan dan tahun dari tanggal input
        $bulan = $date->format('m');
        $tahun = $date->format('Y');


        $validated['dpp'] = $request->dpp ?? 0;
        $validated['spp'] = $request->spp ?? 0;
        $validated['mahad'] = $request->mahad !== "" ? $request->mahad  :0 ;
        $validated['jumlah'] = $request->jumlah ?? 0;
        $validated['tabungan'] = $request->tabungan ?? 0;
        $validated['konsumsi'] = $request->konsumsi !== "" ? $request->konsumsi : 0;
        $validated['operasional'] = $request->operasional !== "" ? $request->operasional : 0;
        $validated['dpp_mahad'] = $request->dpp_mahad !== "" ? $request->dpp_mahad : 0;
        $validated['jas'] = $request->jas !== "" ? $request->jas : 0;
        $validated['kesehatan'] = $request->kesehatan !== "" ? $request->kesehatan : 0;
        $validated['kitab'] = $request->kitab !== "" ? $request->kitab : 0;

        $pembayaran = pemasukan::where('siswa_id', $request->siswa_id)->where('kategori', 'mahad')
            ->whereMonth('pembayaran_bulan', $bulan)
            ->whereYear('pembayaran_bulan', $tahun)
            ->count();

        // $bankMahad = bank::where('jenis', 'MAHAD')->first();
        // $totalDana = $bankMahad->jumlah + $request->mahad;
        // bank::where('jenis', 'MAHAD')->update(['saldo' => $totalDana]);
        $paymentTypes = ['konsumsi' => 'Konsumsi', 'operasional' => 'Operasional', 'dpp_mahad' => 'DPP Mahad' , 'jas' => 'Jas', 'kesehatan' => 'Kesehatan', 'kitab' => 'Kitab'];

        foreach ($paymentTypes as $key => $type) {
            $newSaldo = 0;
            if ($request->$key !== null) {

                $current = bank::where('jenis', $type)->first();
                $newSaldo = (int)$validated[$key] + (int)$current->saldo;
                bank::where('jenis', $type)->update(['saldo' => $newSaldo]);
            }
        }

        $validated['pembayaranKe'] = $pembayaran + 1;
        pemasukan::create($validated);

        $no_hp = siswa::where('id', $request->siswa_id)->first();
            $message = "*📌 Konfirmasi Pembayaran Siswa*\n\n"
                . "👨‍👩‍👧 *Wali Murid*.\n"
                . "Assalamu'alaikum Warahmatullahi Wabarakatuh,\n\n"

                . "Telah dilakukan pembayaran oleh putra/putri Bapak/Ibu dengan detail sebagai berikut:\n\n"

                . "👤 *Nama Siswa:* {$no_hp->nama}.\n"
                . "🏫 *Kelas:* {$no_hp->kelas->tingkatan} {$no_hp->kelas->kelas}.\n\n"

                . "💳 *Rincian Pembayaran:*\n"
                . "- Ma'had    : Rp. " . number_format($validated['mahad'], 0, ',', '.') . ".\n\n"

                . "🙏 *Terima kasih* atas pembayarannya.\n"
                . "Silakan hubungi pihak madrasah jika ada pertanyaan lebih lanjut.\n\n"
                . "Wassalamu'alaikum Warahmatullahi Wabarakatuh.";

            $wa = new WaService();
            $wa->sendMessage($no_hp->no_hp_wali, $message);

        return redirect()->route('mahad.pemasukan.index')->with([
            'success' => 'Pemasukan berhasil ditambahkan.',
            'action' => 'create',
        ]);
    } catch (ValidationException $e) {
        // dd($e->errors()); // This will show you what failed in validation
    }
    }



    public function show($id)
    {
        // Logic to show pemasukan details
        // ...
        return view('mahad.pemasukan.show', compact('id'));
    }
}
