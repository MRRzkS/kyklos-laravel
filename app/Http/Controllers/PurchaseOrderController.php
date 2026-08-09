<?php

namespace App\Http\Controllers;

use App\Http\Requests\PurchaseOrderRequest;
use App\Models\Item;
use App\Models\PurchaseOrder;
use App\Models\Vendor;
use App\Support\OrderTotals;
use App\Support\RecordStatus;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PurchaseOrderController extends Controller
{
    /** Company default; each order may still override it on the form. */
    private const DEFAULT_VAT_PERCENT = 11;

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search'));

        $purchaseOrders = PurchaseOrder::visible()
            ->with('vendor')
            ->when($search !== '', fn ($query) => $query->where('po_no', 'like', "%{$search}%"))
            ->latest('order_date')
            ->paginate(15)
            ->withQueryString();

        return view('purchasing.orders.index', compact('purchaseOrders', 'search'));
    }

    public function create(): View
    {
        return view('purchasing.orders.create', [
            'purchaseOrder' => new PurchaseOrder([
                'order_date' => now()->toDateString(),
                'vat_percent' => self::DEFAULT_VAT_PERCENT,
                'status' => RecordStatus::ACTIVE,
            ]),
            'vendors' => $this->selectableVendors(),
            'items' => $this->selectableItems(),
        ]);
    }

    public function store(PurchaseOrderRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $totals = OrderTotals::calculate($validated['lines'], (float) $validated['vat_percent']);

        DB::transaction(function () use ($validated, $totals): void {
            $purchaseOrder = PurchaseOrder::create($this->headerAttributes($validated, $totals));
            $purchaseOrder->details()->createMany($totals['lines']);
        });

        return redirect()->route('purchase-orders.index')
            ->with('success', 'Purchase order berhasil dibuat.');
    }

    public function show(PurchaseOrder $purchaseOrder): View
    {
        $purchaseOrder->load('vendor', 'details.item');

        return view('purchasing.orders.show', compact('purchaseOrder'));
    }

    public function edit(PurchaseOrder $purchaseOrder): View
    {
        $purchaseOrder->load('details');

        return view('purchasing.orders.edit', [
            'purchaseOrder' => $purchaseOrder,
            'vendors' => $this->selectableVendors(),
            'items' => $this->selectableItems(),
        ]);
    }

    public function update(PurchaseOrderRequest $request, PurchaseOrder $purchaseOrder): RedirectResponse
    {
        $validated = $request->validated();
        $totals = OrderTotals::calculate($validated['lines'], (float) $validated['vat_percent']);

        DB::transaction(function () use ($purchaseOrder, $validated, $totals): void {
            $purchaseOrder->update($this->headerAttributes($validated, $totals));

            // The form always posts the complete set of lines, so replacing them
            // is both simpler and safer than diffing row by row.
            $purchaseOrder->details()->delete();
            $purchaseOrder->details()->createMany($totals['lines']);
        });

        return redirect()->route('purchase-orders.index')
            ->with('success', 'Purchase order berhasil diperbarui.');
    }

    public function destroy(PurchaseOrder $purchaseOrder): RedirectResponse
    {
        $purchaseOrder->archive();

        return redirect()->route('purchase-orders.index')
            ->with('success', 'Purchase order berhasil diarsipkan.');
    }

    private function headerAttributes(array $validated, array $totals): array
    {
        return [
            'po_no' => $validated['po_no'],
            'id_vendor' => $validated['id_vendor'],
            'order_date' => $validated['order_date'],
            'expected_date' => $validated['expected_date'] ?? null,
            'vat_percent' => $validated['vat_percent'],
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'],
            'subtotal' => $totals['subtotal'],
            'vat_amount' => $totals['vat_amount'],
            'grand_total' => $totals['grand_total'],
        ];
    }

    private function selectableVendors(): Collection
    {
        return Vendor::visible()->orderBy('vendor_name')->get();
    }

    private function selectableItems(): Collection
    {
        return Item::visible()->orderBy('item_name')->get();
    }
}
