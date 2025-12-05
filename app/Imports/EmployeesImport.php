<?php

namespace App\Imports;

use App\Models\Employee;
use App\Repositories\EmployeeRepository;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Validation\Rule;

/**
 * Import class untuk employees dari Excel
 * Menggunakan chunking per 10 records untuk efisiensi memory
 * Format Excel: nama, email, company_id (atau company_nama untuk lookup)
 */
class EmployeesImport implements ToModel, WithChunkReading, WithHeadingRow, WithValidation
{
    public function __construct(
        private EmployeeRepository $employeeRepository
    ) {}

    /**
     * Mapping data dari Excel row ke model Employee
     * Format: nama, email, company_id atau company_nama
     */
    public function model(array $row)
    {
        // Cari company_id berdasarkan nama company jika company_id tidak ada
        $companyId = $row['company_id'] ?? null;
        
        if (!$companyId && isset($row['company_nama'])) {
            $company = \App\Models\Company::where('nama', $row['company_nama'])->first();
            $companyId = $company?->id;
        }
        
        // Skip jika company tidak ditemukan
        if (!$companyId) {
            return null;
        }
        
        return new Employee([
            'nama' => $row['nama'],
            'email' => $row['email'],
            'company_id' => $companyId,
        ]);
    }

    /**
     * Chunk size: 10 records per batch
     * Membantu menghemat memory saat import data besar
     */
    public function chunkSize(): int
    {
        return 10;
    }

    /**
     * Validasi setiap row sebelum di-import
     */
    public function rules(): array
    {
        return [
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'company_id' => 'nullable|exists:companies,id',
            'company_nama' => 'nullable|string|max:255',
        ];
    }
}
