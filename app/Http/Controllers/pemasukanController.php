<?php

namespace App\Http\Controllers;

use App\Models\bank;
use App\Models\pemasukan;
use App\Models\siswa;
use \Carbon\Carbon;
use Illuminate\Http\Request;
use \DateTime;
use App\Services\WaService;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\Facades\DataTables;
use function Livewire\Volt\updated;

class pemasukanController extends Controller
{
    //
    public function index()
    {

        // $pemasukans = pemasukan::with('siswa')->get();
        // $siswas = siswa::with('kelas')->get();
        return view('pages.pemasukan.index');
    }


    public function serverside(Request $request)
    {

        if ($request->ajax()) {
            $data = pemasukan::with('siswa.kelas')->latest()->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('teller', function ($row) {
                    return $row->user->name;
                })
                ->addColumn('action', function ($row) {
                    $btn = '<td class="flex items-center">
                            <a href="' . route('pemasukan.show', $row->id) . '"
                                class="text-blue-500 hover:text-blue-700 mr-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20"
                                    fill="currentColor">
                                    <path
                                        d="M10 3C5.58 3 2.05 6.11 1 10c1.05 3.89 4.58 7 9 7s7.95-3.11 9-7c-1.05-3.89-4.58-7-9-7zm0 12a5 5 0 110-10 5 5 0 010 10zm0-8a3 3 0 100 6 3 3 0 000-6z" />
                                </svg>
                            </a>
                        </td>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

    }

    public function show($id)
    {
        $pemasukan = pemasukan::with('siswa.kelas')->findOrFail($id);
        $siswas = siswa::with('kelas')->get();
        return view('pages.pemasukan.show', compact('pemasukan', 'siswas'));
    }

    public function create()
    {
        $siswas = siswa::with('kelas')->get();
        return view('pages.pemasukan.create', compact('siswas'));
    }
    public function store(Request $request)
    {

        try {
            $request->merge([
                'jumlah' => preg_replace('/\D/', '', $request->jumlah),
                'spp' => preg_replace('/\D/', '', $request->spp),
                'tabungan' => preg_replace('/\D/', '', $request->tabungan),
                'dpp' => preg_replace('/\D/', '', $request->dpp),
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
                'konsumsi' => 'nullable|numeric',
                'operasional' => 'nullable|numeric',
                'dpp_mahad' => 'nullable|numeric',
                'jas' => 'nullable|numeric',
                'keterangan' => 'nullable|string',
                'kesehatan' => 'nullable|numeric',
                'kitab' => 'nullable|numeric',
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

            $pembayaran = pemasukan::where('siswa_id', $request->siswa_id)
                ->whereMonth('pembayaran_bulan', $bulan)
                ->whereYear('pembayaran_bulan', $tahun)
                ->count();


            $validated['dpp'] = $request->dpp !== "" ? $request->dpp : 0;
            $validated['spp'] = $request->spp !== "" ? $request->spp : 0;
            $validated['tabungan'] = $request->tabungan !== "" ? $request->tabungan : 0;
            $validated['mahad'] = $request->mahad !== "" ? $request->mahad : 0;
            $validated['konsumsi'] = $request->konsumsi ?? 0;
            $validated['operasional'] = $request->operasional ?? 0;
            $validated['dpp_mahad'] = $request->dpp_mahad ?? 0;
            $validated['jas'] = $request->jas ?? 0;
            $validated['kesehatan'] = $request->kesehatan ?? 0;
            $validated['kitab'] = $request->kitab ?? 0;


            // dd($validated);
            $paymentTypes = ['spp' => 'spp', 'dpp' => 'dpp', 'tabungan' => 'tabungan'];

            foreach ($paymentTypes as $key => $type) {
                $newSaldo = 0;
                if ($request->$key !== null) {

                    $current = bank::where('jenis', $type)->first();
                    $newSaldo = (int) $validated[$key] + (int) $current->saldo;
                    bank::where('jenis', $type)->update(['saldo' => $newSaldo]);
                }
            }
            // dd($pembayaran);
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
                . "- DPP       : Rp. " . number_format($validated['dpp'], 0, ',', '.') . ".\n"
                . "- SPP       : Rp. " . number_format($validated['spp'], 0, ',', '.') . ".\n"
                . "- Tabungan  : Rp. " . number_format($validated['tabungan'], 0, ',', '.') . ".\n"


                . "🙏 *Terima kasih* atas pembayarannya.\n"
                . "Silakan hubungi pihak madrasah jika ada pertanyaan lebih lanjut.\n\n"
                . "Wassalamu'alaikum Warahmatullahi Wabarakatuh.";

            // $wa = new WaService();
            // $wa->sendMessage($no_hp->no_hp_wali, $message);
        } catch (ValidationException $e) {

        }


        return redirect()->route('pemasukan.index')->with([
            'success' => 'Pemasukan berhasil ditambahkan.',
            'action' => 'create',
        ]);
    }

    public function update(Request $request, $id)
    {
        try {
            $request->merge([
                'jumlah' => preg_replace('/\D/', '', $request->jumlah),
                'spp' => preg_replace('/\D/', '', $request->spp),
                'tabungan' => preg_replace('/\D/', '', $request->tabungan),
                'dpp' => preg_replace('/\D/', '', $request->dpp),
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
                'jumlah' => 'nullable|numeric',
                'dpp' => 'nullable|numeric',
                'spp' => 'nullable|numeric',
                'mahad' => 'nullable|numeric',
                'tabungan' => 'nullable|numeric',
                'konsumsi' => 'nullable|numeric',
                'operasional' => 'nullable|numeric',
                'dpp_mahad' => 'nullable|numeric',
                'keterangan' => 'nullable|string',
                'jas' => 'nullable|numeric',
                'kesehatan' => 'nullable|numeric',
                'kitab' => 'nullable|numeric',
                'metode_pembayaran' => 'required',
                'pembayaranKe' => 'required|numeric',
                'pembayaran_bulan' => 'required|date_format:Y-m',
                'tanggal_bayar' => 'required|date_format:Y-m-d'
            ]);


            $existingPemasukan = pemasukan::findOrFail($id);
            $validated['dpp'] = $request->dpp !== "" ? $request->dpp : 0;
            $validated['spp'] = $request->spp !== "" ? $request->spp : 0;
            $validated['mahad'] = $request->mahad !== "" ? $request->mahad : 0;
            $validated['tabungan'] = $request->tabungan !== "" ? $request->tabungan : 0;
            $validated['konsumsi'] = $request->konsumsi !== "" ? $request->konsumsi : 0;
            $validated['operasional'] = $request->operasional !== "" ? $request->operasional : 0;
            $validated['dpp_mahad'] = $request->dpp_mahad !== "" ? $request->dpp_mahad : 0;
            $validated['jas'] = $request->jas !== "" ? $request->jas : 0;
            $validated['kesehatan'] = $request->kesehatan !== "" ? $request->kesehatan : 0;
            $validated['kitab'] = $request->kitab !== "" ? $request->kitab : 0;


            if ($request->jumlah != $existingPemasukan->jumlah) {

                $banks = bank::all();
                foreach ($banks as $bank) {
                    $adjustment = match ($bank->jenis) {
                        'DPP' => $request->dpp !== "" ? $request->dpp : 0,
                        'SPP' => $request->spp !== "" ? $request->spp : 0,
                        'Tabungan' => $request->tabungan !== "" ? $request->tabungan : 0,
                        'Mahad' => $request->mahad !== "" ? $request->mahad : 0,
                        'Konsumsi' => $request->konsumsi !== "" ? $request->konsumsi : 0,
                        'Operasional' => $request->operasional !== "" ? $request->operasional : 0,
                        'DPP Mahad' => $request->dpp_mahad !== "" ? $request->dpp_mahad : 0,
                        'Jas' => $request->jas !== "" ? $request->jas : 0,
                        'Kesehatan' => $request->kesehatan !== "" ? $request->kesehatan : 0,
                        'Kitab' => $request->kitab !== "" ? $request->kitab : 0,
                        default => null,
                    };

                    if ($adjustment !== null) {
                        $newSaldo = $bank->saldo + $adjustment;
                        bank::where('id', $bank->id)->update(['saldo' => $newSaldo]);
                    }
                }
            }

            $date = DateTime::createFromFormat('Y-m', $validated['pembayaran_bulan']);
            $validated['pembayaran_bulan'] = $date->format('Y-m-01');
            pemasukan::where('id', $id)->update($validated);
        } catch (ValidationException $e) {
            dd($e->errors()); // This will show you what failed in validation
        }



        return redirect()->route('pemasukan.show', $id)->with([
            'success' => 'Pemasukan berhasil diperbarui.',
            'action' => 'update'
        ]);
    }

    public function calender(string $id, string $jenis)
    {
        return view('pages.pemasukan.calender.index', compact('id', 'jenis'));
    }

    public function rekap(string $id, string $jenis, string $tanggal)
    {
        return view('pages.pemasukan.rekap.rekap', compact('id', 'jenis', 'tanggal'));
    }
}
