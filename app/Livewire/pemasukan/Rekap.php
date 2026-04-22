<?php

namespace App\Livewire\Pemasukan;

use App\Models\pemasukan as ModelsPemasukan;
use App\Models\siswa;
use DateTime;
use Livewire\Component;

class Rekap extends Component
{


    public $pemasukans;
    public $selectJenis;
    public $selectedMonth;
    public $selectedDate;
    public $selectedWeek;
    public $totalDataPemasukan;
    public $listDataTotal;


    public function mount($id, $jenis, $tanggal)
    {
        $this->selectJenis = $jenis;
        $this->selectedMonth = $jenis == "bulanan" ? $tanggal : date('Y-m', strtotime($tanggal));
        $this->selectedDate = $jenis == "harian" ?  $tanggal : date('Y-m-d', strtotime($tanggal));
        $this->selectedWeek = $jenis == "mingguan" ? $tanggal : date('o-\WW', strtotime($tanggal));

        // $this->pemasukans = ModelsPemasukan::with('siswa')
        // ->where("kategori", 'umum')
        // ->get();

        if ($jenis == "harian") {

            $this->pemasukans = ModelsPemasukan::with('siswa.kelas')
                ->where("kategori", 'umum')
                ->whereDate('created_at', $tanggal)
                ->get();
        } else if ($jenis == "bulanan") {
            $this->pemasukans = ModelsPemasukan::with('siswa.kelas')
                ->where("kategori", 'umum')
                ->whereMonth('created_at', '=', date('m', strtotime($tanggal)))
                ->whereYear('created_at', '=', date('Y', strtotime($tanggal)))
                ->get();
        } else {
            $rangeDate = $this->formarWeekly();
            $this->pemasukans = ModelsPemasukan::with('siswa')->where("kategori", 'umum')->whereBetween('created_at', [$rangeDate[0], $rangeDate[1]])->get();
        }

        $totalSppTunai = 0;
        $totalSppNonTunai = 0;
        $totalDppTunai = 0;
        $totalDppNonTunai = 0;
        $totalTabunganTunai = 0;
        $totalTabunganNonTunai = 0;

        $totalDataTunai =  $this->pemasukans->where('metode_pembayaran', 'tunai');
        $totalDataNonTunai =  $this->pemasukans->where('metode_pembayaran', 'transfer');

        foreach ($totalDataTunai as $pemasukan) {
            // Assuming 'dpp', 'spp', and 'tabungan' are attributes on the 'siswa' relation
            $totalDppTunai += $pemasukan->dpp;
            $totalSppTunai += $pemasukan->spp;
            $totalTabunganTunai += $pemasukan->tabungan;
        }

        foreach ($totalDataNonTunai as $pemasukan) {
            // Assuming 'dpp', 'spp', and 'tabungan' are attributes on the 'siswa' relation
            $totalDppNonTunai += $pemasukan->dpp;
            $totalSppNonTunai += $pemasukan->spp;
            $totalTabunganNonTunai += $pemasukan->tabungan;
        }

        $this->listDataTotal = [
            'totalTunai' => [
                'dpp' => $totalDppTunai,
                'spp' => $totalSppTunai,
                'tabungan' => $totalTabunganTunai,
                'total' => $totalDppTunai + $totalSppTunai + $totalTabunganTunai
            ],
            'totalNonTunai' => [
                'dpp' => $totalDppNonTunai,
                'spp' => $totalSppNonTunai,
                'tabungan' => $totalTabunganNonTunai,
                'total' => $totalDppNonTunai + $totalSppNonTunai + $totalTabunganNonTunai
            ],
            'jumlahTunai' => $totalDppTunai + $totalSppTunai + $totalTabunganTunai,
            'jumlahNonTunai' => $totalDppNonTunai + $totalSppNonTunai + $totalTabunganNonTunai,
            'jumlahTotal' => ($totalDppTunai + $totalSppTunai + $totalTabunganTunai) + ($totalDppNonTunai + $totalSppNonTunai + $totalTabunganNonTunai)
        ];


        $totalDpp = 0;
        $totalSpp = 0;
        $totalTabungan = 0;

        foreach ($this->pemasukans as $pemasukan) {
            // Assuming 'dpp' and 'spp' are attributes on the 'siswa' relation
            $totalDpp += $pemasukan->dpp;
            $totalSpp += $pemasukan->spp;
            $totalTabungan += $pemasukan->tabungan;
        }

        $this->totalDataPemasukan = [
            'dpp' => $totalDpp,
            'spp' => $totalSpp,
            'tabungan' => $totalTabungan,
            'total' => $totalDpp + $totalSpp + $totalTabungan
        ];
    }

    public function formarWeekly()
    {
        $startOfWeek = new DateTime();
        // dd($this->selectedWeek);
        if (preg_match('/^\d{4}-W\d{2}$/', $this->selectedWeek)) {
            $startOfWeek->setISODate(substr($this->selectedWeek, 0, 4), substr($this->selectedWeek, 6));
        } else {

            $startOfWeek = $startOfWeek->format('o-\WW');
            // dd($startOfWeek,$this->selectedWeek);

            // $startOfWeek->setISODate(date('o'), date('W'));
        }
        $startDate = $startOfWeek->format('Y-m-d');

        // End of the week (Sunday)
        $endOfWeek = clone $startOfWeek;
        $endOfWeek->modify('+6 days');
        $endDate = $endOfWeek->format('Y-m-d');
        return [$startDate, $endDate];
    }

    public function updatedSelectedDate()
    {
        return redirect()->route('pemasukan.rekap', ['id' => 'all', 'jenis' => $this->selectJenis, 'tanggal' => $this->selectedDate != "" ? $this->selectedDate : date('Y-m-d')]);
    }

    public function updatedSelectedWeek()
    {
        return redirect()->route('pemasukan.rekap', ['id' => 'all', 'jenis' => $this->selectJenis, 'tanggal' => $this->selectedWeek != "" ? $this->selectedWeek : date('o-\WW')]);
    }

    public function updatedSelectedMonth()
    {
        return redirect()->route('pemasukan.rekap', ['id' => 'all', 'jenis' => $this->selectJenis, 'tanggal' => $this->selectedMonth != "" ? $this->selectedMonth : date('Y-m')]);
    }

    public function submitSelectedDate()
    {
        if ($this->selectJenis == "harian") {
            // dd($this->selectedDate,'2025-07-01');
            $this->pemasukans = ModelsPemasukan::with('siswa')
                ->where("kategori", 'umum')
                ->whereDate('created_at', $this->selectedDate)
                ->get();
            return redirect()->route('pemasukan.rekap', ['id' => 'all', 'jenis' => $this->selectJenis, 'tanggal' => $this->selectedDate]);
        } else if ($this->selectJenis == "bulanan") {
            $this->pemasukans = ModelsPemasukan::with('siswa')
                ->where("kategori", 'umum')
                ->whereMonth('created_at', '=', date('m', strtotime($this->selectedMonth)))
                ->whereYear('created_at', '=', date('Y', strtotime($this->selectedMonth)))
                ->get();
            return redirect()->route('pemasukan.rekap', ['id' => 'all', 'jenis' => $this->selectJenis, 'tanggal' => $this->selectedMonth]);
        } else if ($this->selectJenis == "mingguan") {
            $rangeDate = $this->formarWeekly();
            $this->pemasukans = ModelsPemasukan::with('siswa')->where("kategori", 'umum')->whereBetween('created_at', [$rangeDate[0], $rangeDate[1]])->get();
            return redirect()->route('pemasukan.rekap', ['id' => 'all', 'jenis' => $this->selectJenis, 'tanggal' => $this->selectedDate]);
        }
    }


    public function updatedSelectJenis()
    {

        if ($this->selectJenis === 'mingguan') {
            return redirect()->route('pemasukan.rekap', ['id' => 'all', 'jenis' => $this->selectJenis, 'tanggal' => $this->selectedWeek]);
        } elseif ($this->selectJenis === 'bulanan') {

            return redirect()->route('pemasukan.rekap', ['id' => 'all', 'jenis' => $this->selectJenis, 'tanggal' => $this->selectedMonth]);
        } elseif ($this->selectJenis === 'harian') {

            return redirect()->route('pemasukan.rekap', ['id' => 'all', 'jenis' => $this->selectJenis, 'tanggal' => $this->selectedDate]);
        }
    }





    public function render()
    {
        return view('livewire.pemasukan.rekap');
    }
}
