<?php
// ============================================================
// Subclass KaryawanMagang (extends Karyawan)
// File: classes/KaryawanMagang.php
// ============================================================

require_once __DIR__ . '/Karyawan.php';

class KaryawanMagang extends Karyawan
{
    // ----------------------------------------------------------
    // Properti Tambahan Spesifik Karyawan Magang
    // ----------------------------------------------------------
    protected float  $uangSakuBulanan;
    protected string $sertifikatKampusMerdeka;

    // Potongan 20% untuk biaya program orientasi/pelatihan
    private const POTONGAN_ORIENTASI = 0.80;

    // ----------------------------------------------------------
    // Constructor
    // ----------------------------------------------------------
    public function __construct(array $row)
    {
        parent::__construct($row);
        $this->uangSakuBulanan        = (float) ($row['uang_saku_bulanan']         ?? 0);
        $this->sertifikatKampusMerdeka = (string)($row['sertifikat_kampus_merdeka'] ?? 'Tidak');
    }

    // ----------------------------------------------------------
    // Query Internal - Ambil semua karyawan Magang
    // ----------------------------------------------------------
    public static function querySemuaKaryawan(): array
    {
        $conn   = getKoneksi();
        $sql    = "SELECT * FROM tabel_karyawan WHERE jenis_karyawan = 'Magang' ORDER BY id_karyawan";
        $result = $conn->query($sql);
        $data   = [];

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $data[] = new KaryawanMagang($row);
            }
        }

        $conn->close();
        return $data;
    }

    // ----------------------------------------------------------
    // Override hitungGajiBersih()
    // Formula: (hariKerjaMasuk * gajiDasarPerHari) * 0.80
    // Potongan 20% untuk biaya orientasi & pelatihan intern
    // ----------------------------------------------------------
    public function hitungGajiBersih(): float
    {
        return ($this->hariKerjaMasuk * $this->gajiDasarPerHari) * self::POTONGAN_ORIENTASI;
    }

    // ----------------------------------------------------------
    // Override tampilkanProfilKaryawan()
    // ----------------------------------------------------------
    public function tampilkanProfilKaryawan(): string
    {
        $uangSakuFmt    = number_format($this->uangSakuBulanan, 0, ',', '.');
        $sertifikatIcon = ($this->sertifikatKampusMerdeka === 'Ya') ? '✅ Ya' : '❌ Tidak';
        return "💰 Uang Saku: <strong>Rp {$uangSakuFmt}/bln</strong> &nbsp;|&nbsp; "
             . "🎓 Sertifikat Kampus Merdeka: <strong>{$sertifikatIcon}</strong>";
    }

    // Getter tambahan
    public function getUangSakuBulanan(): float          { return $this->uangSakuBulanan; }
    public function getSertifikatKampusMerdeka(): string { return $this->sertifikatKampusMerdeka; }
}
