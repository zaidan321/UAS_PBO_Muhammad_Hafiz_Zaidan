<?php
// ============================================================
// Subclass KaryawanKontrak (extends Karyawan)
// File: classes/KaryawanKontrak.php
// ============================================================

require_once __DIR__ . '/Karyawan.php';

class KaryawanKontrak extends Karyawan
{
    // ----------------------------------------------------------
    // Properti Tambahan Spesifik Karyawan Kontrak
    // ----------------------------------------------------------
    protected int    $durasiKontrakBulan;
    protected string $agensiPenyalur;

    // ----------------------------------------------------------
    // Constructor
    // ----------------------------------------------------------
    public function __construct(array $row)
    {
        parent::__construct($row);
        $this->durasiKontrakBulan = (int)($row['durasi_kontrak_bulan'] ?? 0);
        // agensiPenyalur tidak ada di DB, diisi nilai default simulasi
        $this->agensiPenyalur     = 'PT. Mitra Karya Nusantara';
    }

    // ----------------------------------------------------------
    // Query Internal - Ambil semua karyawan Kontrak
    // ----------------------------------------------------------
    public static function querySemuaKaryawan(): array
    {
        $conn   = getKoneksi();
        $sql    = "SELECT * FROM tabel_karyawan WHERE jenis_karyawan = 'Kontrak' ORDER BY id_karyawan";
        $result = $conn->query($sql);
        $data   = [];

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $data[] = new KaryawanKontrak($row);
            }
        }

        $conn->close();
        return $data;
    }

    // ----------------------------------------------------------
    // Override hitungGajiBersih()
    // Formula: hariKerjaMasuk * gajiDasarPerHari
    // (Murni berdasarkan kehadiran, tanpa tunjangan)
    // ----------------------------------------------------------
    public function hitungGajiBersih(): float
    {
        return $this->hariKerjaMasuk * $this->gajiDasarPerHari;
    }

    // ----------------------------------------------------------
    // Override tampilkanProfilKaryawan()
    // ----------------------------------------------------------
    public function tampilkanProfilKaryawan(): string
    {
        return "📋 Durasi Kontrak: <strong>{$this->durasiKontrakBulan} bulan</strong> &nbsp;|&nbsp; "
             . "🏢 Agensi Penyalur: <strong>{$this->agensiPenyalur}</strong>";
    }

    // Getter tambahan
    public function getDurasiKontrakBulan(): int { return $this->durasiKontrakBulan; }
    public function getAgensiPenyalur(): string  { return $this->agensiPenyalur; }
}
