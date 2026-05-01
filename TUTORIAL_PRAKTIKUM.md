# 📘 TUTORIAL PRAKTIKUM DYNAMIC TESTING
## PHPUnit + Mutation Testing dengan Infection

---

## 📁 LANGKAH 1: Setup Project

### 1.1 Buat Struktur Folder
```
pengeluaran-testing/
├── src/
│   ├── FilterKeluar.php
│   ├── DeletePengeluaran.php
│   └── TambahPengeluaran.php
├── tests/
│   ├── FilterKeluarTest.php
│   ├── DeletePengeluaranTest.php
│   └── TambahPengeluaranTest.php
├── composer.json
├── phpunit.xml
└── infection.json5
```

### 1.2 Install Composer (jika belum ada)
Download dari: https://getcomposer.org/download/

### 1.3 Buat composer.json
```json
{
    "name": "jessica/pengeluaran-testing",
    "description": "Dynamic Unit Testing Project",
    "type": "project",
    "require-dev": {
        "phpunit/phpunit": "^10.0",
        "infection/infection": "^0.27"
    },
    "autoload": {
        "classmap": ["src/"]
    }
}
```

### 1.4 Install Dependencies
```bash
composer install
```

**📸 SCREENSHOT 1: Struktur folder di IDE setelah composer install**

---

## 📝 LANGKAH 2: Buat Source Code (src/)

### 2.1 FilterKeluar.php
Simpan file berikut di `src/FilterKeluar.php`:

```php
<?php
class FilterKeluar {
    private $koneksi;
    
    public function __construct($koneksi) {
        $this->koneksi = $koneksi;
    }
    
    public function filterPengeluaran($filter = null, $username = null) {
        $pengeluaran = [];
        
        if (isset($filter) && $filter !== null) {
            $tgl = $filter;
            $user = $username;
            $query = "SELECT * FROM pengeluaran WHERE tanggal LIKE '%$tgl%' AND username = '$user'";
            
            $result = mysqli_query($this->koneksi, $query);
            if ($result) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $pengeluaran[] = $row;
                }
            }
        }
        
        return $pengeluaran;
    }
    
    public function formatPengeluaran($pengeluaran) {
        $formattedData = [];
        $totalJumlah = 0;
        $i = 1;
        
        foreach ($pengeluaran as $row) {
            $jumlah = $row["jumlah"];
            $konversiJumlah = str_replace('.', '', $jumlah);
            $hasilJumlah = number_format($konversiJumlah, 0, ',', '.');
            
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
    
    public function konversiJumlah($jumlah) {
        $konversiJumlah = str_replace('.', '', $jumlah);
        return number_format($konversiJumlah, 0, ',', '.');
    }
}
```

### 2.2 DeletePengeluaran.php
Simpan file berikut di `src/DeletePengeluaran.php`:

```php
<?php
class DeletePengeluaran {
    private $koneksi;
    
    public function __construct($koneksi) {
        $this->koneksi = $koneksi;
    }
    
    public function hapusPengeluaran($id = null) {
        if (empty($id)) {
            return [
                'status' => 'Error',
                'message' => 'ID is required.',
                'affected_rows' => 0
            ];
        }
        
        $id = mysqli_real_escape_string($this->koneksi, $id);
        $query = "DELETE FROM pengeluaran WHERE id='$id'";
        
        $result = mysqli_query($this->koneksi, $query);
        
        if ($result) {
            $affected = mysqli_affected_rows($this->koneksi);
            
            if ($affected > 0) {
                return [
                    'status' => 'Succes',
                    'message' => 'Berhasil hapus data!',
                    'affected_rows' => $affected
                ];
            } else {
                return [
                    'status' => 'Error',
                    'message' => 'Data tidak ditemukan.',
                    'affected_rows' => 0
                ];
            }
        } else {
            return [
                'status' => 'Error',
                'message' => mysqli_error($this->koneksi),
                'affected_rows' => 0
            ];
        }
    }
}
```

### 2.3 TambahPengeluaran.php
Simpan file berikut di `src/TambahPengeluaran.php`:

```php
<?php
class TambahPengeluaran {
    private $koneksi;
    
    public function __construct($koneksi) {
        $this->koneksi = $koneksi;
    }
    
    public function tambahData($tanggal = null, $nama = null, $kategori = null, $jumlah = null, $username = null) {
        if (empty($tanggal) || empty($nama) || empty($kategori) || empty($jumlah) || empty($username)) {
            return [
                'Status' => 'Error',
                'Message' => 'Semua field harus diisi!'
            ];
        }
        
        $tanggal = htmlspecialchars($tanggal);
        $nama = htmlspecialchars($nama);
        $kategori = htmlspecialchars($kategori);
        $jumlah = htmlspecialchars($jumlah);
        $username = htmlspecialchars($username);
        
        $query = "INSERT INTO pengeluaran VALUES ('', '$tanggal', '$nama', '$kategori', '$jumlah', '$username')";
        
        if (mysqli_query($this->koneksi, $query)) {
            return [
                'Status' => 'Succes',
                'Message' => 'Data berhasil ditambahkan!'
            ];
        } else {
            return [
                'Status' => 'Error',
                'Message' => mysqli_error($this->koneksi)
            ];
        }
    }
    
    public function validasiTanggal($tanggal) {
        $format = 'Y-m-d';
        $d = DateTime::createFromFormat($format, $tanggal);
        return $d && $d->format($format) === $tanggal;
    }
    
    public function validasiJumlah($jumlah) {
        $cleaned = str_replace('.', '', $jumlah);
        return is_numeric($cleaned) && $cleaned > 0;
    }
}
```

---

## 🧪 LANGKAH 3: Buat Test Cases (tests/)

### 3.1 FilterKeluarTest.php
Simpan di `tests/FilterKeluarTest.php`:

```php
<?php
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/FilterKeluar.php';

class FilterKeluarTest extends TestCase {
    private $mockKoneksi;
    private $filterKeluar;
    
    protected function setUp(): void {
        $this->mockKoneksi = $this->createMock(mysqli::class);
        $this->filterKeluar = new FilterKeluar($this->mockKoneksi);
    }
    
    /**
     * TC1 - Path P1: Filter tidak diset (null)
     */
    public function testFilterTidakDiSet() {
        $result = $this->filterKeluar->filterPengeluaran(null, null);
        
        $this->assertIsArray($result);
        $this->assertEmpty($result);
    }
    
    /**
     * TC2 - Path P2: Filter diset, data ditemukan
     */
    public function testFilterDenganDataDitemukan() {
        $sampleData = [
            ['id' => 1, 'tanggal' => '2025-01-01', 'nama' => 'John', 'kategori' => 'ATK', 'jumlah' => '50.000'],
            ['id' => 2, 'tanggal' => '2025-01-02', 'nama' => 'Jane', 'kategori' => 'Transport', 'jumlah' => '100.000']
        ];
        
        $result = $this->filterKeluar->formatPengeluaran($sampleData);
        
        $this->assertIsArray($result);
        $this->assertEquals(2, $result['count']);
        $this->assertEquals('150.000', $result['total']);
    }
    
    /**
     * TC3 - Path P3: Filter diset, data kosong
     */
    public function testFilterDenganDataKosong() {
        $sampleData = [];
        
        $result = $this->filterKeluar->formatPengeluaran($sampleData);
        
        $this->assertIsArray($result);
        $this->assertEquals(0, $result['count']);
        $this->assertEquals('0', $result['total']);
    }
    
    /**
     * TC4 - Test konversi jumlah
     */
    public function testKonversiJumlahFormatIndonesia() {
        $result = $this->filterKeluar->konversiJumlah('1.000.000');
        $this->assertEquals('1.000.000', $result);
    }
    
    /**
     * TC5 - Test loop single data
     */
    public function testLoopSingleData() {
        $sampleData = [
            ['id' => 1, 'tanggal' => '2025-01-01', 'nama' => 'John', 'kategori' => 'ATK', 'jumlah' => '75.000']
        ];
        
        $result = $this->filterKeluar->formatPengeluaran($sampleData);
        
        $this->assertEquals(1, $result['count']);
        $this->assertEquals('75.000', $result['total']);
    }
}
```

### 3.2 DeletePengeluaranTest.php
Simpan di `tests/DeletePengeluaranTest.php`:

```php
<?php
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/DeletePengeluaran.php';

class DeletePengeluaranTest extends TestCase {
    private $mockKoneksi;
    private $deletePengeluaran;
    
    protected function setUp(): void {
        $this->mockKoneksi = $this->createMock(mysqli::class);
        $this->deletePengeluaran = new DeletePengeluaran($this->mockKoneksi);
    }
    
    /**
     * TC1 - Path P1: ID kosong
     */
    public function testHapusIdKosong() {
        $result = $this->deletePengeluaran->hapusPengeluaran('');
        
        $this->assertEquals('Error', $result['status']);
        $this->assertEquals('ID is required.', $result['message']);
        $this->assertEquals(0, $result['affected_rows']);
    }
    
    /**
     * TC2 - Path P1: ID null
     */
    public function testHapusIdNull() {
        $result = $this->deletePengeluaran->hapusPengeluaran(null);
        
        $this->assertEquals('Error', $result['status']);
        $this->assertEquals('ID is required.', $result['message']);
    }
    
    /**
     * TC3 - ID dengan spasi
     */
    public function testHapusIdSpasi() {
        $result = $this->deletePengeluaran->hapusPengeluaran('   ');
        
        $this->assertEquals('Error', $result['status']);
    }
}
```

### 3.3 TambahPengeluaranTest.php
Simpan di `tests/TambahPengeluaranTest.php`:

```php
<?php
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/TambahPengeluaran.php';

class TambahPengeluaranTest extends TestCase {
    private $mockKoneksi;
    private $tambahPengeluaran;
    
    protected function setUp(): void {
        $this->mockKoneksi = $this->createMock(mysqli::class);
        $this->tambahPengeluaran = new TambahPengeluaran($this->mockKoneksi);
    }
    
    /**
     * TC1 - Path P1: Semua input kosong
     */
    public function testTambahSemuaInputKosong() {
        $result = $this->tambahPengeluaran->tambahData('', '', '', '', '');
        
        $this->assertEquals('Error', $result['Status']);
        $this->assertEquals('Semua field harus diisi!', $result['Message']);
    }
    
    /**
     * TC2 - Tanggal kosong
     */
    public function testTambahTanggalKosong() {
        $result = $this->tambahPengeluaran->tambahData('', 'John', 'ATK', '50000', 'admin');
        
        $this->assertEquals('Error', $result['Status']);
    }
    
    /**
     * TC3 - Validasi tanggal valid
     */
    public function testValidasiTanggalValid() {
        $result = $this->tambahPengeluaran->validasiTanggal('2025-01-15');
        $this->assertTrue($result);
    }
    
    /**
     * TC4 - Validasi tanggal invalid
     */
    public function testValidasiTanggalInvalid() {
        $result = $this->tambahPengeluaran->validasiTanggal('01-15-2025');
        $this->assertFalse($result);
    }
    
    /**
     * TC5 - Validasi jumlah valid
     */
    public function testValidasiJumlahValid() {
        $result = $this->tambahPengeluaran->validasiJumlah('50.000');
        $this->assertTrue($result);
    }
    
    /**
     * TC6 - Validasi jumlah negatif
     */
    public function testValidasiJumlahNegatif() {
        $result = $this->tambahPengeluaran->validasiJumlah('-50000');
        $this->assertFalse($result);
    }
}
```

---

## ⚙️ LANGKAH 4: Konfigurasi PHPUnit

### 4.1 Buat phpunit.xml
```xml
<?xml version="1.0" encoding="UTF-8"?>
<phpunit xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
         xsi:noNamespaceSchemaLocation="https://schema.phpunit.de/10.0/phpunit.xsd"
         bootstrap="vendor/autoload.php"
         colors="true">
    <testsuites>
        <testsuite name="Unit Tests">
            <directory>tests</directory>
        </testsuite>
    </testsuites>
    <source>
        <include>
            <directory suffix=".php">src</directory>
        </include>
    </source>
</phpunit>
```

---

## ▶️ LANGKAH 5: Jalankan Unit Test

### 5.1 Jalankan PHPUnit
```bash
vendor/bin/phpunit
```

**📸 SCREENSHOT 2: Hasil PHPUnit Test Results**

Contoh output yang diharapkan:
```
PHPUnit 10.x.x by Sebastian Bergmann and contributors.

...............                                                   15 / 15 (100%)

Time: 00:00.123, Memory: 8.00 MB

OK (15 tests, 25 assertions)
```

### 5.2 Jalankan dengan Verbose
```bash
vendor/bin/phpunit --testdox
```

**📸 SCREENSHOT 3: Hasil PHPUnit dengan --testdox**

---

## 🧬 LANGKAH 6: Mutation Testing

### 6.1 Buat infection.json5
```json
{
    "source": {
        "directories": ["src"]
    },
    "logs": {
        "text": "infection.log",
        "html": "infection.html"
    },
    "mutators": {
        "@default": true
    },
    "minMsi": 50,
    "minCoveredMsi": 60
}
```

### 6.2 Generate Coverage untuk Infection
```bash
vendor/bin/phpunit --coverage-xml=coverage/coverage-xml --log-junit=coverage/junit.xml
```

### 6.3 Jalankan Infection
```bash
vendor/bin/infection --threads=4 --coverage=coverage
```

**📸 SCREENSHOT 4: Hasil Mutation Testing dengan Infection**

Contoh output:
```
    ____      ____          __  _
   /  _/___  / __/__  _____/ /_(_)___  ____
   / // __ \/ /_/ _ \/ ___/ __/ / __ \/ __ \
 _/ // / / / __/  __/ /__/ /_/ / /_/ / / / /
/___/_/ /_/_/  \___/\___/\__/_/\____/_/ /_/

Running initial test suite...

Generate mutants...

Processing source code files: 3/3
Creating mutants and testing them: 45/45

45 mutations were generated:
      38 mutants were killed
       5 mutants were not covered by tests
       2 mutants were not killed by tests

Metrics:
         Mutation Score Indicator (MSI): 84%
         Mutation Code Coverage: 92%
         Covered Code MSI: 88%
```

### 6.4 Buka Report HTML
Buka file `infection.html` di browser untuk melihat detail mutants.

**📸 SCREENSHOT 5: Halaman infection.html di browser**

---

## 📊 LANGKAH 7: Interpretasi Hasil

### 7.1 Metric Penting
| Metric | Penjelasan | Target |
|--------|------------|--------|
| MSI (Mutation Score Indicator) | Persentase mutant yang berhasil dideteksi | > 80% |
| Mutation Code Coverage | Coverage dari mutation testing | > 90% |
| Covered Code MSI | MSI untuk kode yang ter-cover | > 85% |

### 7.2 Jenis Mutant
- **Killed**: Test berhasil mendeteksi perubahan ✅
- **Escaped**: Test TIDAK mendeteksi perubahan ❌
- **Not Covered**: Kode tidak ter-cover oleh test ⚠️
- **Timed Out**: Mutant menyebabkan infinite loop ⏱️

---

## 📝 CHECKLIST SCREENSHOT YANG DIPERLUKAN

1. ✅ Struktur folder project di IDE
2. ✅ Hasil PHPUnit Test (tab Test Results)
3. ✅ Hasil PHPUnit dengan --testdox
4. ✅ Hasil Infection Mutation Testing di terminal
5. ✅ Halaman infection.html di browser

---

## 🔧 TROUBLESHOOTING

### Error: Class mysqli not found
```bash
# Install extension mysqli
sudo apt-get install php-mysql
```

### Error: Infection requires coverage
```bash
# Install xdebug
pecl install xdebug

# Atau gunakan PCOV
composer require --dev pcov/clobber
```

### Error: PHPUnit not found
```bash
composer require --dev phpunit/phpunit
```

---

**Selamat! Anda telah menyelesaikan praktikum Dynamic Testing dengan PHPUnit dan Mutation Testing! 🎉**
