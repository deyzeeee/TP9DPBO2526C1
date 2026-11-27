<?php
declare(strict_types=1);

require_once __DIR__ . '/KontrakView.php';

class ViewKandidat implements KontrakView {
    private string $skinPath;
    private string $formPath;

    public function __construct(string $skinPath = '', string $formPath = '') {
        $this->skinPath = $skinPath ?: __DIR__ . '/../template/skin.html';
        $this->formPath = $formPath ?: __DIR__ . '/../template/form.html';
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
            '{{ALERT_BOX}}'        => (string)($formData['alertHtml'] ?? ''),
            '{{FORM_TITLE}}'       => htmlspecialchars($title, ENT_QUOTES, 'UTF-8'),
            '{{ACTION}}'           => htmlspecialchars($action, ENT_QUOTES, 'UTF-8'),
            '{{ID}}'               => htmlspecialchars((string)($formData['id'] ?? ''), ENT_QUOTES, 'UTF-8'),
            '{{NAMA}}'             => htmlspecialchars((string)($formData['nama'] ?? ''), ENT_QUOTES, 'UTF-8'),
            '{{POSISI}}'           => htmlspecialchars((string)($formData['posisi'] ?? ''), ENT_QUOTES, 'UTF-8'),
            '{{DOMISILI}}'         => htmlspecialchars((string)($formData['domisili'] ?? ''), ENT_QUOTES, 'UTF-8'),
            '{{SKOR_TES}}'         => htmlspecialchars((string)($formData['skorTes'] ?? 0), ENT_QUOTES, 'UTF-8'),
            '{{PENGALAMAN_TAHUN}}' => htmlspecialchars((string)($formData['pengalamanTahun'] ?? 0), ENT_QUOTES, 'UTF-8'),
        ];

        return str_replace(array_keys($tokens), array_values($tokens), $template);
    }
}
