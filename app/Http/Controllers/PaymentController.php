<?php

namespace App\Http\Controllers;

use App\Exceptions\XenditRequestException;
use App\Http\Requests\PaymentRequest;
use App\Models\Payment;
use App\Models\SalesOrder;
use App\Services\XenditPaymentGateway;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(private readonly XenditPaymentGateway $gateway)
    {
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search'));

        $payments = Payment::visible()
            ->with('salesOrder')
            ->when($search !== '', fn ($query) => $query->where(
                fn ($match) => $match->where('external_id', 'like', "%{$search}%")
                    ->orWhere('xendit_reference', 'like', "%{$search}%")
            ))
            ->latest('id_payment')
            ->paginate(15)
            ->withQueryString();

        return view('sales.payments.index', compact('payments', 'search'));
    }

    public function create(): View
    {
        return view('sales.payments.create', [
            'salesOrders' => SalesOrder::visible()
                ->with('customer')
                ->orderByDesc('order_date')
                ->get(),
        ]);
    }

    public function store(PaymentRequest $request): RedirectResponse
    {
        $input = $request->validated();
        $salesOrder = SalesOrder::findOrFail($input['id_sales_order']);

        try {
            $payment = $this->gateway->charge($salesOrder, $input);
        } catch (XenditRequestException $exception) {
            return back()->withInput()->with('error', $this->describe($exception));
        }

        return redirect()->route('payments.show', $payment)
            ->with('success', 'Permintaan pembayaran berhasil dibuat di Xendit.');
    }

    public function show(Payment $payment): View
    {
        $payment->load('salesOrder.customer');

        return view('sales.payments.show', compact('payment'));
    }

    public function refresh(Payment $payment): RedirectResponse
    {
        try {
            $this->gateway->refresh($payment);
        } catch (XenditRequestException $exception) {
            return back()->with('error', $this->describe($exception));
        }

        return back()->with('success', 'Status pembayaran diperbarui dari Xendit.');
    }

    /** Xendit names the cause in an error code; showing it saves a trip to the logs. */
    private function describe(XenditRequestException $exception): string
    {
        return "Xendit menolak permintaan [{$exception->errorCode}]: {$exception->getMessage()}";
    }
}
