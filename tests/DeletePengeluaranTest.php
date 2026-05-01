<?php
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/DeletePengeluaran.php';

class DeletePengeluaranTest extends TestCase {
    private $deletePengeluaran;
    
    protected function setUp(): void {
        $this->deletePengeluaran = new DeletePengeluaran();
    }
    
    // ==================== VALIDASI ID TESTS ====================
    
    /** @test */
    public function testValidasiIdKosong() {
        $result = $this->deletePengeluaran->validasiId('');
        
        $this->assertFalse($result['valid']);
        $this->assertEquals('Error', $result['status']);
        $this->assertEquals('ID is required.', $result['message']);
    }
    
    /** @test */
    public function testValidasiIdNull() {
        $result = $this->deletePengeluaran->validasiId(null);
        
        $this->assertFalse($result['valid']);
        $this->assertEquals('Error', $result['status']);
    }
    
    /** @test */
    public function testValidasiIdNonNumerik() {
        $result = $this->deletePengeluaran->validasiId('abc');
        
        $this->assertFalse($result['valid']);
        $this->assertEquals('ID must be numeric.', $result['message']);
    }
    
    /** @test */
    public function testValidasiIdNegatif() {
        $result = $this->deletePengeluaran->validasiId(-5);
        
        $this->assertFalse($result['valid']);
        $this->assertEquals('ID must be positive.', $result['message']);
    }
    
    /** @test */
    public function testValidasiIdNol() {
        $result = $this->deletePengeluaran->validasiId(0);
        
        $this->assertFalse($result['valid']);
    }
    
    /** @test */
    public function testValidasiIdValid() {
        $result = $this->deletePengeluaran->validasiId(10);
        
        $this->assertTrue($result['valid']);
        $this->assertEquals('Success', $result['status']);
    }
    
    // ==================== HAPUS PENGELUARAN TESTS ====================
    
    /** @test */
    public function testHapusDenganIdKosong() {
        $result = $this->deletePengeluaran->hapusPengeluaran('');
        
        $this->assertEquals('Error', $result['status']);
        $this->assertEquals(0, $result['affected_rows']);
    }
    
    /** @test */
    public function testHapusDenganIdValid() {
        $result = $this->deletePengeluaran->hapusPengeluaran(10);
        
        $this->assertEquals('Success', $result['status']);
        $this->assertEquals('Berhasil hapus data!', $result['message']);
        $this->assertEquals(1, $result['affected_rows']);
    }
    
    /** @test */
    public function testHapusDenganIdStringNumerik() {
        $result = $this->deletePengeluaran->hapusPengeluaran('25');
        
        $this->assertEquals('Success', $result['status']);
    }
}
