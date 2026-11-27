<?php
declare(strict_types=1);

require_once __DIR__ . '/KontrakPresenter.php';
require_once __DIR__ . '/../models/KontrakModel.php';
require_once __DIR__ . '/../views/KontrakView.php';

class PresenterKandidat implements KontrakPresenter {
    private KontrakModel $model;
    private KontrakView $view;

    public function __construct(KontrakModel $model, KontrakView $view) {
        $this->model = $model;
        $this->view = $view;
    }

    private function setFlash(string $type, string $message): void {
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION['flash'] = [
                'type' => $type,
                'message' => $message,
            ];
        }
    }

    private function consumeAlertHtml(): string {
        if (session_status() !== PHP_SESSION_ACTIVE || empty($_SESSION['flash']) || !is_array($_SESSION['flash'])) {
            return '';
        }
        $type = (string)($_SESSION['flash']['type'] ?? 'info');
        $message = htmlspecialchars((string)($_SESSION['flash']['message'] ?? ''), ENT_QUOTES, 'UTF-8');
        unset($_SESSION['flash']);

        $cls = $type === 'error' ? 'alert alert-error' : 'alert alert-success';
        return "<div class='{$cls}'>{$message}</div>";
    }

    private function translateDbError(RuntimeException $e, string $defaultMessage): string {
        $code = (int)$e->getCode();
        if ($code === 1451) {
            return 'Gagal menghapus: Kandidat ini masih terdaftar pada jadwal interview aktif.';
        }
        if ($code === 1452) {
            return 'Data relasi kandidat tidak ditemukan atau tidak valid.';
        }
        if ($code === 1062) {
            return 'Data kandidat duplikat tidak diperbolehkan.';
        }
        return $defaultMessage;
    }

    private function redirectToList(): void {
        header("Location: index.php?module=kandidat");
        exit();
    }

    private function buildRowHtml(int $no, Kandidat $kandidat): string {
        $id = (int)$kandidat->getId();
        $nama = htmlspecialchars($kandidat->getNama(), ENT_QUOTES, 'UTF-8');
        $posisi = htmlspecialchars($kandidat->getPosisi(), ENT_QUOTES, 'UTF-8');
        $domisili = htmlspecialchars($kandidat->getDomisili(), ENT_QUOTES, 'UTF-8');
        $skorTes = number_format($kandidat->getSkorTes()) . ' / 100';
        $pengalaman = number_format($kandidat->getPengalamanTahun()) . ' Tahun';

        return "<tr>
            <td class='col-id'>{$no}</td>
            <td><strong>{$nama}</strong></td>
            <td>{$posisi}</td>
            <td>{$domisili}</td>
            <td><span class='score-pill'>{$skorTes}</span></td>
            <td>{$pengalaman}</td>
            <td class='col-actions'>
                <a href='index.php?module=kandidat&amp;screen=edit&amp;id={$id}' class='btn btn-edit'>Edit</a>
                <form method='post' action='index.php' style='display:inline;' onsubmit=\"return confirm('Hapus kandidat ini?')\">
                    <input type='hidden' name='module' value='kandidat'>
                    <input type='hidden' name='action' value='hapus'>
                    <input type='hidden' name='id' value='{$id}'>
                    <button type='submit' class='btn btn-delete'>Hapus</button>
                </form>
            </td>
        </tr>";
    }

    public function tampilkanKandidat(): string {
        $listKandidat = $this->model->getAllKandidat();
        $totalKandidat = count($listKandidat);
        $alertHtml = $this->consumeAlertHtml();

        $rowsHtml = '';
        if (empty($listKandidat)) {
            $rowsHtml = '<tr><td colspan="7" style="text-align:center;color:#6b7280;padding:24px;">Belum ada data kandidat.</td></tr>';
        } else {
            $no = 1;
            foreach ($listKandidat as $kandidat) {
                $rowsHtml .= $this->buildRowHtml($no, $kandidat);
                $no++;
            }
        }

        return $this->view->renderDaftar($rowsHtml, $totalKandidat, $alertHtml);
    }

    public function tampilkanFormKandidat(?int $id = null): string {
        $alertHtml = $this->consumeAlertHtml();

        if ($id !== null) {
            $kandidat = $this->model->getKandidatById($id);
            if ($kandidat === null) {
                $this->setFlash('error', 'Data kandidat tidak ditemukan.');
                $this->redirectToList();
            }

            $formData = [
                'alertHtml'       => $alertHtml,
                'id'              => $kandidat->getId(),
                'nama'            => $kandidat->getNama(),
                'posisi'          => $kandidat->getPosisi(),
                'domisili'        => $kandidat->getDomisili(),
                'skorTes'         => $kandidat->getSkorTes(),
                'pengalamanTahun' => $kandidat->getPengalamanTahun(),
            ];
            return $this->view->renderForm("Ubah Data Kandidat", "ubah", $formData);
        }

        return $this->view->renderForm("Tambah Kandidat Baru", "tambah", [
            'alertHtml' => $alertHtml,
        ]);
    }

    public function tambahKandidat(string $nama, string $posisi, string $domisili, int $skorTes, int $pengalamanTahun): void {
        $nama = trim($nama);
        $posisi = trim($posisi);
        $domisili = trim($domisili);

        if ($nama === '' || $posisi === '' || $domisili === '') {
            $this->setFlash('error', 'Nama, posisi dilamar, dan domisili wajib diisi.');
            header("Location: index.php?module=kandidat&screen=add");
            exit();
        }

        $skorValid = max(0, min(100, $skorTes));
        $pengalamanValid = max(0, $pengalamanTahun);

        try {
            $this->model->addKandidat($nama, $posisi, $domisili, $skorValid, $pengalamanValid);
            $this->setFlash('success', "Kandidat \"{$nama}\" berhasil ditambahkan.");
        } catch (RuntimeException $e) {
            $this->setFlash('error', $this->translateDbError($e, 'Gagal menambahkan data kandidat.'));
        }

        $this->redirectToList();
    }

    public function ubahKandidat(int $id, string $nama, string $posisi, string $domisili, int $skorTes, int $pengalamanTahun): void {
        $nama = trim($nama);
        $posisi = trim($posisi);
        $domisili = trim($domisili);

        if ($id <= 0 || $nama === '' || $posisi === '' || $domisili === '') {
            $this->setFlash('error', 'Data kandidat yang dikirim tidak lengkap.');
            $this->redirectToList();
        }

        $skorValid = max(0, min(100, $skorTes));
        $pengalamanValid = max(0, $pengalamanTahun);

        try {
            $this->model->updateKandidat($id, $nama, $posisi, $domisili, $skorValid, $pengalamanValid);
            $this->setFlash('success', "Data kandidat \"{$nama}\" berhasil diperbarui.");
        } catch (RuntimeException $e) {
            $this->setFlash('error', $this->translateDbError($e, 'Gagal memperbarui data kandidat.'));
        }

        $this->redirectToList();
    }

    public function hapusKandidat(int $id): void {
        if ($id <= 0) {
            $this->setFlash('error', 'ID kandidat tidak valid.');
            $this->redirectToList();
        }

        try {
            $this->model->deleteKandidat($id);
            $this->setFlash('success', 'Data kandidat berhasil dihapus.');
        } catch (RuntimeException $e) {
            $this->setFlash('error', $this->translateDbError($e, 'Gagal menghapus data kandidat.'));
        }

        $this->redirectToList();
    }
}
