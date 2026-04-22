<div class="text-sm text-left text-gray-500 dark:text-gray-400" style="color: black;">
    <table style="font-family: 'Times New Roman', Times, serif;">
        <thead>
            <tr>
                <th style="padding: 4px; border: 1px solid black; color: black;"></th>
        
                <th style="padding: 4x; border: 1px solid black; color: black;">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="padding: 4px; font-weight: bold; border: 1px solid black; color: black;">SALDO AWAL</td>
              
                <td style="padding: 4px; font-weight: bold; border: 1px solid black; color: black;">
                    {{ toRupiah($totalJumlahSaldoAwal) }}</td>
            </tr>
            <tr>
                <td style="padding: 4px; font-weight: bold; border: 1px solid black; color: black;">PENERIMAAN</td>
               
                <td style="padding: 4px; font-weight: bold; border: 1px solid black; color: black;">
                    {{ toRupiah($totalSemuaPemasukan) }}</td>
            </tr>
            <tr>
                <td style="padding: 4px; font-weight: bold; border: 1px solid black; color: black;">PENGELUARAN</td>
              
                <td style="padding: 4px; font-weight: bold; border: 1px solid black; color: black;">
                    {{ toRupiah($totalSemuaPengeluaran) }}</td>
            </tr>
            <tr>
                <td style="padding: 4px; font-weight: bold; border: 1px solid black; color: black;">SALDO KAS</td>
               
                <td style="padding: 4px; font-weight: bold; border: 1px solid black; color: black;">
                    {{ toRupiah($totalJumlahSaldoAwal + $totalSemuaPemasukan - $totalSemuaPengeluaran) }}</td>
            </tr>
        </tbody>
    </table>
</div>