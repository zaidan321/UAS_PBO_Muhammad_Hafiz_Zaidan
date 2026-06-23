<?php
// ============================================================
// View Utama - Halaman Slip Gaji & Daftar Karyawan
// File: index.php
// ============================================================

require_once __DIR__ . '/classes/KaryawanTetap.php';
require_once __DIR__ . '/classes/KaryawanKontrak.php';
require_once __DIR__ . '/classes/KaryawanMagang.php';

// Query data per kelompok via static method masing-masing subclass
$karyawanTetap   = KaryawanTetap::querySemuaKaryawan();
$karyawanKontrak = KaryawanKontrak::querySemuaKaryawan();
$karyawanMagang  = KaryawanMagang::querySemuaKaryawan();

// Helper format rupiah
function formatRupiah(float $angka): string {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Penggajian Karyawan</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap');

        :root {
            --bg:        #0c0d10;
            --surface:   #13151a;
            --border:    #1e2028;
            --muted:     #3a3d4a;

            --tetap-pri:    #22d3a5;
            --tetap-dim:    #0d3328;
            --tetap-glow:   rgba(34,211,165,.15);

            --kontrak-pri:  #f59e0b;
            --kontrak-dim:  #2d1f06;
            --kontrak-glow: rgba(245,158,11,.15);

            --magang-pri:   #818cf8;
            --magang-dim:   #1a1b35;
            --magang-glow:  rgba(129,140,248,.15);

            --text:    #e4e6ef;
            --subtext: #7c8096;
            --small:   #5a5d70;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
        }

        /* ── HEADER ─────────────────────────────── */
        .site-header {
            padding: 52px 24px 44px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .site-header::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 60% 50% at 20% 50%, rgba(34,211,165,.07) 0%, transparent 70%),
                radial-gradient(ellipse 60% 50% at 80% 50%, rgba(129,140,248,.07) 0%, transparent 70%);
            pointer-events: none;
        }
        .header-eyebrow {
            font-family: 'JetBrains Mono', monospace;
            font-size: .7rem;
            font-weight: 600;
            letter-spacing: .18em;
            text-transform: uppercase;
            color: var(--subtext);
            margin-bottom: 14px;
        }
        .site-header h1 {
            font-size: clamp(1.6rem, 4vw, 2.6rem);
            font-weight: 800;
            line-height: 1.15;
            color: #fff;
            letter-spacing: -.02em;
        }
        .site-header h1 em {
            font-style: normal;
            background: linear-gradient(90deg, var(--tetap-pri), var(--magang-pri));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .site-header p {
            margin-top: 12px;
            color: var(--subtext);
            font-size: .85rem;
        }

        /* ── STATS STRIP ─────────────────────────── */
        .stats-strip {
            display: flex;
            gap: 1px;
            background: var(--border);
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }
        .stat-item {
            flex: 1;
            padding: 18px 24px;
            background: var(--surface);
            text-align: center;
        }
        .stat-value {
            font-family: 'JetBrains Mono', monospace;
            font-size: 1.5rem;
            font-weight: 600;
            color: #fff;
        }
        .stat-label {
            font-size: .72rem;
            color: var(--subtext);
            margin-top: 3px;
            text-transform: uppercase;
            letter-spacing: .06em;
        }

        /* ── CONTAINER ───────────────────────────── */
        .container { max-width: 1260px; margin: 0 auto; padding: 40px 24px; }

        /* ── GROUP SECTION ───────────────────────── */
        .group-section { margin-bottom: 56px; }

        .group-header {
            display: flex;
            align-items: flex-end;
            gap: 16px;
            margin-bottom: 16px;
            padding-bottom: 14px;
            border-bottom: 1px solid var(--border);
        }
        .group-label {
            font-family: 'JetBrains Mono', monospace;
            font-size: .68rem;
            font-weight: 600;
            letter-spacing: .12em;
            text-transform: uppercase;
            padding: 3px 10px;
            border-radius: 4px;
        }
        .label-tetap   { background: var(--tetap-dim);   color: var(--tetap-pri); }
        .label-kontrak { background: var(--kontrak-dim); color: var(--kontrak-pri); }
        .label-magang  { background: var(--magang-dim);  color: var(--magang-pri); }

        .group-title {
            font-size: 1.15rem;
            font-weight: 700;
            color: #fff;
        }
        .group-subtitle {
            font-size: .78rem;
            color: var(--subtext);
            margin-top: 2px;
        }
        .group-count {
            margin-left: auto;
            font-family: 'JetBrains Mono', monospace;
            font-size: .75rem;
            color: var(--small);
        }

        /* ── TABLE ───────────────────────────────── */
        .table-wrap {
            border: 1px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
        }
        table { width: 100%; border-collapse: collapse; font-size: .84rem; }

        thead th {
            padding: 12px 16px;
            text-align: left;
            font-size: .68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .07em;
            color: var(--small);
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }

        tbody tr { border-top: 1px solid var(--border); transition: background .12s; }
        tbody tr:first-child { border-top: none; }
        tbody tr:hover { background: rgba(255,255,255,.025); }
        tbody td { padding: 14px 16px; vertical-align: middle; color: #c8cad8; }

        /* pill ID */
        .id-mono {
            font-family: 'JetBrains Mono', monospace;
            font-size: .72rem;
            color: var(--small);
            background: var(--border);
            padding: 2px 7px;
            border-radius: 4px;
        }

        /* nama */
        .nama-karyawan { font-weight: 600; color: var(--text); }
        .dept-badge {
            display: inline-block;
            font-size: .65rem;
            font-weight: 600;
            padding: 1px 7px;
            border-radius: 4px;
            margin-left: 6px;
            background: var(--border);
            color: var(--subtext);
            vertical-align: middle;
        }

        /* gaji */
        .gaji-dasar  { font-family: 'JetBrains Mono', monospace; font-size: .8rem; color: var(--subtext); }
        .gaji-bersih { font-family: 'JetBrains Mono', monospace; font-size: .95rem; font-weight: 700; }
        .gaji-tetap   { color: var(--tetap-pri); }
        .gaji-kontrak { color: var(--kontrak-pri); }
        .gaji-magang  { color: var(--magang-pri); }

        /* profil/fasilitas */
        .profil-cell { font-size: .78rem; color: var(--subtext); line-height: 1.9; }

        /* hari kerja bar */
        .hari-wrap { display: flex; align-items: center; gap: 8px; }
        .hari-bar-bg {
            flex: 1; height: 4px; background: var(--border); border-radius: 99px; min-width: 40px;
        }
        .hari-bar-fill { height: 100%; border-radius: 99px; }
        .fill-tetap   { background: var(--tetap-pri); }
        .fill-kontrak { background: var(--kontrak-pri); }
        .fill-magang  { background: var(--magang-pri); }
        .hari-num { font-family: 'JetBrains Mono', monospace; font-size: .78rem; white-space: nowrap; }

        /* empty */
        .empty {
            padding: 48px;
            text-align: center;
            color: var(--small);
            font-size: .85rem;
        }

        /* ── FOOTER ──────────────────────────────── */
        .site-footer {
            text-align: center;
            padding: 28px;
            border-top: 1px solid var(--border);
            color: var(--small);
            font-size: .75rem;
            margin-top: 8px;
        }
        .site-footer strong { color: var(--subtext); }
    </style>
</head>
<body>

<!-- ── HEADER ── -->
<header class="site-header">
    <div class="header-eyebrow">UAS Praktikum PBO · PHP OOP</div>
    <h1>Sistem <em>Penggajian</em> Karyawan</h1>
    <p>Abstraksi &middot; Pewarisan &middot; Polimorfisme (Overriding) &middot; Enkapsulasi</p>
</header>

<!-- ── STATS STRIP ── -->
<?php
    $totalSemua = count($karyawanTetap) + count($karyawanKontrak) + count($karyawanMagang);
    $totalGajiSemua = 0;
    foreach (array_merge($karyawanTetap, $karyawanKontrak, $karyawanMagang) as $k) {
        $totalGajiSemua += $k->hitungGajiBersih();
    }
?>
<div class="stats-strip">
    <div class="stat-item">
        <div class="stat-value"><?= $totalSemua ?></div>
        <div class="stat-label">Total Karyawan</div>
    </div>
    <div class="stat-item">
        <div class="stat-value"><?= count($karyawanTetap) ?></div>
        <div class="stat-label">Karyawan Tetap</div>
    </div>
    <div class="stat-item">
        <div class="stat-value"><?= count($karyawanKontrak) ?></div>
        <div class="stat-label">Karyawan Kontrak</div>
    </div>
    <div class="stat-item">
        <div class="stat-value"><?= count($karyawanMagang) ?></div>
        <div class="stat-label">Karyawan Magang</div>
    </div>
    <div class="stat-item">
        <div class="stat-value" style="font-size:1.1rem"><?= formatRupiah($totalGajiSemua) ?></div>
        <div class="stat-label">Total Penggajian Bulan Ini</div>
    </div>
</div>

<main class="container">

<!-- ================================================================
     KARYAWAN TETAP
     Query: KaryawanTetap::querySemuaKaryawan()
     Formula Gaji: (hariKerja × gajiDasar) + tunjanganKesehatan
     ================================================================ -->
<section class="group-section">
    <div class="group-header">
        <div>
            <span class="group-label label-tetap">Tetap</span>
            <div class="group-title" style="margin-top:8px">👔 Karyawan Tetap</div>
            <div class="group-subtitle">Gaji = (Hari × Dasar) + Tunjangan Kesehatan Rp500.000</div>
        </div>
        <span class="group-count"><?= count($karyawanTetap) ?> karyawan</span>
    </div>

    <div class="table-wrap">
        <?php if (empty($karyawanTetap)): ?>
            <div class="empty">Tidak ada data karyawan tetap.</div>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Karyawan</th>
                    <th>Hari Kerja</th>
                    <th>Gaji Dasar/Hari</th>
                    <th>Fasilitas & Atribut</th>
                    <th>Gaji Bersih</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($karyawanTetap as $k): ?>
                <?php
                    $gajiBersih = $k->hitungGajiBersih();       // Polimorfisme
                    $profil     = $k->tampilkanProfilKaryawan(); // Polimorfisme
                    $pctHari    = min(100, round($k->getHariKerjaMasuk() / 22 * 100));
                ?>
                <tr>
                    <td><span class="id-mono">#<?= $k->getIdKaryawan() ?></span></td>
                    <td>
                        <span class="nama-karyawan"><?= htmlspecialchars($k->getNamaKaryawan()) ?></span>
                        <span class="dept-badge"><?= htmlspecialchars($k->getDepartemen()) ?></span>
                    </td>
                    <td>
                        <div class="hari-wrap">
                            <div class="hari-bar-bg">
                                <div class="hari-bar-fill fill-tetap" style="width:<?= $pctHari ?>%"></div>
                            </div>
                            <span class="hari-num"><?= $k->getHariKerjaMasuk() ?> hari</span>
                        </div>
                    </td>
                    <td class="gaji-dasar"><?= formatRupiah($k->getGajiDasarPerHari()) ?></td>
                    <td class="profil-cell"><?= $profil ?></td>
                    <td><span class="gaji-bersih gaji-tetap"><?= formatRupiah($gajiBersih) ?></span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</section>

<!-- ================================================================
     KARYAWAN KONTRAK
     Query: KaryawanKontrak::querySemuaKaryawan()
     Formula Gaji: hariKerja × gajiDasar
     ================================================================ -->
<section class="group-section">
    <div class="group-header">
        <div>
            <span class="group-label label-kontrak">Kontrak</span>
            <div class="group-title" style="margin-top:8px">📋 Karyawan Kontrak</div>
            <div class="group-subtitle">Gaji = Hari Kerja × Gaji Dasar/Hari (murni kehadiran)</div>
        </div>
        <span class="group-count"><?= count($karyawanKontrak) ?> karyawan</span>
    </div>

    <div class="table-wrap">
        <?php if (empty($karyawanKontrak)): ?>
            <div class="empty">Tidak ada data karyawan kontrak.</div>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Karyawan</th>
                    <th>Hari Kerja</th>
                    <th>Gaji Dasar/Hari</th>
                    <th>Fasilitas & Atribut</th>
                    <th>Gaji Bersih</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($karyawanKontrak as $k): ?>
                <?php
                    $gajiBersih = $k->hitungGajiBersih();
                    $profil     = $k->tampilkanProfilKaryawan();
                    $pctHari    = min(100, round($k->getHariKerjaMasuk() / 22 * 100));
                ?>
                <tr>
                    <td><span class="id-mono">#<?= $k->getIdKaryawan() ?></span></td>
                    <td>
                        <span class="nama-karyawan"><?= htmlspecialchars($k->getNamaKaryawan()) ?></span>
                        <span class="dept-badge"><?= htmlspecialchars($k->getDepartemen()) ?></span>
                    </td>
                    <td>
                        <div class="hari-wrap">
                            <div class="hari-bar-bg">
                                <div class="hari-bar-fill fill-kontrak" style="width:<?= $pctHari ?>%"></div>
                            </div>
                            <span class="hari-num"><?= $k->getHariKerjaMasuk() ?> hari</span>
                        </div>
                    </td>
                    <td class="gaji-dasar"><?= formatRupiah($k->getGajiDasarPerHari()) ?></td>
                    <td class="profil-cell"><?= $profil ?></td>
                    <td><span class="gaji-bersih gaji-kontrak"><?= formatRupiah($gajiBersih) ?></span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</section>

<!-- ================================================================
     KARYAWAN MAGANG
     Query: KaryawanMagang::querySemuaKaryawan()
     Formula Gaji: (hariKerja × gajiDasar) × 0.80
     ================================================================ -->
<section class="group-section">
    <div class="group-header">
        <div>
            <span class="group-label label-magang">Magang</span>
            <div class="group-title" style="margin-top:8px">🎓 Karyawan Magang</div>
            <div class="group-subtitle">Gaji = (Hari × Dasar) × 80% — potongan 20% biaya orientasi & pelatihan</div>
        </div>
        <span class="group-count"><?= count($karyawanMagang) ?> karyawan</span>
    </div>

    <div class="table-wrap">
        <?php if (empty($karyawanMagang)): ?>
            <div class="empty">Tidak ada data karyawan magang.</div>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Karyawan</th>
                    <th>Hari Kerja</th>
                    <th>Gaji Dasar/Hari</th>
                    <th>Fasilitas & Atribut</th>
                    <th>Gaji Bersih</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($karyawanMagang as $k): ?>
                <?php
                    $gajiBersih = $k->hitungGajiBersih();
                    $profil     = $k->tampilkanProfilKaryawan();
                    $pctHari    = min(100, round($k->getHariKerjaMasuk() / 22 * 100));
                ?>
                <tr>
                    <td><span class="id-mono">#<?= $k->getIdKaryawan() ?></span></td>
                    <td>
                        <span class="nama-karyawan"><?= htmlspecialchars($k->getNamaKaryawan()) ?></span>
                        <span class="dept-badge"><?= htmlspecialchars($k->getDepartemen()) ?></span>
                    </td>
                    <td>
                        <div class="hari-wrap">
                            <div class="hari-bar-bg">
                                <div class="hari-bar-fill fill-magang" style="width:<?= $pctHari ?>%"></div>
                            </div>
                            <span class="hari-num"><?= $k->getHariKerjaMasuk() ?> hari</span>
                        </div>
                    </td>
                    <td class="gaji-dasar"><?= formatRupiah($k->getGajiDasarPerHari()) ?></td>
                    <td class="profil-cell"><?= $profil ?></td>
                    <td><span class="gaji-bersih gaji-magang"><?= formatRupiah($gajiBersih) ?></span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</section>

</main>

<footer class="site-footer">
    <strong>UAS Praktikum PBO — Sistem Penggajian Karyawan</strong><br>
    PHP OOP: Abstract Class &middot; Inheritance &middot; Polymorphism Overriding &middot; Encapsulation
</footer>

</body>
</html>
