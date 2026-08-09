<?php

namespace App\Http\Controllers;

use App\Http\Requests\SalesOrderRequest;
use App\Models\Customer;
use App\Models\Item;
use App\Models\SalesOrder;
use App\Support\OrderTotals;
use App\Support\RecordStatus;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SalesOrderController extends Controller
{
    /** Company default; each order may still override it on the form. */
    private const DEFAULT_VAT_PERCENT = 11;

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search'));

        $salesOrders = SalesOrder::visible()
            ->with('customer')
            ->when($search !== '', fn ($query) => $query->where('so_no', 'like', "%{$search}%"))
            ->latest('order_date')
            ->paginate(15)
            ->withQueryString();

        return view('sales.orders.index', compact('salesOrders', 'search'));
    }

    public function create(): View
    {
        return view('sales.orders.create', [
            'salesOrder' => new SalesOrder([
                'order_date' => now()->toDateString(),
                'vat_percent' => self::DEFAULT_VAT_PERCENT,
                'status' => RecordStatus::ACTIVE,
            ]),
            'customers' => $this->selectableCustomers(),
            'items' => $this->selectableItems(),
        ]);
    }

    public function store(SalesOrderRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $totals = OrderTotals::calculate($validated['lines'], (float) $validated['vat_percent']);

        DB::transaction(function () use ($validated, $totals): void {
            $salesOrder = SalesOrder::create($this->headerAttributes($validated, $totals));
            $salesOrder->details()->createMany($totals['lines']);
        });

        return redirect()->route('sales-orders.index')
            ->with('success', 'Sales order berhasil dibuat.');
    }

    public function show(SalesOrder $salesOrder): View
    {
        $salesOrder->load('customer', 'details.item');

        return view('sales.orders.show', compact('salesOrder'));
    }

    public function edit(SalesOrder $salesOrder): View
    {
        $salesOrder->load('details');

        return view('sales.orders.edit', [
            'salesOrder' => $salesOrder,
            'customers' => $this->selectableCustomers(),
            'items' => $this->selectableItems(),
        ]);
    }

    public function update(SalesOrderRequest $request, SalesOrder $salesOrder): RedirectResponse
    {
        $validated = $request->validated();
        $totals = OrderTotals::calculate($validated['lines'], (float) $validated['vat_percent']);

        DB::transaction(function () use ($salesOrder, $validated, $totals): void {
            $salesOrder->update($this->headerAttributes($validated, $totals));

            // The form always posts the complete set of lines, so replacing them
            // is both simpler and safer than diffing row by row.
            $salesOrder->details()->delete();
            $salesOrder->details()->createMany($totals['lines']);
        });

        return redirect()->route('sales-orders.index')
            ->with('success', 'Sales order berhasil diperbarui.');
    }

    public function destroy(SalesOrder $salesOrder): RedirectResponse
    {
        $salesOrder->archive();

        return redirect()->route('sales-orders.index')
            ->with('success', 'Sales order berhasil diarsipkan.');
    }

    private function headerAttributes(array $validated, array $totals): array
    {
        return [
            'so_no' => $validated['so_no'],
            'id_customer' => $validated['id_customer'],
            'order_date' => $validated['order_date'],
            'due_date' => $validated['due_date'] ?? null,
            'vat_percent' => $validated['vat_percent'],
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'],
            'subtotal' => $totals['subtotal'],
            'vat_amount' => $totals['vat_amount'],
            'grand_total' => $totals['grand_total'],
        ];
    }

    private function selectableCustomers(): Collection
    {
        return Customer::visible()->orderBy('customer_name')->get();
    }

    private function selectableItems(): Collection
    {
        return Item::visible()->orderBy('item_name')->get();
    }
}
