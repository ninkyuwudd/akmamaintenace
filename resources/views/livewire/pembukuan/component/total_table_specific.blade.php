<div class="mb-4 p-5 bg-white dark:bg-zinc-700 rounded-lg shadow-md">
    <table class="dataTableClass_simple w-full text-sm text-left text-gray-500 dark:text-gray-400"
        style="width:100%">

        <thead>
            <tr>
                <th style="padding: 10px;"></th>
          
                <th style="padding: 10px;">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="padding: 4px; font-weight: bold;">SALDO AWAL</td>
              
                <td style="padding: 4px; font-weight: bold;">
                    {{ toRupiah($totalJumlahSaldoAwal) }}</td>

            </tr>

            <tr>
                <td style="padding: 4px; font-weight: bold;">PENERIMAAN</td>
               
                <td style="padding: 4px; font-weight: bold;">
                    {{ toRupiah($totalSemuaPemasukan) }}</td>

            </tr>

            <tr>
                <td style="padding: 4px; font-weight: bold;">PENGELUARAN</td>
           
                <td style="padding: 4px; font-weight: bold;">
                    {{ toRupiah($totalSemuaPengeluaran) }}</td>

            </tr>

            <tr>
                <td style="padding: 4px; font-weight: bold;">SALDO KAS</td>
               
                <td style="padding: 4px; font-weight: bold;">
                    {{ toRupiah($totalJumlahSaldoAwal + $totalSemuaPemasukan - $totalSemuaPengeluaran) }}</td>

            </tr>

        </tbody>
    </table>
</div>