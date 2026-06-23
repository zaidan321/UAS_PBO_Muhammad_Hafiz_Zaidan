<?php
// ============================================================
// Subclass KaryawanTetap (extends Karyawan)
// File: classes/KaryawanTetap.php
// ============================================================

require_once __DIR__ . '/Karyawan.php';

class KaryawanTetap extends Karyawan
{
    // ----------------------------------------------------------
    // Properti Tambahan Spesifik Karyawan Tetap
    // ----------------------------------------------------------
    protected float  $tunjanganKesehatan;
    protected string $opsiSahamId;

    // ----------------------------------------------------------
    // Konstanta tunjangan kesehatan (Rp 500.000/bulan)
    // ----------------------------------------------------------
    private const TUNJANGAN_KESEHATAN = 500000.0;

    // ----------------------------------------------------------
    // Constructor
    // ----------------------------------------------------------
    public function __construct(array $row)
    {
        parent::__construct($row);
        // Tunjangan kesehatan tetap (bisa diubah sesuai kebijakan)
        $this->tunjanganKesehatan = self::TUNJANGAN_KESEHATAN;
        // Opsi saham diambil dari field karyawan (simulasi)
        $this->opsiSahamId        = 'SAHAM-' . str_pad($this->id_karyawan, 4, '0', STR_PAD_LEFT);
    }

    // ----------------------------------------------------------
    // Query Internal - Ambil semua karyawan Tetap
    // ----------------------------------------------------------
    public static function querySemuaKaryawan(): array
    {
        $conn   = getKoneksi();
        $sql    = "SELECT * FROM tabel_karyawan WHERE jenis_karyawan = 'Tetap' ORDER BY id_karyawan";
        $result = $conn->query($sql);
        $data   = [];

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $data[] = new KaryawanTetap($row);
            }
        }

        $conn->close();
        return $data;
    }

    // ----------------------------------------------------------
    // Override hitungGajiBersih()
    // Formula: (hariKerjaMasuk * gajiDasarPerHari) + tunjanganKesehatan
    // ----------------------------------------------------------
    public function hitungGajiBersih(): float
    {
        return ($this->hariKerjaMasuk * $this->gajiDasarPerHari) + $this->tunjanganKesehatan;
    }

    // ----------------------------------------------------------
    // Override tampilkanProfilKaryawan()
    // ----------------------------------------------------------
    public function tampilkanProfilKaryawan(): string
    {
        $tunjanganFmt = number_format($this->tunjanganKesehatan, 0, ',', '.');
        return "🏥 Tunjangan Kesehatan: <strong>Rp {$tunjanganFmt}</strong> &nbsp;|&nbsp; "
             . "📈 Opsi Saham ID: <strong>{$this->opsiSahamId}</strong>";
    }

    // Getter tambahan
    public function getTunjanganKesehatan(): float { return $this->tunjanganKesehatan; }
    public function getOpsiSahamId(): string       { return $this->opsiSahamId; }
}
