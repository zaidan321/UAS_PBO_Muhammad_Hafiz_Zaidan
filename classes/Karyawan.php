<?php
// ============================================================
// Abstract Class Karyawan (Induk)
// File: classes/Karyawan.php
// ============================================================

require_once __DIR__ . '/../koneksi/koneksi.php';

abstract class Karyawan
{
    // ----------------------------------------------------------
    // Properti protected (Encapsulation)
    // Hanya bisa diakses dari kelas ini dan kelas turunannya
    // ----------------------------------------------------------
    protected int    $id_karyawan;
    protected string $nama_karyawan;
    protected string $departemen;
    protected int    $hariKerjaMasuk;
    protected float  $gajiDasarPerHari;

    // ----------------------------------------------------------
    // Constructor: memetakan data baris DB ke properti
    // ----------------------------------------------------------
    public function __construct(array $row)
    {
        $this->id_karyawan      = (int)   $row['id_karyawan'];
        $this->nama_karyawan    = (string)$row['nama_karyawan'];
        $this->departemen       = (string)$row['departemen'];
        $this->hariKerjaMasuk   = (int)   $row['hari_kerja_masuk'];
        $this->gajiDasarPerHari = (float) $row['gaji_dasar_per_hari'];
    }

    // ----------------------------------------------------------
    // Getter (Encapsulation) - akses properti protected dari luar
    // ----------------------------------------------------------
    public function getIdKaryawan(): int       { return $this->id_karyawan; }
    public function getNamaKaryawan(): string  { return $this->nama_karyawan; }
    public function getDepartemen(): string    { return $this->departemen; }
    public function getHariKerjaMasuk(): int   { return $this->hariKerjaMasuk; }
    public function getGajiDasarPerHari(): float { return $this->gajiDasarPerHari; }

    // ----------------------------------------------------------
    // Abstract Method - WAJIB diimplementasikan di kelas anak
    // (Abstraksi: mendeklarasikan kontrak tanpa memberikan isi)
    // ----------------------------------------------------------
    abstract public function hitungGajiBersih(): float;
    abstract public function tampilkanProfilKaryawan(): string;
}
