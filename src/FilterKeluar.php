<?php
/**
 * FilterKeluar Class
 * Digunakan untuk memfilter data pengeluaran 
 * berdasarkan tanggal dan username
 */
class FilterKeluar {
    private $koneksi;
    
    public function __construct($koneksi = null) {
        $this->koneksi = $koneksi;
    }
    
    /**
     * Memformat data pengeluaran untuk display
     * @param array $pengeluaran - Data pengeluaran
     * @return array - Data yang sudah diformat dengan total
     */
    public function formatPengeluaran($pengeluaran) {
        $formattedData = [];
        $totalJumlah = 0;
        $i = 1;
        
        foreach ($pengeluaran as $row) {
            $jumlah = $row["jumlah"];
            $konversiJumlah = str_replace('.', '', $jumlah);
            $hasilJumlah = number_format((int)$konversiJumlah, 0, ',', '.');
            
            $formattedData[] = [
                'no' => $i,
                'id' => $row["id"],
                'tanggal' => $row["tanggal"],
                'nama' => $row["nama"],
                'kategori' => $row["kategori"],
                'jumlah_formatted' => $hasilJumlah,
                'jumlah_raw' => $konversiJumlah
            ];
            
            $totalJumlah += (int)$konversiJumlah;
            $i++;
        }
        
        $hasilTotal = number_format($totalJumlah, 0, ',', '.');
        
        return [
            'data' => $formattedData,
            'total' => $hasilTotal,
            'total_raw' => $totalJumlah,
            'count' => count($formattedData)
        ];
    }
    
    /**
     * Mengkonversi nilai jumlah ke format Indonesia
     * @param string $jumlah - Nilai jumlah
     * @return string - Nilai terformat
     */
    public function konversiJumlah($jumlah) {
        $konversiJumlah = str_replace('.', '', $jumlah);
        return number_format((int)$konversiJumlah, 0, ',', '.');
    }
    
    /**
     * Cek apakah filter valid
     * @param mixed $filter
     * @return bool
     */
    public function isFilterValid($filter) {
        return isset($filter) && !empty($filter);
    }
}
