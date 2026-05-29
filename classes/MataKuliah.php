<?php
/**
 * Class MataKuliah
 * Model data mata kuliah program studi Teknik Informatika
 */
class MataKuliah
{
    private array $data;

    public function __construct()
    {
        $this->data = [
            ['id' => 1, 'kode' => 'IF101', 'nama' => 'Algoritma & Pemrograman',  'sks' => 3],
            ['id' => 2, 'kode' => 'IF201', 'nama' => 'Struktur Data',             'sks' => 3],
            ['id' => 3, 'kode' => 'IF301', 'nama' => 'Basis Data',                'sks' => 3],
            ['id' => 4, 'kode' => 'IF401', 'nama' => 'Pemrograman Web',           'sks' => 2],
        ];
    }

    /** Ambil semua mata kuliah */
    public function getAll(): array
    {
        return $this->data;
    }

    /**
     * Cari mata kuliah berdasarkan ID
     * @param int $id
     * @return array|null
     */
    public function getById(int $id): ?array
    {
        foreach ($this->data as $mk) {
            if ($mk['id'] === $id) {
                return $mk;
            }
        }
        return null;
    }

    /** Jumlah total mata kuliah */
    public function count(): int
    {
        return count($this->data);
    }

    /** Jumlah total SKS yang tersedia */
    public function totalSKS(): int
    {
        return (int) array_sum(array_column($this->data, 'sks'));
    }
}
