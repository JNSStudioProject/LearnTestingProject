<?php
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/TambahPengeluaran.php';

class TambahPengeluaranTest extends TestCase {
    private $tambahPengeluaran;
    
    protected function setUp(): void {
        $this->tambahPengeluaran = new TambahPengeluaran();
    }
    
    // ==================== VALIDASI INPUT TESTS ====================
    
    /** @test */
    public function testValidasiInputSemuaKosong() {
        $result = $this->tambahPengeluaran->validasiInput('', '', '', '', '');
        
        $this->assertFalse($result['valid']);
        $this->assertEquals('Error', $result['Status']);
        $this->assertEquals('Semua field harus diisi!', $result['Message']);
    }
    
    /** @test */
    public function testValidasiInputTanggalKosong() {
        $result = $this->tambahPengeluaran->validasiInput('', 'John', 'ATK', '50000', 'admin');
        
        $this->assertFalse($result['valid']);
    }
    
    /** @test */
    public function testValidasiInputNamaKosong() {
        $result = $this->tambahPengeluaran->validasiInput('2025-01-01', '', 'ATK', '50000', 'admin');
        
        $this->assertFalse($result['valid']);
    }
    
    /** @test */
    public function testValidasiInputLengkap() {
        $result = $this->tambahPengeluaran->validasiInput('2025-01-01', 'John', 'ATK', '50000', 'admin');
        
        $this->assertTrue($result['valid']);
        $this->assertEquals('Success', $result['Status']);
    }
    
    // ==================== VALIDASI TANGGAL TESTS ====================
    
    /** @test */
    public function testValidasiTanggalFormatValid() {
        $this->assertTrue($this->tambahPengeluaran->validasiTanggal('2025-01-15'));
    }
    
    /** @test */
    public function testValidasiTanggalFormatSalah() {
        $this->assertFalse($this->tambahPengeluaran->validasiTanggal('15-01-2025'));
    }
    
    /** @test */
    public function testValidasiTanggalFormatSlash() {
        $this->assertFalse($this->tambahPengeluaran->validasiTanggal('2025/01/15'));
    }
    
    /** @test */
    public function testValidasiTanggalKosong() {
        $this->assertFalse($this->tambahPengeluaran->validasiTanggal(''));
    }
    
    /** @test */
    public function testValidasiTanggalTidakValid() {
        $this->assertFalse($this->tambahPengeluaran->validasiTanggal('2025-13-45'));
    }
    
    // ==================== VALIDASI JUMLAH TESTS ====================
    
    /** @test */
    public function testValidasiJumlahDenganTitik() {
        $this->assertTrue($this->tambahPengeluaran->validasiJumlah('50.000'));
    }
    
    /** @test */
    public function testValidasiJumlahTanpaTitik() {
        $this->assertTrue($this->tambahPengeluaran->validasiJumlah('50000'));
    }
    
    /** @test */
    public function testValidasiJumlahBesar() {
        $this->assertTrue($this->tambahPengeluaran->validasiJumlah('1.000.000.000'));
    }
    
    /** @test */
    public function testValidasiJumlahNegatif() {
        $this->assertFalse($this->tambahPengeluaran->validasiJumlah('-50000'));
    }
    
    /** @test */
    public function testValidasiJumlahNol() {
        $this->assertFalse($this->tambahPengeluaran->validasiJumlah('0'));
    }
    
    /** @test */
    public function testValidasiJumlahNonNumerik() {
        $this->assertFalse($this->tambahPengeluaran->validasiJumlah('abc'));
    }
    
    /** @test */
    public function testValidasiJumlahKosong() {
        $this->assertFalse($this->tambahPengeluaran->validasiJumlah(''));
    }
    
    // ==================== SANITIZE INPUT TESTS ====================
    
    /** @test */
    public function testSanitizeInputNormal() {
        $result = $this->tambahPengeluaran->sanitizeInput('John Doe');
        $this->assertEquals('John Doe', $result);
    }
    
    /** @test */
    public function testSanitizeInputDenganSpasi() {
        $result = $this->tambahPengeluaran->sanitizeInput('  John Doe  ');
        $this->assertEquals('John Doe', $result);
    }
    
    /** @test */
    public function testSanitizeInputDenganHtml() {
        $result = $this->tambahPengeluaran->sanitizeInput('<script>alert("xss")</script>');
        $this->assertStringNotContainsString('<script>', $result);
    }
    
    // ==================== TAMBAH DATA TESTS ====================
    
    /** @test */
    public function testTambahDataBerhasil() {
        $result = $this->tambahPengeluaran->tambahData('2025-01-15', 'John', 'ATK', '50.000', 'admin');
        
        $this->assertEquals('Success', $result['Status']);
        $this->assertEquals('Data berhasil ditambahkan!', $result['Message']);
    }
    
    /** @test */
    public function testTambahDataInputKosong() {
        $result = $this->tambahPengeluaran->tambahData('', '', '', '', '');
        
        $this->assertEquals('Error', $result['Status']);
    }
    
    /** @test */
    public function testTambahDataTanggalInvalid() {
        $result = $this->tambahPengeluaran->tambahData('invalid-date', 'John', 'ATK', '50.000', 'admin');
        
        $this->assertEquals('Error', $result['Status']);
        $this->assertEquals('Format tanggal tidak valid!', $result['Message']);
    }
    
    /** @test */
    public function testTambahDataJumlahInvalid() {
        $result = $this->tambahPengeluaran->tambahData('2025-01-15', 'John', 'ATK', 'abc', 'admin');
        
        $this->assertEquals('Error', $result['Status']);
        $this->assertEquals('Jumlah harus berupa angka positif!', $result['Message']);
    }
}
