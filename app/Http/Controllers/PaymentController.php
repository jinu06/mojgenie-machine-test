<?php

namespace App\Http\Controllers;

use App\Http\Requests\DepositRequest;
use App\Http\Requests\TransferRequest;
use App\Http\Requests\WithdrawRequest;
use App\JsonResponse;
use App\Services\PaymentService;
use Illuminate\Support\Facades\Log;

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
        try {
            $validated = $request->validated();

            $amount = $validated['amount'];
            $balance = $this->paymentService->makeDeposit($amount);

            return $this->successResponse(compact('balance'), 'deposit completed');
        } catch (\Throwable $th) {
            Log::error("deposit failed", [
                'error' => $th->getMessage()
            ]);

            return $this->errorResponse("server error", 500, ['error' => $th->getMessage()]);
        }
    }

    public function withdraw(WithdrawRequest $request)
    {
        try {
            $validated = $request->validated();

            $amount = $validated['amount'];
            $balance = $this->paymentService->makeWithdrawel($amount);

            return $this->successResponse(compact('balance'), 'withdraw completed');
        } catch (\Throwable $th) {
            Log::error("withdraw failed", [
                'error' => $th->getMessage()
            ]);

            return $this->errorResponse("server error", 500, ['error' => $th->getMessage()]);
        }
    }

    public function transfer(TransferRequest $request)
    {
        try {
            $validated = $request->validated();

            $amount = $validated['amount'];
            $email = $validated['email'];

            $balance = $this->paymentService->transfer($amount, $email);

            return $this->successResponse(compact('balance'), 'transfer completed');
        } catch (\Throwable $th) {
            Log::error("transfer failed", [
                'error' => $th->getMessage()
            ]);

            return $this->errorResponse("server error", 500, ['error' => $th->getMessage()]);
        }
    }
}
