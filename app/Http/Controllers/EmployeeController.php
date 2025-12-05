<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmployeeRequest;
use App\Http\Requests\EmployeeImportRequest;
use App\Repositories\EmployeeRepository;
use App\Repositories\CompanyRepository;
use App\Imports\EmployeesImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class EmployeeController extends Controller
{
    public function __construct(
        private EmployeeRepository $employeeRepository,
        private CompanyRepository $companyRepository
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employees = $this->employeeRepository->getAll(5);
        return view('employees.index', compact('employees'));
    }

    /**
     * Show the form for creating a new resource.
     * Companies akan di-load via AJAX menggunakan Select2
     */
    public function create()
    {
        return view('employees.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EmployeeRequest $request)
    {
        $data = $request->validated();
        $this->employeeRepository->create($data);
        
        return redirect()->route('employees.index')
            ->with('success', 'Employee created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $employee = $this->employeeRepository->findById($id);
        
        if (!$employee) {
            abort(404);
        }
        
        return view('employees.show', compact('employee'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $employee = $this->employeeRepository->findById($id);
        
        if (!$employee) {
            abort(404);
        }
        
        // Companies akan di-load via AJAX menggunakan Select2
        return view('employees.edit', compact('employee'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EmployeeRequest $request, string $id)
    {
        $employee = $this->employeeRepository->findById($id);
        
        if (!$employee) {
            abort(404);
        }
        
        $data = $request->validated();
        $this->employeeRepository->update($employee, $data);
        
        return redirect()->route('employees.index')
            ->with('success', 'Employee updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $employee = $this->employeeRepository->findById($id);
        
        if (!$employee) {
            abort(404);
        }
        
        $this->employeeRepository->delete($employee);
        
        return redirect()->route('employees.index')
            ->with('success', 'Employee deleted successfully.');
    }

    /**
     * Show import form untuk upload file Excel
     */
    public function showImportForm()
    {
        return view('employees.import');
    }

    /**
     * Import employees dari file Excel
     * Menggunakan chunking per 10 records untuk efisiensi memory
     * Validasi menggunakan EmployeeImportRequest
     */
    public function import(EmployeeImportRequest $request)
    {
        try {
            // Import file Excel dengan chunking 10 records per batch
            // Chunking membantu menghemat memory saat import data besar
            Excel::import(new EmployeesImport($this->employeeRepository), $request->file('file'));
            
            return redirect()->route('employees.index')
                ->with('success', 'Employees imported successfully.');
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => 'Import failed: ' . $e->getMessage()]);
        }
    }
}
