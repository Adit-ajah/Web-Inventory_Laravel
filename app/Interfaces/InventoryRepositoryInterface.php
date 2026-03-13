<?php

namespace App\Interfaces;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * InventoryRepositoryInterface
 *
 * Interface untuk kontrak operasi CRUD pada inventory.
 * Menerapkan: Interface (poin h)
 *
 * @package App\Interfaces
 */
interface InventoryRepositoryInterface
{
    /**
     * Ambil semua data dengan pagination
     *
     * @param  int                   $perPage Jumlah data per halaman
     * @return LengthAwarePaginator
     */
    public function getAllPaginated(int $perPage = 15): LengthAwarePaginator;

    /**
     * Cari data berdasarkan ID
     *
     * @param  int   $id Primary key
     * @return mixed
     */
    public function findById(int $id): mixed;

    /**
     * Simpan data baru
     *
     * @param  array<string, mixed> $data Array data yang akan disimpan
     * @return mixed
     */
    public function create(array $data): mixed;

    /**
     * Update data berdasarkan ID
     *
     * @param  int                  $id   Primary key
     * @param  array<string, mixed> $data Array data baru
     * @return bool
     */
    public function update(int $id, array $data): bool;

    /**
     * Hapus data berdasarkan ID
     *
     * @param  int  $id Primary key
     * @return bool
     */
    public function delete(int $id): bool;
}
