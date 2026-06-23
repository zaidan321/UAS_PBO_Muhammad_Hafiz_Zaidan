<?php
// ============================================================
// File Koneksi Database
// File: koneksi/koneksi.php
// ============================================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'db_uas_pbo_trpl1b_muhammad_hafiz_zaidan');

function getKoneksi(): mysqli
{
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    if ($conn->connect_error) {
        die('<div style="color:red;padding:20px;font-family:monospace;">
              <b>Koneksi Gagal:</b> ' . $conn->connect_error . '
             </div>');
    }

    $conn->set_charset('utf8mb4');
    return $conn;
}
