<?php

/**
 * DeletePengeluaran Class
 * Digunakan untuk menghapus data pengeluaran
 */
class DeletePengeluaran
{
    private $koneksi;

    public function __construct($koneksi = null)
    {
        $this->koneksi = $koneksi;
    }

    /**
     * Validasi ID sebelum hapus
     * @param mixed $id - ID pengeluaran
     * @return array - Status validasi
     */
    public function validasiId($id)
    {
        if (empty($id)) {
            return [
                'valid' => false,
                'status' => 'Error',
                'message' => 'ID is required.'
            ];
        }

        if (!is_numeric($id)) {
            return [
                'valid' => false,
                'status' => 'Error',
                'message' => 'ID must be numeric.'
            ];
        }

        if ($id <= 0) {
            return [
                'valid' => false,
                'status' => 'Error',
                'message' => 'ID must be positive.'
            ];
        }

        return [
            'valid' => true,
            'status' => 'Success',
            'message' => 'ID is valid.'
        ];
    }

    /**
     * Simulasi hapus (tanpa DB)
     * @param mixed $id
     * @return array
     */
    public function hapusPengeluaran($id)
    {
        $validasi = $this->validasiId($id);

        if (!$validasi['valid']) {
            return [
                'status' => $validasi['status'],
                'message' => $validasi['message'],
                'affected_rows' => 0
            ];
        }

        // Simulasi berhasil hapus
        return [
            'status' => 'Success',
            'message' => 'Berhasil hapus data!',
            'affected_rows' => 1
        ];
    }
}
