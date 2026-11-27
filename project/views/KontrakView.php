<?php
declare(strict_types=1);

/**
 * Kontrak View (Strict Passive View)
 * View hanya membaca template HTML dan mengganti token placeholder siap pakai.
 */
interface KontrakView {
    public function renderDaftar(string $tableRowsHtml, int $totalData, string $alertHtml = ''): string;

    /**
     * @param string $title
     * @param string $action
     * @param array<string, mixed> $formData
     */
    public function renderForm(string $title, string $action, array $formData = []): string;
}
