<?php

namespace App\Http\Controllers;

use App\Http\Requests\DepositRequest;
use App\Http\Requests\WithdrawRequest;
use App\JsonResponse;
use App\Services\PaymentService;

class PaymentController extends Controller
{
    use JsonResponse;
    private $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }
    public function deposit(DepositRequest $request)
    {
        $validated = $request->validated();

        $amount = $validated['amount'];
        $balance = $this->paymentService->makeDeposit($amount);

        return $this->successResponse(compact('balance'), 'deposit completed');
    }

    public function withdraw(WithdrawRequest $request)
    {
        $validated = $request->validated();

        $amount = $validated['amount'];
        $balance = $this->paymentService->makeWithdrawel($amount);

        return $this->successResponse(compact('balance'), 'deposit completed');
    }
}
