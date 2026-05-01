<?php
/**
 * TambahPengeluaran Class
 * Digunakan untuk menambahkan data pengeluaran baru
 */
class TambahPengeluaran {
    private $koneksi;
    
    public function __construct($koneksi = null) {
        $this->koneksi = $koneksi;
    }
    
    /**
     * Validasi semua input
     * @return array - Status validasi
     */
    public function validasiInput($tanggal, $nama, $kategori, $jumlah, $username) {
        if (empty($tanggal) || empty($nama) || empty($kategori) || empty($jumlah) || empty($username)) {
            return [
                'valid' => false,
                'Status' => 'Error',
                'Message' => 'Semua field harus diisi!'
            ];
        }
        
        return [
            'valid' => true,
            'Status' => 'Success',
            'Message' => 'Validasi berhasil.'
        ];
    }
    
    /**
     * Validasi format tanggal (Y-m-d)
     * @param string $tanggal
     * @return bool
     */
    public function validasiTanggal($tanggal) {
        if (empty($tanggal)) {
            return false;
        }
        $format = 'Y-m-d';
        $d = DateTime::createFromFormat($format, $tanggal);
        return $d && $d->format($format) === $tanggal;
    }
    
    /**
     * Validasi jumlah (harus numerik positif)
     * @param string $jumlah
     * @return bool
     */
    public function validasiJumlah($jumlah) {
        if (empty($jumlah)) {
            return false;
        }
        // Remove dots for Indonesian format
        $cleaned = str_replace('.', '', $jumlah);
        return is_numeric($cleaned) && (int)$cleaned > 0;
    }
    
    /**
     * Sanitize input
     * @param string $input
     * @return string
     */
    public function sanitizeInput($input) {
        return htmlspecialchars(trim($input));
    }
    
    /**
     * Tambah data (simulasi tanpa DB)
     * @return array
     */
    public function tambahData($tanggal, $nama, $kategori, $jumlah, $username) {
        $validasi = $this->validasiInput($tanggal, $nama, $kategori, $jumlah, $username);
        
        if (!$validasi['valid']) {
            return [
                'Status' => $validasi['Status'],
                'Message' => $validasi['Message']
            ];
        }
        
        if (!$this->validasiTanggal($tanggal)) {
            return [
                'Status' => 'Error',
                'Message' => 'Format tanggal tidak valid!'
            ];
        }
        
        if (!$this->validasiJumlah($jumlah)) {
            return [
                'Status' => 'Error',
                'Message' => 'Jumlah harus berupa angka positif!'
            ];
        }
        
        // Simulasi berhasil
        return [
            'Status' => 'Success',
            'Message' => 'Data berhasil ditambahkan!'
        ];
    }
}
