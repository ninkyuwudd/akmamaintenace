<x-layouts.app :title="__('Rekap Data Pemasukan')">
    
   <livewire:pemasukan.rekap :id="$id" :jenis="$jenis" :tanggal="$tanggal" />
    {{-- <livewire:pemasukan.testing-detail :id="$pemasukan->id"/> --}}
</x-layouts.app>
