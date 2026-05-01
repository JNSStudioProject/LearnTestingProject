<?php
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/FilterKeluar.php';

class FilterKeluarTest extends TestCase {
    private $filterKeluar;
    
    protected function setUp(): void {
        $this->filterKeluar = new FilterKeluar();
    }
    
    // ==================== FORMAT PENGELUARAN TESTS ====================
    
    /** @test */
    public function testFormatPengeluaranDenganDataKosong() {
        $result = $this->filterKeluar->formatPengeluaran([]);
        
        $this->assertIsArray($result);
        $this->assertEquals(0, $result['count']);
        $this->assertEquals('0', $result['total']);
        $this->assertEquals(0, $result['total_raw']);
    }
    
    /** @test */
    public function testFormatPengeluaranDenganSatuData() {
        $data = [
            ['id' => 1, 'tanggal' => '2025-01-01', 'nama' => 'John', 'kategori' => 'ATK', 'jumlah' => '50.000']
        ];
        
        $result = $this->filterKeluar->formatPengeluaran($data);
        
        $this->assertEquals(1, $result['count']);
        $this->assertEquals('50.000', $result['total']);
        $this->assertEquals(50000, $result['total_raw']);
        $this->assertEquals(1, $result['data'][0]['no']);
    }
    
    /** @test */
    public function testFormatPengeluaranDenganMultipleData() {
        $data = [
            ['id' => 1, 'tanggal' => '2025-01-01', 'nama' => 'John', 'kategori' => 'ATK', 'jumlah' => '50.000'],
            ['id' => 2, 'tanggal' => '2025-01-02', 'nama' => 'Jane', 'kategori' => 'Transport', 'jumlah' => '100.000']
        ];
        
        $result = $this->filterKeluar->formatPengeluaran($data);
        
        $this->assertEquals(2, $result['count']);
        $this->assertEquals('150.000', $result['total']);
        $this->assertEquals(150000, $result['total_raw']);
    }
    
    // ==================== KONVERSI JUMLAH TESTS ====================
    
    /** @test */
    public function testKonversiJumlahDenganTitik() {
        $result = $this->filterKeluar->konversiJumlah('1.000.000');
        $this->assertEquals('1.000.000', $result);
    }
    
    /** @test */
    public function testKonversiJumlahTanpaTitik() {
        $result = $this->filterKeluar->konversiJumlah('500000');
        $this->assertEquals('500.000', $result);
    }
    
    /** @test */
    public function testKonversiJumlahKecil() {
        $result = $this->filterKeluar->konversiJumlah('100');
        $this->assertEquals('100', $result);
    }
    
    // ==================== IS FILTER VALID TESTS ====================
    
    /** @test */
    public function testIsFilterValidDenganNilaiValid() {
        $this->assertTrue($this->filterKeluar->isFilterValid('2025-01'));
    }
    
    /** @test */
    public function testIsFilterValidDenganNull() {
        $this->assertFalse($this->filterKeluar->isFilterValid(null));
    }
    
    /** @test */
    public function testIsFilterValidDenganStringKosong() {
        $this->assertFalse($this->filterKeluar->isFilterValid(''));
    }
}
