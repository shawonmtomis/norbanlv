<?php

namespace App\Http\Controllers\StylingDetails;

use App\Http\Controllers\Controller;
use App\Models\StylingDetails\ImportItem;
use App\Http\Requests\StylingDetails\StoreImportItemRequest;
use App\Http\Requests\StylingDetails\UpdateImportItemRequest;

class ImportItemController extends Controller
{
    public function index()
    {
        $importItems = ImportItem::orderBy('name')->get();
        return view('apps.styling-details.import-items.index', compact('importItems'));
    }

    public function create()
    {
        return view('apps.styling-details.import-items.create');
    }

    public function store(StoreImportItemRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        ImportItem::create($data);
        return redirect()->route('stylingdetails.import-items.index')->with('success', 'Import Item created successfully.');
    }

    public function show(ImportItem $importItem)
    {
        return view('apps.styling-details.import-items.show', compact('importItem'));
    }

    public function edit(ImportItem $importItem)
    {
        return view('apps.styling-details.import-items.edit', compact('importItem'));
    }

    public function update(UpdateImportItemRequest $request, ImportItem $importItem)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $importItem->update($data);
        return redirect()->route('stylingdetails.import-items.index')->with('success', 'Import Item updated successfully.');
    }

    public function destroy(ImportItem $importItem)
    {
        $importItem->delete();
        return redirect()->route('stylingdetails.import-items.index')->with('success', 'Import Item deleted successfully.');
    }
}
