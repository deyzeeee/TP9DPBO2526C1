<?php
declare(strict_types=1);

class JadwalInterview {
    private ?int $id;
    private int $kandidatId;
    private string $namaKandidat;
    private string $posisiKandidat;
    private string $tahap;
    private string $pewawancara;
    private string $tanggalInterview;
    private string $metode;
    private string $lokasiAtauLink;
    private string $statusHasil;

    public function __construct(
        ?int $id,
        int $kandidatId,
        string $namaKandidat,
        string $posisiKandidat,
        string $tahap,
        string $pewawancara,
        string $tanggalInterview,
        string $metode,
        string $lokasiAtauLink,
        string $statusHasil
    ) {
        $this->id = $id;
        $this->kandidatId = $kandidatId;
        $this->namaKandidat = $namaKandidat;
        $this->posisiKandidat = $posisiKandidat;
        $this->tahap = $tahap;
        $this->pewawancara = $pewawancara;
        $this->tanggalInterview = $tanggalInterview;
        $this->metode = $metode;
        $this->lokasiAtauLink = $lokasiAtauLink;
        $this->statusHasil = $statusHasil;
    }

    public function getId(): ?int { return $this->id; }
    public function getKandidatId(): int { return $this->kandidatId; }
    public function getNamaKandidat(): string { return $this->namaKandidat; }
    public function getPosisiKandidat(): string { return $this->posisiKandidat; }
    public function getTahap(): string { return $this->tahap; }
    public function getPewawancara(): string { return $this->pewawancara; }
    public function getTanggalInterview(): string { return $this->tanggalInterview; }
    public function getMetode(): string { return $this->metode; }
    public function getLokasiAtauLink(): string { return $this->lokasiAtauLink; }
    public function getStatusHasil(): string { return $this->statusHasil; }

    public function setKandidatId(int $kandidatId): void { $this->kandidatId = $kandidatId; }
    public function setNamaKandidat(string $namaKandidat): void { $this->namaKandidat = $namaKandidat; }
    public function setPosisiKandidat(string $posisiKandidat): void { $this->posisiKandidat = $posisiKandidat; }
    public function setTahap(string $tahap): void { $this->tahap = $tahap; }
    public function setPewawancara(string $pewawancara): void { $this->pewawancara = $pewawancara; }
    public function setTanggalInterview(string $tanggalInterview): void { $this->tanggalInterview = $tanggalInterview; }
    public function setMetode(string $metode): void { $this->metode = $metode; }
    public function setLokasiAtauLink(string $lokasiAtauLink): void { $this->lokasiAtauLink = $lokasiAtauLink; }
    public function setStatusHasil(string $statusHasil): void { $this->statusHasil = $statusHasil; }
}
