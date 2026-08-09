<?php

namespace App\Http\Controllers;

use App\Http\Requests\CustomerRequest;
use App\Models\Customer;
use App\Support\RecordStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search'));

        $customers = Customer::visible()
            ->when($search !== '', fn ($query) => $query->where(
                fn ($match) => $match->where('customer_name', 'like', "%{$search}%")
                    ->orWhere('contact_person', 'like', "%{$search}%")
            ))
            ->orderBy('customer_name')
            ->paginate(15)
            ->withQueryString();

        return view('master.customers.index', compact('customers', 'search'));
    }

    public function create(): View
    {
        return view('master.customers.create', [
            'customer' => new Customer(['status' => RecordStatus::ACTIVE]),
        ]);
    }

    public function store(CustomerRequest $request): RedirectResponse
    {
        Customer::create($request->validated());

        return redirect()->route('customers.index')->with('success', 'Pelanggan baru berhasil disimpan.');
    }

    public function edit(Customer $customer): View
    {
        return view('master.customers.edit', compact('customer'));
    }

    public function update(CustomerRequest $request, Customer $customer): RedirectResponse
    {
        $customer->update($request->validated());

        return redirect()->route('customers.index')->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        $customer->archive();

        return redirect()->route('customers.index')->with('success', 'Pelanggan berhasil diarsipkan.');
    }
}
