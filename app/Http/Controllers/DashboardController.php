<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Item;
use App\Models\PurchaseOrder;
use App\Models\SalesOrder;
use App\Models\Vendor;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $monthStart = Carbon::now()->startOfMonth();
        $monthEnd = Carbon::now()->endOfMonth();

        return view('dashboard.index', [
            'itemCount' => Item::visible()->count(),
            'vendorCount' => Vendor::visible()->count(),
            'customerCount' => Customer::visible()->count(),
            'purchaseTotalThisMonth' => PurchaseOrder::visible()
                ->whereBetween('order_date', [$monthStart, $monthEnd])
                ->sum('grand_total'),
            'salesTotalThisMonth' => SalesOrder::visible()
                ->whereBetween('order_date', [$monthStart, $monthEnd])
                ->sum('grand_total'),
            'latestPurchaseOrders' => PurchaseOrder::visible()
                ->with('vendor')
                ->latest('order_date')
                ->take(5)
                ->get(),
            'latestSalesOrders' => SalesOrder::visible()
                ->with('customer')
                ->latest('order_date')
                ->take(5)
                ->get(),
        ]);
    }
}
