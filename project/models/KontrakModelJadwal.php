<?php
declare(strict_types=1);

interface KontrakModelJadwal {
    /**
     * Mengambil seluruh data jadwal interview beserta relasi kandidat.
     *
     * @return list<JadwalInterview>
     */
    public function getAllJadwal(): array;

    /**
     * Mengambil satu jadwal interview berdasarkan ID.
     */
    public function getJadwalById(int $id): ?JadwalInterview;

    public function addJadwal(
        int $kandidatId,
        string $tahap,
        string $pewawancara,
        string $tanggalInterview,
        string $metode,
        string $lokasiAtauLink,
        string $statusHasil
    ): void;

    public function updateJadwal(
        int $id,
        int $kandidatId,
        string $tahap,
        string $pewawancara,
        string $tanggalInterview,
        string $metode,
        string $lokasiAtauLink,
        string $statusHasil
    ): void;

    public function deleteJadwal(int $id): void;
}
