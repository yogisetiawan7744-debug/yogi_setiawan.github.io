<?php
/**
 * Class AuditLog
 * Mencatat aktivitas dosen selama jam mengajar
 */
class AuditLog
{
    private array $logs;

    public function __construct()
    {
        $this->logs = [
            [
                'id'          => 1,
                'id_dosen'    => 'D003',
                'nama_dosen'  => 'Dr. Ahmad Fauzi, M.T.',
                'aktivitas'   => 'Mengajar Algoritma & Pemrograman',
                'ruangan'     => 'Lab Komputer A',
                'jam_mulai'   => '08:00',
                'jam_selesai' => '10:00',
                'tanggal'     => '2025-01-15',
                'status'      => 'Hadir',
            ],
            [
                'id'          => 2,
                'id_dosen'    => 'D001',
                'nama_dosen'  => 'Dr. Siti Rahayu, M.Kom.',
                'aktivitas'   => 'Mengajar Struktur Data',
                'ruangan'     => 'Ruang 301',
                'jam_mulai'   => '10:00',
                'jam_selesai' => '12:00',
                'tanggal'     => '2025-01-15',
                'status'      => 'Hadir',
            ],
            [
                'id'          => 3,
                'id_dosen'    => 'D002',
                'nama_dosen'  => 'Budi Santoso, M.T.',
                'aktivitas'   => 'Mengajar Basis Data',
                'ruangan'     => 'Lab Komputer B',
                'jam_mulai'   => '13:00',
                'jam_selesai' => '15:00',
                'tanggal'     => '2025-01-15',
                'status'      => 'Hadir',
            ],
            [
                'id'          => 4,
                'id_dosen'    => 'D004',
                'nama_dosen'  => "Ahmad Syafi'un, M.Kom.",
                'aktivitas'   => 'Mengajar Pemrograman Web',
                'ruangan'     => 'Lab Komputer C',
                'jam_mulai'   => '08:00',
                'jam_selesai' => '09:40',
                'tanggal'     => '2025-01-15',
                'status'      => 'Tidak Hadir',
            ],
            [
                'id'          => 5,
                'id_dosen'    => 'D003',
                'nama_dosen'  => 'Dr. Ahmad Fauzi, M.T.',
                'aktivitas'   => 'Rapat Akademik & Koordinasi',
                'ruangan'     => 'Ruang Rapat',
                'jam_mulai'   => '15:00',
                'jam_selesai' => '16:30',
                'tanggal'     => '2025-01-15',
                'status'      => 'Hadir',
            ],
            [
                'id'          => 6,
                'id_dosen'    => 'D001',
                'nama_dosen'  => 'Dr. Siti Rahayu, M.Kom.',
                'aktivitas'   => 'Bimbingan Tugas Akhir Mahasiswa',
                'ruangan'     => 'Ruang Dosen',
                'jam_mulai'   => '13:00',
                'jam_selesai' => '14:30',
                'tanggal'     => '2025-01-15',
                'status'      => 'Hadir',
            ],
            [
                'id'          => 7,
                'id_dosen'    => 'D002',
                'nama_dosen'  => 'Budi Santoso, M.T.',
                'aktivitas'   => 'Mengajar Pemrograman Lanjut',
                'ruangan'     => 'Lab Komputer A',
                'jam_mulai'   => '10:00',
                'jam_selesai' => '12:00',
                'tanggal'     => '2025-01-16',
                'status'      => 'Hadir',
            ],
            [
                'id'          => 8,
                'id_dosen'    => 'D004',
                'nama_dosen'  => "Ahmad Syafi'un, M.Kom.",
                'aktivitas'   => 'Mengajar Kecerdasan Buatan',
                'ruangan'     => 'Ruang 401',
                'jam_mulai'   => '08:00',
                'jam_selesai' => '10:00',
                'tanggal'     => '2025-01-16',
                'status'      => 'Hadir',
            ],
        ];
    }

    public function getAll(): array { return $this->logs; }
    public function count(): int { return count($this->logs); }
    public function countByStatus(string $status): int
    {
        return count(array_filter($this->logs, fn($l) => $l['status'] === $status));
    }
    public function attendanceRate(): float
    {
        if ($this->count() === 0) return 0.0;
        return round(($this->countByStatus('Hadir') / $this->count()) * 100, 1);
    }
}
