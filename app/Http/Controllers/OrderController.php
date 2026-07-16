<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function create($packageId): View
    {
        $package = Package::findOrFail($packageId);
        return view('orders.create', compact('package'));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'package_id' => 'required|exists:packages,id',
            'payment_method' => 'required|in:tripay',
        ]);

        $package = Package::findOrFail($validated['package_id']);
        $orderNumber = 'ORD-' . date('YmdHis') . '-' . auth()->id();

        $order = Order::create([
            'user_id' => auth()->id(),
            'package_id' => $validated['package_id'],
            'order_number' => $orderNumber,
            'total_price' => $package->selling_price,
            'payment_method' => $validated['payment_method'],
        ]);

        // Initialize Tripay payment
        $tripayResponse = $this->initiateTripayPayment($order, $package);

        if ($tripayResponse['success']) {
            $order->update([
                'tripay_reference' => $tripayResponse['reference'],
                'tripay_payment_url' => $tripayResponse['payment_url'],
            ]);

            return response()->json([
                'success' => true,
                'payment_url' => $tripayResponse['payment_url'],
            ]);
        }

        $order->delete();
        return response()->json([
            'success' => false,
            'message' => 'Gagal membuat pembayaran',
        ], 400);
    }

    public function myOrders(): View
    {
        $orders = auth()->user()->orders()->orderBy('created_at', 'desc')->paginate(10);
        return view('orders.my-orders', compact('orders'));
    }

    public function adminOrders(): View
    {
        $this->authorize('isAdmin');
        $orders = Order::with('user', 'package')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        return view('orders.admin-orders', compact('orders'));
    }

    private function initiateTripayPayment($order, $package)
    {
        try {
            $client = new \GuzzleHttp\Client();
            
            $payload = [
                'method' => 'TRIPAY',
                'merchant_ref' => $order->order_number,
                'amount' => (int)$order->total_price * 100,
                'customer_name' => auth()->user()->name,
                'customer_email' => auth()->user()->email,
                'customer_phone' => auth()->user()->phone,
                'order_items' => [
                    [
                        'sku' => $package->id,
                        'name' => $package->name,
                        'price' => (int)$package->selling_price * 100,
                        'quantity' => 1,
                    ]
                ],
                'return_url' => route('payment.callback'),
                'expired_time' => now()->addHours(24)->timestamp,
                'signature' => hash('sha256', config('services.tripay.merchant_code') . $order->order_number . (int)$order->total_price * 100 . config('services.tripay.api_key')),
            ];

            $response = $client->post(config('services.tripay.api_url') . '/transaction/create', [
                'headers' => [
                    'Authorization' => 'Bearer ' . config('services.tripay.api_key'),
                    'Content-Type' => 'application/json',
                ],
                'json' => $payload,
            ]);

            $result = json_decode($response->getBody(), true);

            if ($result['success']) {
                return [
                    'success' => true,
                    'reference' => $result['data']['reference'],
                    'payment_url' => $result['data']['payment_url'],
                ];
            }

            return ['success' => false];
        } catch (\Exception $e) {
            \Log::error('Tripay Error: ' . $e->getMessage());
            return ['success' => false];
        }
    }
}
