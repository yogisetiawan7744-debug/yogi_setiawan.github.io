<?php
/**
 * Class Dosen
 * Model data dosen program studi Teknik Informatika UNSIQ
 */
class Dosen
{
    private array $data;

    public function __construct()
    {
        $this->data = [
            [
                'id'     => 'D001',
                'nama'   => 'Dr. Siti Rahayu, M.Kom.',
                'email'  => 'siti.rahayu@unsiq.ac.id',
                'prodi'  => 'Teknik Informatika',
                'foto'   => 'assets/img/kayes.jpg',
                'status' => 'Aktif',
                'nidn'   => '0215018002',
            ],
            [
                'id'     => 'D002',
                'nama'   => 'Budi Santoso, M.T.',
                'email'  => 'budi.santoso@unsiq.ac.id',
                'prodi'  => 'Teknik Informatika',
                'foto'   => 'assets/img/kiboy.jpg',
                'status' => 'Aktif',
                'nidn'   => '0302018503',
            ],
            [
                'id'     => 'D003',
                'nama'   => 'Dr. Ahmad Fauzi, M.T.',
                'email'  => 'ahmad.fauzi@unsiq.ac.id',
                'prodi'  => 'Teknik Informatika',
                'foto'   => 'assets/img/kairi.jpg',
                'status' => 'Aktif',
                'nidn'   => '0101017501',
            ],
            [
                'id'     => 'D004',
                'nama'   => "Ahmad Syafi'un, M.Kom.",
                'email'  => 'ahmad.syafiun@unsiq.ac.id',
                'prodi'  => 'Teknik Informatika',
                'foto'   => 'assets/img/lutfi.jpg',
                'status' => 'Aktif',
                'nidn'   => '0420019004',
            ],
        ];
    }

    /** Ambil semua data dosen */
    public function getAll(): array
    {
        return $this->data;
    }

    public function getById(string $id): ?array
    {
        foreach ($this->data as $dosen) {
            if ($dosen['id'] === $id) return $dosen;
        }
        return null;
    }

    public function count(): int
    {
        return count($this->data);
    }

    public function countByStatus(string $status): int
    {
        return count(array_filter($this->data, fn($d) => $d['status'] === $status));
    }
}
