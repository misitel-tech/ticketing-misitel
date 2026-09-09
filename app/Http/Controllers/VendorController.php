<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VendorController extends Controller
{
    public function index(Request $request)
    {
        $vendors = Vendor::when($request->query('search'), fn ($q, $search) => 
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('contact_person', 'like', "%{$search}%")
        )
        ->when($request->query('type'), fn ($q, $type) => $q->where('vendor_type', $type))
        ->when($request->has('active'), fn ($q) => $q->where('is_active', true))
        ->latest()
        ->paginate(20)
        ->withQueryString();

        return view('vendors.index', compact('vendors'));
    }

    public function create()
    {
        return view('vendors.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:vendors'],
            'address' => ['required', 'string', 'max:1000'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'vendor_type' => ['required', 'in:general,repair,procurement'],
            'is_active' => ['boolean'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        Vendor::create($validated);

        return redirect()->route('vendors.index')
            ->with('success', 'Vendor created successfully.');
    }

    public function show(Vendor $vendor)
    {
        $vendor->load('vendorProcesses.ticket');
        return view('vendors.show', compact('vendor'));
    }

    public function edit(Vendor $vendor)
    {
        return view('vendors.edit', compact('vendor'));
    }

    public function update(Request $request, Vendor $vendor)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:vendors,name,' . $vendor->id],
            'address' => ['required', 'string', 'max:1000'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'vendor_type' => ['required', 'in:general,repair,procurement'],
            'is_active' => ['boolean'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $vendor->update($validated);

        return redirect()->route('vendors.show', $vendor)
            ->with('success', 'Vendor updated successfully.');
    }

    public function destroy(Vendor $vendor)
    {
        DB::transaction(function () use ($vendor) {
            // Update vendor processes to keep vendor_name and vendor_address
            $vendor->vendorProcesses()->update([
                'vendor_name' => $vendor->name,
                'vendor_address' => $vendor->address,
            ]);

            $vendor->delete();
        });

        return redirect()->route('vendors.index')
            ->with('success', 'Vendor deleted successfully.');
    }

    public function search(Request $request)
    {
        $query = $request->input('q');
        
        $vendors = Vendor::where('is_active', true)
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('contact_person', 'like', "%{$query}%");
            })
            ->limit(10)
            ->get(['id', 'name', 'address', 'contact_person', 'phone']);

        return response()->json($vendors);
    }
}