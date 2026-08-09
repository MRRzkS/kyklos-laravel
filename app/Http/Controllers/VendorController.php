<?php

namespace App\Http\Controllers;

use App\Http\Requests\VendorRequest;
use App\Models\Vendor;
use App\Support\RecordStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VendorController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search'));

        $vendors = Vendor::visible()
            ->when($search !== '', fn ($query) => $query->where(
                fn ($match) => $match->where('vendor_name', 'like', "%{$search}%")
                    ->orWhere('contact_person', 'like', "%{$search}%")
            ))
            ->orderBy('vendor_name')
            ->paginate(15)
            ->withQueryString();

        return view('master.vendors.index', compact('vendors', 'search'));
    }

    public function create(): View
    {
        return view('master.vendors.create', [
            'vendor' => new Vendor(['status' => RecordStatus::ACTIVE]),
        ]);
    }

    public function store(VendorRequest $request): RedirectResponse
    {
        Vendor::create($request->validated());

        return redirect()->route('vendors.index')->with('success', 'Vendor baru berhasil disimpan.');
    }

    public function edit(Vendor $vendor): View
    {
        return view('master.vendors.edit', compact('vendor'));
    }

    public function update(VendorRequest $request, Vendor $vendor): RedirectResponse
    {
        $vendor->update($request->validated());

        return redirect()->route('vendors.index')->with('success', 'Data vendor berhasil diperbarui.');
    }

    public function destroy(Vendor $vendor): RedirectResponse
    {
        $vendor->archive();

        return redirect()->route('vendors.index')->with('success', 'Vendor berhasil diarsipkan.');
    }
}
