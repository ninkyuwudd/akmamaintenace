<?php

namespace App\Livewire\pemasukan;

use App\Models\pemasukan as ModelsPemasukan;
use App\Models\siswa;
use Livewire\Component;

class Pemasukan extends Component
{

    public $data_siswas;
    public $kelas;
    public $openModal;
    public $openDropdown;
    public $search;
    public $selectedSiswaInfo;
    public $siswaId;
    // public $jumlah;

    public function mount()
    {
        $this->data_siswas = siswa::whereHas('kelas', function ($query) {
            $query->where('tingkatan', "10");
        })
            ->with('kelas') // load related kelas normally
            ->get(); // make sure 'kelas' is the relationship name
        $this->kelas = "10";
        $this->openModal = false;
        $this->openDropdown = false;
        $this->selectedSiswaInfo = '';
        $this->siswaId = '';
        // $this->search = '';
        // $this->jumlah = '';

    }
    public function calenderPage()
    {
        return redirect()->route('pemasukan.calender', ['id'=>'all','jenis'=>'umum']);
    }
    public function openedModalForm()
    {
        $this->openModal = true;
    }

    public function openedDropdown()
    {
        $this->openDropdown = $this->openDropdown ? false : true;
    }


    public function updatedSearch()
    {
        $allSiswas = siswa::with('kelas')->get();

        $this->data_siswas =  $allSiswas->filter(function ($siswa) {
        // 1. First, check if it matches the selected Tingkatan (Level)
        $matchTingkatan = $siswa->kelas->tingkatan == $this->kelas;

        // 2. Then, check the Search criteria (Nama, NIS, or Tingkatan+Kelas)
        $searchTerm = strtolower($this->search);
        
        // Build the concatenated string manually for the search
        $fullKelasName = strtolower($siswa->kelas->tingkatan . $siswa->kelas->kelas);

        $matchSearch = empty($this->search) || (
            str_contains(strtolower($siswa->nama), $searchTerm) ||
            str_contains(strtolower($siswa->nis), $searchTerm) ||
            str_contains($fullKelasName, $searchTerm)
        );

        return $matchTingkatan && $matchSearch;
    });
    }


    public function selectSiswa($id)
    {
        $siswa = Siswa::with('kelas')->findOrFail($id);
        $this->siswaId = $siswa->id;
        $this->selectedSiswaInfo = "{$siswa->nama} - {$siswa->nis} - {$siswa->kelas->tingkatan}{$siswa->kelas->kelas}";
        $this->openDropdown = $this->openDropdown ? false : true;
    }



    public function filterDataSiswa($tingkatan)
    {
        $allSiswas = siswa::with('kelas')->get();

        $this->data_siswas = $allSiswas->filter(function ($siswa) use ($tingkatan) {
        return $siswa->kelas->tingkatan == $tingkatan;
    });
        $this->kelas = $tingkatan;
    }


    public function filterDataAlumni(){
        $this->data_siswas = siswa::where('status','lulus')
        ->with('kelas') // load related kelas normally
        ->get();
        $this->kelas = "lulus";
    }

   



    public function render()
    {
        return view('livewire.pemasukan.pemasukan', [
            'pemasukans' => ModelsPemasukan::with('siswa')->where("kategori", 'umum')->get(),
            'siswas' => siswa::with('kelas')->get()
        ]);
    }
}
