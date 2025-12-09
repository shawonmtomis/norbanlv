<?php

namespace App\Http\Controllers\System;

use App\Http\Controllers\Controller;
use App\Models\System\Bank;
use App\Http\Requests\StoreBankRequest;
use App\Http\Requests\UpdateBankRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BankController extends Controller
{
    /**
     * Display a listing of the banks with filtering and statistics.
     */
    public function index(Request $request)
    {
        $query = Bank::query();

        // Search functionality
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filter by bank type
        if ($request->filled('bank_type')) {
            $query->byType($request->bank_type);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }

        // Filter by country
        if ($request->filled('country')) {
            $query->byCountry($request->country);
        }

        // Filter by city
        if ($request->filled('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }

        // Date range filter
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $perPage = $request->get('per_page', 15);
        $banks = $query->paginate($perPage);

        // Statistics
        $statistics = Bank::getStatistics();
        $typeWiseStats = Bank::getTypeWiseStatistics();

        // For AJAX requests (filtering)
        if ($request->ajax()) {
            return response()->json([
                'html' => view('system.banks.partials.table', compact('banks'))->render(),
                'pagination' => $banks->links()->render(),
            ]);
        }

        return view('system.banks.index', compact('banks', 'statistics', 'typeWiseStats'));
    }

    /**
     * Show the form for creating a new bank.
     */
    public function create()
    {
        return view('system.banks.create');
    }

    /**
     * Store a newly created bank in storage.
     */
    public function store(StoreBankRequest $request)
    {
        $validatedData = $request->validated();

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('banks/logos', 'public');
            $validatedData['logo'] = $logoPath;
        }

        // Handle document uploads
        if ($request->hasFile('documents')) {
            $documentPaths = [];
            foreach ($request->file('documents') as $file) {
                $path = $file->store('banks/documents', 'public');
                $documentPaths[] = [
                    'name' => $file->getClientOriginalName(),
                    'path' => $path,
                    'size' => $file->getSize(),
                    'type' => $file->getClientMimeType(),
                ];
            }
            $validatedData['documents'] = $documentPaths;
        }

        // Set default country if not provided
        if (empty($validatedData['country'])) {
            $validatedData['country'] = 'Bangladesh';
        }

        $bank = Bank::create($validatedData);

        return redirect()->route('system.banks.index')
            ->with('success', 'Bank created successfully. Bank Code: ' . $bank->bank_code);
    }

    /**
     * Display the specified bank with statistics.
     */
    public function show(Bank $bank)
    {
        // Load relationships if they exist
        // $bank->load(['accounts']);

        return view('system.banks.show', compact('bank'));
    }

    /**
     * Show the form for editing the specified bank.
     */
    public function edit(Bank $bank)
    {
        return view('system.banks.edit', compact('bank'));
    }

    /**
     * Update the specified bank in storage.
     */
    public function update(UpdateBankRequest $request, Bank $bank)
    {
        $validatedData = $request->validated();

        // Handle logo upload
        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($bank->logo && Storage::disk('public')->exists($bank->logo)) {
                Storage::disk('public')->delete($bank->logo);
            }
            
            $logoPath = $request->file('logo')->store('banks/logos', 'public');
            $validatedData['logo'] = $logoPath;
        }

        // Handle document uploads
        if ($request->hasFile('documents')) {
            $existingDocuments = $bank->documents ?? [];
            
            foreach ($request->file('documents') as $file) {
                $path = $file->store('banks/documents', 'public');
                $existingDocuments[] = [
                    'name' => $file->getClientOriginalName(),
                    'path' => $path,
                    'size' => $file->getSize(),
                    'type' => $file->getClientMimeType(),
                ];
            }
            $validatedData['documents'] = $existingDocuments;
        }

        $bank->update($validatedData);

        return redirect()->route('system.banks.index')
            ->with('success', 'Bank updated successfully.');
    }

    /**
     * Remove the specified bank from storage (soft delete).
     */
    public function destroy(Bank $bank)
    {
        // Check if bank has related records
        // if ($bank->accounts()->count() > 0) {
        //     return redirect()->back()
        //         ->with('error', 'Cannot delete bank with existing accounts.');
        // }

        $bank->delete();

        return redirect()->route('system.banks.index')
            ->with('success', 'Bank deleted successfully.');
    }

    /**
     * Restore a soft-deleted bank.
     */
    public function restore($id)
    {
        $bank = Bank::withTrashed()->findOrFail($id);
        $bank->restore();

        return redirect()->route('system.banks.index')
            ->with('success', 'Bank restored successfully.');
    }

    /**
     * Force delete a bank permanently.
     */
    public function forceDelete($id)
    {
        $bank = Bank::withTrashed()->findOrFail($id);
        
        // Delete associated files
        if ($bank->logo && Storage::disk('public')->exists($bank->logo)) {
            Storage::disk('public')->delete($bank->logo);
        }

        if ($bank->documents) {
            foreach ($bank->documents as $document) {
                if (isset($document['path']) && Storage::disk('public')->exists($document['path'])) {
                    Storage::disk('public')->delete($document['path']);
                }
            }
        }

        $bank->forceDelete();

        return redirect()->route('system.banks.index')
            ->with('success', 'Bank permanently deleted.');
    }

    /**
     * Get banks for API/AJAX calls.
     */
    public function api(Request $request)
    {
        $query = Bank::active();

        if ($request->filled('type')) {
            $query->byType($request->type);
        }

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        $banks = $query->select('id', 'bank_code', 'name', 'bank_type', 'city', 'swift_code')
                      ->limit(50)
                      ->get();

        return response()->json($banks);
    }

    /**
     * Export banks data.
     */
    public function export(Request $request)
    {
        $query = Bank::query();
        
        if ($request->filled('type')) {
            $query->byType($request->type);
        }
        
        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }

        $banks = $query->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="banks.csv"',
        ];

        $callback = function() use ($banks) {
            $file = fopen('php://output', 'w');
            
            // CSV Header
            fputcsv($file, [
                'Bank Code', 'Name', 'Type', 'Swift Code', 'Branch Name', 'Contact Person', 
                'Email', 'Phone', 'City', 'Country', 'Status', 'Total Accounts', 'Total Balance'
            ]);

            // CSV Data
            foreach ($banks as $bank) {
                fputcsv($file, [
                    $bank->bank_code,
                    $bank->name,
                    $bank->bank_type,
                    $bank->swift_code,
                    $bank->branch_name,
                    $bank->contact_person,
                    $bank->email,
                    $bank->phone,
                    $bank->city,
                    $bank->country,
                    $bank->status,
                    $bank->total_accounts,
                    $bank->total_balance,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}

