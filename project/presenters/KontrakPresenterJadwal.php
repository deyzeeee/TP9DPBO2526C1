<?php
declare(strict_types=1);

interface KontrakPresenterJadwal {
    public function tampilkanJadwal(): string;
    public function tampilkanFormJadwal(?int $id = null): string;

    public function tambahJadwal(
        int $kandidatId,
        string $tahap,
        string $pewawancara,
        string $tanggalInterview,
        string $metode,
        string $lokasiAtauLink,
        string $statusHasil
    ): void;

    public function ubahJadwal(
        int $id,
        int $kandidatId,
        string $tahap,
        string $pewawancara,
        string $tanggalInterview,
        string $metode,
        string $lokasiAtauLink,
        string $statusHasil
    ): void;

    public function hapusJadwal(int $id): void;
}
