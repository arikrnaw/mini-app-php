<?php

namespace App\Http\Controllers;

use App\Http\Requests\CompanyRequest;
use App\Repositories\CompanyRepository;
use App\Repositories\EmployeeRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\Snappy\Facades\SnappyPdf;

class CompanyController extends Controller
{
    public function __construct(
        private CompanyRepository $companyRepository,
        private EmployeeRepository $employeeRepository
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $companies = $this->companyRepository->getAll(5);
        return view('companies.index', compact('companies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('companies.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CompanyRequest $request)
    {
        try {
            $data = $request->validated();
            
            if ($request->hasFile('logo')) {
                $file = $request->file('logo');
                
                // Pastikan file valid
                if ($file->isValid()) {
                    $logoPath = $file->store('company', 'local');
                    
                    if ($logoPath) {
                        $data['logo'] = $logoPath;
                    } else {
                        return back()->withInput()->withErrors(['logo' => 'Failed to upload logo.']);
                    }
                } else {
                    return back()->withInput()->withErrors(['logo' => 'Invalid file upload.']);
                }
            }
            
            $this->companyRepository->create($data);
            
            return redirect()->route('companies.index')
                ->with('success', 'Company created successfully.');
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => 'Error: ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $company = $this->companyRepository->findById($id);
        
        if (!$company) {
            abort(404);
        }
        
        return view('companies.show', compact('company'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $company = $this->companyRepository->findById($id);
        
        if (!$company) {
            abort(404);
        }
        
        return view('companies.edit', compact('company'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CompanyRequest $request, string $id)
    {
        $company = $this->companyRepository->findById($id);
        
        if (!$company) {
            abort(404);
        }
        
        try {
            $data = $request->validated();
            
            if ($request->hasFile('logo')) {
                $file = $request->file('logo');
                
                // Pastikan file valid
                if ($file->isValid()) {
                    // Hapus logo lama jika ada
                    if ($company->logo) {
                        Storage::disk('local')->delete($company->logo);
                    }
                    
                    $logoPath = $file->store('company', 'local');
                    
                    if ($logoPath) {
                        $data['logo'] = $logoPath;
                    } else {
                        return back()->withInput()->withErrors(['logo' => 'Failed to upload logo.']);
                    }
                } else {
                    return back()->withInput()->withErrors(['logo' => 'Invalid file upload.']);
                }
            } else {
                // Jika tidak ada logo baru, tetap gunakan logo lama
                unset($data['logo']);
            }
            
            $this->companyRepository->update($company, $data);
            
            return redirect()->route('companies.index')
                ->with('success', 'Company updated successfully.');
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => 'Error: ' . $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $company = $this->companyRepository->findById($id);
        
        if (!$company) {
            abort(404);
        }
        
        // Hapus logo jika ada
        if ($company->logo) {
            Storage::disk('local')->delete($company->logo);
        }
        
        $this->companyRepository->delete($company);
        
        return redirect()->route('companies.index')
            ->with('success', 'Company deleted successfully.');
    }

    /**
     * Export employees data to PDF for a specific company
     * Menggunakan laravel-snappy untuk generate PDF dari HTML view
     */
    public function exportEmployeesPdf(string $id)
    {
        $company = $this->companyRepository->findById($id);
        
        if (!$company) {
            abort(404);
        }
        
        // Ambil semua employees dari company ini
        $employees = $company->employees;
        
        // Generate PDF dari view
        $pdf = SnappyPdf::loadView('companies.employees-pdf', compact('company', 'employees'));
        
        // Set nama file dengan format: employees-{company-name}-{date}.pdf
        $filename = 'employees-' . str_replace(' ', '-', strtolower($company->nama)) . '-' . date('Y-m-d') . '.pdf';
        
        // Return PDF sebagai download
        return $pdf->download($filename);
    }

    /**
     * API endpoint untuk Select2 company dengan AJAX pagination
     * Mengembalikan data companies dalam format yang sesuai dengan Select2
     */
    public function apiCompanies(Request $request)
    {
        $search = $request->get('search', '');
        $page = $request->get('page', 1);
        $perPage = 10; // Pagination per 10 items untuk Select2
        
        $query = \App\Models\Company::query();
        
        // Filter berdasarkan search term jika ada
        if ($search) {
            $query->where('nama', 'like', '%' . $search . '%');
        }
        
        // Paginate hasil
        $companies = $query->paginate($perPage, ['*'], 'page', $page);
        
        // Format response sesuai Select2
        return response()->json([
            'results' => $companies->map(function ($company) {
                return [
                    'id' => $company->id,
                    'text' => $company->nama,
                ];
            }),
            'pagination' => [
                'more' => $companies->hasMorePages(),
            ],
        ]);
    }
}
