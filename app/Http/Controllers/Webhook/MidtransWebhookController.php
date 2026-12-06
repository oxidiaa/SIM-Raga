<?php

namespace App\Http\Controllers\Webhook;

use App\Http\Controllers\Controller;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MidtransWebhookController extends Controller
{
    public function __construct(
        protected PaymentService $paymentService
    ) {}

    public function handle(Request $request): JsonResponse
    {
        $handled = $this->paymentService->handleMidtransWebhook($request->all());

        if (! $handled) {
            return response()->json(['message' => 'Invalid signature or order'], 403);
        }

        return response()->json(['message' => 'OK']);
    }
}
