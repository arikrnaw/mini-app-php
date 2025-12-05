<?php

namespace App\Repositories;

use App\Models\Company;
use Illuminate\Pagination\LengthAwarePaginator;

class CompanyRepository
{
    public function getAll(int $perPage = 5): LengthAwarePaginator
    {
        return Company::paginate($perPage);
    }

    /**
     * Mencari company berdasarkan ID
     * Menerima int atau string karena route parameter di Laravel selalu string
     * @param int|string $id ID company
     * @return Company|null Company jika ditemukan, null jika tidak
     */
    public function findById(int|string $id): ?Company
    {
        return Company::find($id);
    }

    public function create(array $data): Company
    {
        return Company::create($data);
    }

    public function update(Company $company, array $data): bool
    {
        return $company->update($data);
    }

    public function delete(Company $company): bool
    {
        return $company->delete();
    }
}

