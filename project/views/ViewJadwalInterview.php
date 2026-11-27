<?php
declare(strict_types=1);

require_once __DIR__ . '/KontrakView.php';

class ViewJadwalInterview implements KontrakView {
    private string $skinPath;
    private string $formPath;

    public function __construct(string $skinPath = '', string $formPath = '') {
        $this->skinPath = $skinPath ?: __DIR__ . '/../template/skin_jadwal.html';
        $this->formPath = $formPath ?: __DIR__ . '/../template/form_jadwal.html';
    }

    public function renderDaftar(string $tableRowsHtml, int $totalData, string $alertHtml = ''): string {
        $template = (string)file_get_contents($this->skinPath);

        $tokens = [
            '{{ALERT_BOX}}'  => $alertHtml,
            '{{TABLE_ROWS}}' => $tableRowsHtml,
            '{{TOTAL_DATA}}' => (string)$totalData,
        ];

        return str_replace(array_keys($tokens), array_values($tokens), $template);
    }

    /**
     * @param string $title
     * @param string $action
     * @param array<string, mixed> $formData
     */
    public function renderForm(string $title, string $action, array $formData = []): string {
        $template = (string)file_get_contents($this->formPath);

        $tokens = [
            '{{ALERT_BOX}}'         => (string)($formData['alertHtml'] ?? ''),
            '{{FORM_TITLE}}'        => htmlspecialchars($title, ENT_QUOTES, 'UTF-8'),
            '{{ACTION}}'            => htmlspecialchars($action, ENT_QUOTES, 'UTF-8'),
            '{{ID}}'                => htmlspecialchars((string)($formData['id'] ?? ''), ENT_QUOTES, 'UTF-8'),
            '{{KANDIDAT_OPTIONS}}'  => (string)($formData['kandidatOptionsHtml'] ?? ''),
            '{{TAHAP}}'             => htmlspecialchars((string)($formData['tahap'] ?? ''), ENT_QUOTES, 'UTF-8'),
            '{{PEWAWANCARA}}'       => htmlspecialchars((string)($formData['pewawancara'] ?? ''), ENT_QUOTES, 'UTF-8'),
            '{{TANGGAL_INTERVIEW}}' => htmlspecialchars((string)($formData['tanggalInterview'] ?? ''), ENT_QUOTES, 'UTF-8'),
            '{{METODE_OPTIONS}}'    => (string)($formData['metodeOptionsHtml'] ?? ''),
            '{{LOKASI_ATAU_LINK}}'  => htmlspecialchars((string)($formData['lokasiAtauLink'] ?? ''), ENT_QUOTES, 'UTF-8'),
            '{{STATUS_OPTIONS}}'    => (string)($formData['statusOptionsHtml'] ?? ''),
            '{{SUBMIT_DISABLED}}'   => (string)($formData['submitDisabled'] ?? ''),
        ];

        return str_replace(array_keys($tokens), array_values($tokens), $template);
    }
}
