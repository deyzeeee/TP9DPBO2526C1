<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/models/TabelKandidat.php';
require_once __DIR__ . '/models/TabelJadwalInterview.php';
require_once __DIR__ . '/views/ViewKandidat.php';
require_once __DIR__ . '/views/ViewJadwalInterview.php';
require_once __DIR__ . '/presenters/PresenterKandidat.php';
require_once __DIR__ . '/presenters/PresenterJadwalInterview.php';

$allowedModules = ['kandidat', 'jadwal'];
$rawModule = (string)($_POST['module'] ?? $_GET['module'] ?? 'kandidat');
$module = in_array($rawModule, $allowedModules, true) ? $rawModule : 'kandidat';

$allowedScreens = ['list', 'add', 'edit'];
$rawScreen = (string)($_GET['screen'] ?? 'list');
$screen = in_array($rawScreen, $allowedScreens, true) ? $rawScreen : 'list';

$dbHost = 'localhost';
$dbName = 'mvp_kandidat_db';
$dbUser = 'root';
$dbPass = '';

try {
    $modelKandidat = new TabelKandidat($dbHost, $dbName, $dbUser, $dbPass);

    if ($module === 'jadwal') {
        $modelJadwal = new TabelJadwalInterview($dbHost, $dbName, $dbUser, $dbPass);
        $viewJadwal = new ViewJadwalInterview();
        $presenterJadwal = new PresenterJadwalInterview($modelJadwal, $modelKandidat, $viewJadwal);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = (string)($_POST['action'] ?? '');
            if ($action === 'tambah') {
                $presenterJadwal->tambahJadwal(
                    (int)($_POST['kandidat_id'] ?? 0),
                    (string)($_POST['tahap'] ?? ''),
                    (string)($_POST['pewawancara'] ?? ''),
                    (string)($_POST['tanggalInterview'] ?? ''),
                    (string)($_POST['metode'] ?? 'Online'),
                    (string)($_POST['lokasiAtauLink'] ?? ''),
                    (string)($_POST['statusHasil'] ?? 'Terjadwal')
                );
            } elseif ($action === 'ubah') {
                $presenterJadwal->ubahJadwal(
                    (int)($_POST['id'] ?? 0),
                    (int)($_POST['kandidat_id'] ?? 0),
                    (string)($_POST['tahap'] ?? ''),
                    (string)($_POST['pewawancara'] ?? ''),
                    (string)($_POST['tanggalInterview'] ?? ''),
                    (string)($_POST['metode'] ?? 'Online'),
                    (string)($_POST['lokasiAtauLink'] ?? ''),
                    (string)($_POST['statusHasil'] ?? 'Terjadwal')
                );
            } elseif ($action === 'hapus') {
                $presenterJadwal->hapusJadwal((int)($_POST['id'] ?? 0));
            } else {
                header("Location: index.php?module=jadwal");
                exit();
            }
        } else {
            if ($screen === 'add') {
                echo $presenterJadwal->tampilkanFormJadwal();
            } elseif ($screen === 'edit' && isset($_GET['id'])) {
                echo $presenterJadwal->tampilkanFormJadwal((int)$_GET['id']);
            } else {
                echo $presenterJadwal->tampilkanJadwal();
            }
        }
    } else {
        $viewKandidat = new ViewKandidat();
        $presenterKandidat = new PresenterKandidat($modelKandidat, $viewKandidat);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = (string)($_POST['action'] ?? '');
            if ($action === 'tambah') {
                $presenterKandidat->tambahKandidat(
                    (string)($_POST['nama'] ?? ''),
                    (string)($_POST['posisi'] ?? ''),
                    (string)($_POST['domisili'] ?? ''),
                    (int)($_POST['skorTes'] ?? 0),
                    (int)($_POST['pengalamanTahun'] ?? 0)
                );
            } elseif ($action === 'ubah') {
                $presenterKandidat->ubahKandidat(
                    (int)($_POST['id'] ?? 0),
                    (string)($_POST['nama'] ?? ''),
                    (string)($_POST['posisi'] ?? ''),
                    (string)($_POST['domisili'] ?? ''),
                    (int)($_POST['skorTes'] ?? 0),
                    (int)($_POST['pengalamanTahun'] ?? 0)
                );
            } elseif ($action === 'hapus') {
                $presenterKandidat->hapusKandidat((int)($_POST['id'] ?? 0));
            } else {
                header("Location: index.php?module=kandidat");
                exit();
            }
        } else {
            if ($screen === 'add') {
                echo $presenterKandidat->tampilkanFormKandidat();
            } elseif ($screen === 'edit' && isset($_GET['id'])) {
                echo $presenterKandidat->tampilkanFormKandidat((int)$_GET['id']);
            } else {
                echo $presenterKandidat->tampilkanKandidat();
            }
        }
    }
} catch (RuntimeException $e) {
    http_response_code(500);
    $safeMsg = htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
    echo "<!doctype html><html lang='id'><head><meta charset='utf-8'><title>Kesalahan Sistem</title></head>";
    echo "<body style='font-family:system-ui,sans-serif;padding:40px;color:#0f172a;background:#f8fafc;'>";
    echo "<div style='max-width:560px;margin:0 auto;background:#fff;border:1px solid #fecaca;border-radius:10px;padding:24px;'>";
    echo "<h2 style='margin-top:0;color:#b91c1c;'>Layanan Sedang Tidak Tersedia</h2>";
    echo "<p style='color:#475569;'>{$safeMsg} Pastikan MySQL aktif dan file <code>mvp_db.sql</code> sudah di-import.</p>";
    echo "</div></body></html>";
}
