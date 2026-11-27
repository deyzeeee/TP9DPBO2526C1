<?php
declare(strict_types=1);

require_once __DIR__ . '/KontrakPresenterJadwal.php';
require_once __DIR__ . '/../models/KontrakModelJadwal.php';
require_once __DIR__ . '/../models/KontrakModel.php';
require_once __DIR__ . '/../views/KontrakView.php';

class PresenterJadwalInterview implements KontrakPresenterJadwal {
    private const ALLOWED_METODE = ['Online', 'Offline'];
    private const ALLOWED_STATUS = ['Terjadwal', 'Lulus', 'Tidak Lulus'];

    private KontrakModelJadwal $model;
    private KontrakModel $modelKandidat;
    private KontrakView $view;

    public function __construct(KontrakModelJadwal $model, KontrakModel $modelKandidat, KontrakView $view) {
        $this->model = $model;
        $this->modelKandidat = $modelKandidat;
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
        if ($code === 1452) {
            return 'Kandidat yang dipilih tidak valid atau sudah dihapus.';
        }
        if ($code === 1062) {
            return 'Jadwal interview duplikat tidak diperbolehkan.';
        }
        return $defaultMessage;
    }

    private function redirectToList(): void {
        header("Location: index.php?module=jadwal");
        exit();
    }

    private function formatTanggalTampil(string $rawDatetime): string {
        $ts = strtotime($rawDatetime);
        if ($ts === false) {
            return htmlspecialchars($rawDatetime, ENT_QUOTES, 'UTF-8');
        }
        return date('d M Y, H:i', $ts);
    }

    private function formatTanggalInput(string $rawDatetime): string {
        $ts = strtotime($rawDatetime);
        if ($ts === false) {
            return '';
        }
        return date('Y-m-d\TH:i', $ts);
    }

    private function normalizeTanggalSql(string $inputDatetime): ?string {
        $clean = str_replace('T', ' ', trim($inputDatetime));
        $ts = strtotime($clean);
        if ($ts === false) {
            return null;
        }
        return date('Y-m-d H:i:s', $ts);
    }

    private function buildStatusBadge(string $status): string {
        $safe = htmlspecialchars($status, ENT_QUOTES, 'UTF-8');
        if ($status === 'Lulus') {
            return "<span class='badge badge-success'>{$safe}</span>";
        }
        if ($status === 'Tidak Lulus') {
            return "<span class='badge badge-danger'>{$safe}</span>";
        }
        return "<span class='badge badge-info'>{$safe}</span>";
    }

    private function buildRowHtml(int $no, JadwalInterview $jadwal): string {
        $id = (int)$jadwal->getId();
        $namaKandidat = htmlspecialchars($jadwal->getNamaKandidat(), ENT_QUOTES, 'UTF-8');
        $posisiKandidat = htmlspecialchars($jadwal->getPosisiKandidat(), ENT_QUOTES, 'UTF-8');
        $tahap = htmlspecialchars($jadwal->getTahap(), ENT_QUOTES, 'UTF-8');
        $pewawancara = htmlspecialchars($jadwal->getPewawancara(), ENT_QUOTES, 'UTF-8');
        $tanggal = $this->formatTanggalTampil($jadwal->getTanggalInterview());
        $metode = htmlspecialchars($jadwal->getMetode(), ENT_QUOTES, 'UTF-8');
        $lokasi = htmlspecialchars($jadwal->getLokasiAtauLink(), ENT_QUOTES, 'UTF-8');
        $statusBadge = $this->buildStatusBadge($jadwal->getStatusHasil());

        return "<tr>
            <td class='col-id'>{$no}</td>
            <td>
                <strong>{$namaKandidat}</strong>
                <div class='subtext'>{$posisiKandidat}</div>
            </td>
            <td>
                <div>{$tahap}</div>
                <div class='subtext'>{$pewawancara}</div>
            </td>
            <td>{$tanggal}</td>
            <td>
                <div><strong>{$metode}</strong></div>
                <div class='subtext'>{$lokasi}</div>
            </td>
            <td>{$statusBadge}</td>
            <td class='col-actions'>
                <a href='index.php?module=jadwal&amp;screen=edit&amp;id={$id}' class='btn btn-edit'>Edit</a>
                <form method='post' action='index.php' style='display:inline;' onsubmit=\"return confirm('Hapus jadwal interview ini?')\">
                    <input type='hidden' name='module' value='jadwal'>
                    <input type='hidden' name='action' value='hapus'>
                    <input type='hidden' name='id' value='{$id}'>
                    <button type='submit' class='btn btn-delete'>Hapus</button>
                </form>
            </td>
        </tr>";
    }

    /**
     * @param list<Kandidat> $listKandidat
     */
    private function buildKandidatOptionsHtml(array $listKandidat, ?int $selectedId): string {
        if (empty($listKandidat)) {
            return '<option value="">-- Belum ada kandidat (tambahkan kandidat terlebih dahulu) --</option>';
        }

        $options = '<option value="">-- Pilih Kandidat --</option>';
        foreach ($listKandidat as $kandidat) {
            $id = (int)$kandidat->getId();
            $label = htmlspecialchars($kandidat->getNama() . ' — ' . $kandidat->getPosisi(), ENT_QUOTES, 'UTF-8');
            $selected = ($selectedId !== null && $selectedId === $id) ? ' selected' : '';
            $options .= "<option value='{$id}'{$selected}>{$label}</option>";
        }
        return $options;
    }

    /**
     * @param list<string> $choices
     */
    private function buildStaticOptionsHtml(array $choices, string $selectedValue): string {
        $html = '';
        foreach ($choices as $choice) {
            $safe = htmlspecialchars($choice, ENT_QUOTES, 'UTF-8');
            $selected = ($choice === $selectedValue) ? ' selected' : '';
            $html .= "<option value='{$safe}'{$selected}>{$safe}</option>";
        }
        return $html;
    }

    public function tampilkanJadwal(): string {
        $listJadwal = $this->model->getAllJadwal();
        $totalJadwal = count($listJadwal);
        $alertHtml = $this->consumeAlertHtml();

        $rowsHtml = '';
        if (empty($listJadwal)) {
            $rowsHtml = '<tr><td colspan="7" style="text-align:center;color:#6b7280;padding:24px;">Belum ada jadwal interview yang terdaftar.</td></tr>';
        } else {
            $no = 1;
            foreach ($listJadwal as $jadwal) {
                $rowsHtml .= $this->buildRowHtml($no, $jadwal);
                $no++;
            }
        }

        return $this->view->renderDaftar($rowsHtml, $totalJadwal, $alertHtml);
    }

    public function tampilkanFormJadwal(?int $id = null): string {
        $alertHtml = $this->consumeAlertHtml();
        $listKandidat = $this->modelKandidat->getAllKandidat();
        $submitDisabled = '';

        if (empty($listKandidat)) {
            $alertHtml .= "<div class='alert alert-error'>Tabel kandidat masih kosong. Silakan tambahkan data kandidat terlebih dahulu pada menu Kandidat Karyawan sebelum membuat jadwal interview.</div>";
            $submitDisabled = 'disabled';
        }

        if ($id !== null) {
            $jadwal = $this->model->getJadwalById($id);
            if ($jadwal === null) {
                $this->setFlash('error', 'Data jadwal interview tidak ditemukan.');
                $this->redirectToList();
            }

            $formData = [
                'alertHtml'           => $alertHtml,
                'id'                  => $jadwal->getId(),
                'kandidatOptionsHtml' => $this->buildKandidatOptionsHtml($listKandidat, $jadwal->getKandidatId()),
                'tahap'               => $jadwal->getTahap(),
                'pewawancara'         => $jadwal->getPewawancara(),
                'tanggalInterview'    => $this->formatTanggalInput($jadwal->getTanggalInterview()),
                'metodeOptionsHtml'   => $this->buildStaticOptionsHtml(self::ALLOWED_METODE, $jadwal->getMetode()),
                'lokasiAtauLink'      => $jadwal->getLokasiAtauLink(),
                'statusOptionsHtml'   => $this->buildStaticOptionsHtml(self::ALLOWED_STATUS, $jadwal->getStatusHasil()),
                'submitDisabled'      => $submitDisabled,
            ];
            return $this->view->renderForm("Ubah Jadwal Interview", "ubah", $formData);
        }

        $formData = [
            'alertHtml'           => $alertHtml,
            'kandidatOptionsHtml' => $this->buildKandidatOptionsHtml($listKandidat, null),
            'tanggalInterview'    => date('Y-m-d\T10:00'),
            'metodeOptionsHtml'   => $this->buildStaticOptionsHtml(self::ALLOWED_METODE, 'Online'),
            'statusOptionsHtml'   => $this->buildStaticOptionsHtml(self::ALLOWED_STATUS, 'Terjadwal'),
            'submitDisabled'      => $submitDisabled,
        ];
        return $this->view->renderForm("Tambah Jadwal Interview", "tambah", $formData);
    }

    public function tambahJadwal(
        int $kandidatId,
        string $tahap,
        string $pewawancara,
        string $tanggalInterview,
        string $metode,
        string $lokasiAtauLink,
        string $statusHasil
    ): void {
        $tahap = trim($tahap);
        $pewawancara = trim($pewawancara);
        $lokasiAtauLink = trim($lokasiAtauLink);
        $tanggalSql = $this->normalizeTanggalSql($tanggalInterview);
        $metodeValid = in_array($metode, self::ALLOWED_METODE, true) ? $metode : 'Online';
        $statusValid = in_array($statusHasil, self::ALLOWED_STATUS, true) ? $statusHasil : 'Terjadwal';

        if ($kandidatId <= 0 || $tahap === '' || $pewawancara === '' || $lokasiAtauLink === '' || $tanggalSql === null) {
            $this->setFlash('error', 'Seluruh kolom jadwal interview wajib diisi dengan benar.');
            header("Location: index.php?module=jadwal&screen=add");
            exit();
        }

        try {
            $this->model->addJadwal($kandidatId, $tahap, $pewawancara, $tanggalSql, $metodeValid, $lokasiAtauLink, $statusValid);
            $this->setFlash('success', 'Jadwal interview baru berhasil ditambahkan.');
        } catch (RuntimeException $e) {
            $this->setFlash('error', $this->translateDbError($e, 'Gagal menambahkan jadwal interview.'));
        }

        $this->redirectToList();
    }

    public function ubahJadwal(
        int $id,
        int $kandidatId,
        string $tahap,
        string $pewawancara,
        string $tanggalInterview,
        string $metode,
        string $lokasiAtauLink,
        string $statusHasil
    ): void {
        $tahap = trim($tahap);
        $pewawancara = trim($pewawancara);
        $lokasiAtauLink = trim($lokasiAtauLink);
        $tanggalSql = $this->normalizeTanggalSql($tanggalInterview);
        $metodeValid = in_array($metode, self::ALLOWED_METODE, true) ? $metode : 'Online';
        $statusValid = in_array($statusHasil, self::ALLOWED_STATUS, true) ? $statusHasil : 'Terjadwal';

        if ($id <= 0 || $kandidatId <= 0 || $tahap === '' || $pewawancara === '' || $lokasiAtauLink === '' || $tanggalSql === null) {
            $this->setFlash('error', 'Data perubahan jadwal interview tidak lengkap atau tidak valid.');
            $this->redirectToList();
        }

        try {
            $this->model->updateJadwal($id, $kandidatId, $tahap, $pewawancara, $tanggalSql, $metodeValid, $lokasiAtauLink, $statusValid);
            $this->setFlash('success', 'Jadwal interview berhasil diperbarui.');
        } catch (RuntimeException $e) {
            $this->setFlash('error', $this->translateDbError($e, 'Gagal memperbarui jadwal interview.'));
        }

        $this->redirectToList();
    }

    public function hapusJadwal(int $id): void {
        if ($id <= 0) {
            $this->setFlash('error', 'ID jadwal interview tidak valid.');
            $this->redirectToList();
        }

        try {
            $this->model->deleteJadwal($id);
            $this->setFlash('success', 'Jadwal interview berhasil dihapus.');
        } catch (RuntimeException $e) {
            $this->setFlash('error', $this->translateDbError($e, 'Gagal menghapus jadwal interview.'));
        }

        $this->redirectToList();
    }
}
