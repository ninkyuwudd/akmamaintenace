<?php

namespace App\Livewire\Siswa;

use App\Models\hargaKelas;
use App\Models\kelas;
use App\Models\siswa;
use App\Models\pemasukan;
use Livewire\Component;

class Detail extends Component
{
    public $dataSiswa;
    public $kelas;
    public $siswas;
    public $data_kelas;
    public $jenis_kelas;
    public $selectedTingkatan;
    public $selectedKelas;
    public $selectedStatus;
    public $openModal;
    public $totalDpp;
    public $statusDpp;
    public $totalDaftar;
    public $statusDaftar;
    public $pemasukanDpp;
    public $pemasukanDaftarUlangMahad;
    public $hargaPerkelas;
    public $allPemasukan;


    public function mount($id)
    {
        $this->dataSiswa = siswa::with('kelas')->find($id);
        $pemasukan = pemasukan::with('siswa.kelas')->where('siswa_id', $id)->get();
        $this->allPemasukan = $pemasukan;
        $this->pemasukanDpp = $pemasukan->where('dpp', '!=', 0);
        $this->pemasukanDaftarUlangMahad = $pemasukan->filter(function ($item) {
            return $item->dpp_mahad != 0 || $item->jas != 0 || $item->kesehatan != 0 || $item->kitab != 0;
        });
        
       
        $this->hargaPerkelas = hargaKelas::where('tingkatan', 'Semua Tingkat')->pluck('target_mahad')->first();
        

    
        $this->totalDpp = 0;
        foreach ($pemasukan as $item) {
            
            $this->totalDpp += (int)$item->dpp;
        }


        $this->totalDaftar = 0;
        foreach ($this->pemasukanDaftarUlangMahad as $item) {
            $this->totalDaftar += (int)$item->dpp_mahad + (int)$item->jas + (int)$item->kesehatan + (int)$item->kitab;
        }

        if($this->totalDaftar < $this->dataSiswa->du_mahad){ 
            $this->statusDaftar = 'Kurang -' . toRupiah(($this->dataSiswa->du_mahad - $this->totalDaftar));
        } elseif ($this->totalDaftar == $this->dataSiswa->du_mahad) {
            $this->statusDaftar = 'Lunas';
        } elseif ($this->totalDaftar > $this->dataSiswa->du_mahad) {
            $this->statusDaftar = 'Lebih + ' . toRupiah(abs($this->totalDaftar - $this->dataSiswa->du_mahad));
        } 
        else {
            $this->statusDaftar = 'Belum Membayar';
        }
     

        if($this->totalDpp < $this->dataSiswa->dpp){ 
            $this->statusDpp = 'Kurang -' . toRupiah(($this->dataSiswa->dpp - $this->totalDpp));
        } elseif ($this->totalDpp == $this->dataSiswa->dpp) {
            $this->statusDpp = 'Lunas';
        } elseif ($this->totalDpp > $this->dataSiswa->dpp) {
            $this->statusDpp = 'Lebih + ' . toRupiah(abs($this->totalDpp - $this->dataSiswa->dpp));
        } 
        else {
            $this->statusDpp = 'Belum Membayar';
        }
        $this->kelas = kelas::select('tingkatan')->distinct()->pluck('tingkatan');
        $this->siswas = siswa::all();
        $this->data_kelas = kelas::all();
        $this->jenis_kelas = kelas::where('tingkatan', $this->dataSiswa->kelas?->tingkatan)->get() ;
        $this->selectedKelas = $this->dataSiswa->kelas?->kelas;
        $this->selectedTingkatan = $this->dataSiswa->kelas?->tingkatan;
        $this->selectedStatus = $this->dataSiswa->status;
        $this->openModal = false;
        // dd($id,$this->dataSiswa, $this->kelas);
    }


    public function updatedselectedTingkatan($value)
    {
        $this->jenis_kelas = kelas::where('tingkatan', $value)->get();
    }

    public function openedModalForm()
    {
        $this->openModal = true;
    }

    public function render()
    {
        return view('livewire.siswa.detail');
    }
}
