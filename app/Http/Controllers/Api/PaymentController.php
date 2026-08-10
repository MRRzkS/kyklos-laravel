<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\XenditRequestException;
use App\Http\Controllers\Controller;
use App\Http\Requests\PaymentRequest;
use App\Http\Resources\PaymentResource;
use App\Models\Payment;
use App\Models\SalesOrder;
use App\Services\XenditPaymentGateway;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PaymentController extends Controller
{
    public function __construct(private readonly XenditPaymentGateway $gateway)
    {
    }

    public function index(): AnonymousResourceCollection
    {
        return PaymentResource::collection(
            Payment::visible()->with('salesOrder')->latest('id_payment')->paginate(15)
        );
    }

    public function store(PaymentRequest $request): JsonResponse
    {
        $input = $request->validated();
        $salesOrder = SalesOrder::findOrFail($input['id_sales_order']);

        try {
            $payment = $this->gateway->charge($salesOrder, $input);
        } catch (XenditRequestException $exception) {
            return $this->gatewayFailed($exception);
        }

        return PaymentResource::make($payment)->response()->setStatusCode(201);
    }

    public function show(Payment $payment): PaymentResource
    {
        return PaymentResource::make($payment->load('salesOrder'));
    }

    public function refresh(Payment $payment): PaymentResource|JsonResponse
    {
        try {
            $this->gateway->refresh($payment);
        } catch (XenditRequestException $exception) {
            return $this->gatewayFailed($exception);
        }

        return PaymentResource::make($payment->load('salesOrder'));
    }

    /** 502: the request was well formed, the failure came from upstream. */
    private function gatewayFailed(XenditRequestException $exception): JsonResponse
    {
        return response()->json([
            'message' => $exception->getMessage(),
            'error_code' => $exception->errorCode,
        ], 502);
    }
}
