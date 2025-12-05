<?php

namespace App\Repositories;

use App\Models\Employee;
use Illuminate\Pagination\LengthAwarePaginator;

class EmployeeRepository
{
    public function getAll(int $perPage = 5): LengthAwarePaginator
    {
        return Employee::with('company')->paginate($perPage);
    }

    /**
     * Mencari employee berdasarkan ID
     * Menerima int atau string karena route parameter di Laravel selalu string
     * @param int|string $id ID employee
     * @return Employee|null Employee jika ditemukan, null jika tidak
     */
    public function findById(int|string $id): ?Employee
    {
        return Employee::with('company')->find($id);
    }

    public function create(array $data): Employee
    {
        return Employee::create($data);
    }

    public function update(Employee $employee, array $data): bool
    {
        return $employee->update($data);
    }

    public function delete(Employee $employee): bool
    {
        return $employee->delete();
    }
}

