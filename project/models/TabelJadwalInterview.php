<?php
declare(strict_types=1);

require_once __DIR__ . '/DB.php';
require_once __DIR__ . '/KontrakModelJadwal.php';
require_once __DIR__ . '/JadwalInterview.php';

class TabelJadwalInterview extends DB implements KontrakModelJadwal {

    public function __construct(
        string $host = "localhost",
        string $db_name = "mvp_kandidat_db",
        string $username = "root",
        string $password = ""
    ) {
        parent::__construct($host, $db_name, $username, $password);
    }

    /**
     * Memetakan baris hasil JOIN jadwal_interview dan kandidat menjadi objek JadwalInterview.
     *
     * @param array<string, mixed> $row
     */
    private function mapRowToJadwal(array $row): JadwalInterview {
        return new JadwalInterview(
            (int)$row['id'],
            (int)$row['kandidat_id'],
            (string)$row['namaKandidat'],
            (string)$row['posisiKandidat'],
            (string)$row['tahap'],
            (string)$row['pewawancara'],
            (string)$row['tanggalInterview'],
            (string)$row['metode'],
            (string)$row['lokasiAtauLink'],
            (string)$row['statusHasil']
        );
    }

    /**
     * @return list<JadwalInterview>
     */
    public function getAllJadwal(): array {
        $query = "SELECT j.id, j.kandidat_id, k.nama AS namaKandidat, k.posisi AS posisiKandidat,
                         j.tahap, j.pewawancara, j.tanggalInterview, j.metode, j.lokasiAtauLink, j.statusHasil
                  FROM jadwal_interview j
                  INNER JOIN kandidat k ON j.kandidat_id = k.id
                  ORDER BY j.tanggalInterview ASC, j.id ASC";
        $this->executeQuery($query);
        $rows = $this->getAllResult();

        $list = [];
        foreach ($rows as $row) {
            $list[] = $this->mapRowToJadwal($row);
        }
        return $list;
    }

    public function getJadwalById(int $id): ?JadwalInterview {
        $query = "SELECT j.id, j.kandidat_id, k.nama AS namaKandidat, k.posisi AS posisiKandidat,
                         j.tahap, j.pewawancara, j.tanggalInterview, j.metode, j.lokasiAtauLink, j.statusHasil
                  FROM jadwal_interview j
                  INNER JOIN kandidat k ON j.kandidat_id = k.id
                  WHERE j.id = :id
                  LIMIT 1";
        $this->executeQuery($query, [':id' => $id]);
        $rows = $this->getAllResult();
        if (empty($rows)) {
            return null;
        }
        return $this->mapRowToJadwal($rows[0]);
    }

    public function addJadwal(
        int $kandidatId,
        string $tahap,
        string $pewawancara,
        string $tanggalInterview,
        string $metode,
        string $lokasiAtauLink,
        string $statusHasil
    ): void {
        $query = "INSERT INTO jadwal_interview
                  (kandidat_id, tahap, pewawancara, tanggalInterview, metode, lokasiAtauLink, statusHasil)
                  VALUES (:kandidat_id, :tahap, :pewawancara, :tanggalInterview, :metode, :lokasiAtauLink, :statusHasil)";
        $this->executeQuery($query, [
            ':kandidat_id' => $kandidatId,
            ':tahap' => $tahap,
            ':pewawancara' => $pewawancara,
            ':tanggalInterview' => $tanggalInterview,
            ':metode' => $metode,
            ':lokasiAtauLink' => $lokasiAtauLink,
            ':statusHasil' => $statusHasil,
        ]);
    }

    public function updateJadwal(
        int $id,
        int $kandidatId,
        string $tahap,
        string $pewawancara,
        string $tanggalInterview,
        string $metode,
        string $lokasiAtauLink,
        string $statusHasil
    ): void {
        $query = "UPDATE jadwal_interview
                  SET kandidat_id = :kandidat_id,
                      tahap = :tahap,
                      pewawancara = :pewawancara,
                      tanggalInterview = :tanggalInterview,
                      metode = :metode,
                      lokasiAtauLink = :lokasiAtauLink,
                      statusHasil = :statusHasil
                  WHERE id = :id";
        $this->executeQuery($query, [
            ':id' => $id,
            ':kandidat_id' => $kandidatId,
            ':tahap' => $tahap,
            ':pewawancara' => $pewawancara,
            ':tanggalInterview' => $tanggalInterview,
            ':metode' => $metode,
            ':lokasiAtauLink' => $lokasiAtauLink,
            ':statusHasil' => $statusHasil,
        ]);
    }

    public function deleteJadwal(int $id): void {
        $query = "DELETE FROM jadwal_interview WHERE id = :id";
        $this->executeQuery($query, [':id' => $id]);
    }
}
