<?php

namespace App\Services;

use App\Models\ApiIntegration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class ShiprocketService
{
    protected array $config;

    protected ?int $clientId;

    public function __construct(?int $clientId = null)
    {
        $this->clientId = $clientId ?? TenantContext::clientId();
        $this->config = ApiIntegrationService::shiprocketSettings($this->clientId);
    }

    protected function authenticate()
    {
        $cacheKey = 'shiprocket_token_'.($this->clientId ?? 'global');

        return Cache::remember($cacheKey, 3000, function () {
            try {
                $response = Http::post($this->config['login_url'], [
                    'email' => $this->config['email'],
                    'password' => $this->config['password'],
                ]);

                if ($response->successful() && isset($response['token'])) {
                    return $response['token'];
                }

                \Log::error('Shiprocket authentication failed', [
                    'response' => $response->json(),
                    'status' => $response->status(),
                ]);

                return null;
            } catch (\Exception $e) {
                \Log::error('Shiprocket authentication error', ['error' => $e->getMessage()]);

                return null;
            }
        });
    }

    public function getTrackingStatus($awb)
    {
        if (!$this->config['email'] || !$this->config['password']) {
            return null;
        }

        $token = $this->authenticate();
        if (!$token) {
            return null;
        }

        try {
            $trackingUrl = str_replace('{awb}', $awb, $this->config['tracking_url']);
            $response = Http::withToken($token)->get($trackingUrl);

            if ($response->successful()) {
                $data = $response->json();
                if (isset($data['tracking_data']['shipment_track'][0]['current_status'])) {
                    return $data['tracking_data']['shipment_track'][0]['current_status'];
                }
            }

            return null;
        } catch (\Exception $e) {
            \Log::error('Shiprocket tracking error', ['awb' => $awb, 'error' => $e->getMessage()]);

            return null;
        }
    }

    public function createOrder($order)
    {
        $token = $this->authenticate();
        if (!$token) {
            return null;
        }

        $addressData = $this->extractAddressFromOrder($order);

        $orderData = [
            'order_id' => $order->id,
            'order_date' => $order->created_at->format('Y-m-d H:i'),
            'pickup_location' => $this->config['pickup_location'],
            'billing_customer_name' => $addressData['name'],
            'billing_last_name' => $addressData['last_name'] ?? '',
            'billing_address' => $addressData['address'],
            'billing_city' => $addressData['city'],
            'billing_pincode' => $addressData['pincode'],
            'billing_state' => $addressData['state'],
            'billing_country' => $addressData['country'] ?? 'India',
            'billing_email' => $order->user->email ?? '',
            'billing_phone' => $addressData['phone'],
            'shipping_is_billing' => true,
            'order_items' => $order->items->map(function ($item) {
                return [
                    'name' => $item->product->name,
                    'sku' => $item->product->sku ?? $item->product_id,
                    'units' => $item->quantity,
                    'selling_price' => $item->price,
                ];
            })->toArray(),
            'payment_method' => optional($order->payment)->payment_method === 'cod' ? 'COD' : 'Prepaid',
            'sub_total' => $order->total_amount,
            'length' => $this->config['length'],
            'breadth' => $this->config['breadth'],
            'height' => $this->config['height'],
            'weight' => $this->config['weight'],
        ];

        try {
            $response = Http::withToken($token)
                ->post('https://apiv2.shiprocket.in/v1/external/orders/create/adhoc', $orderData);

            if ($response->successful()) {
                return $response->json();
            }

            \Log::error('Shiprocket order creation failed', ['response' => $response->json()]);

            return null;
        } catch (\Exception $e) {
            \Log::error('Shiprocket order creation error', ['error' => $e->getMessage()]);

            return null;
        }
    }

    public function getAvailableCouriers($order)
    {
        $token = $this->authenticate();
        if (!$token) {
            return null;
        }

        $addressData = $this->extractAddressFromOrder($order);
        $payload = [
            'pickup_postcode' => $this->config['pickup_pincode'],
            'delivery_postcode' => $addressData['pincode'] ?? '',
            'cod' => optional($order->payment)->payment_method === 'cod' ? 1 : 0,
            'weight' => $this->config['weight'],
        ];

        try {
            $response = Http::withToken($token)
                ->get('https://apiv2.shiprocket.in/v1/external/courier/serviceability/', $payload);

            return $response->successful() ? $response->json() : null;
        } catch (\Exception $e) {
            \Log::error('Shiprocket courier check error', ['error' => $e->getMessage()]);

            return null;
        }
    }

    protected function extractAddressFromOrder($order): array
    {
        if ($record = $order->shippingAddressRecord()) {
            return [
                'name' => $record->name ?? $order->user->name ?? 'Customer',
                'last_name' => $record->last_name ?? '',
                'address' => trim(($record->address_line_1 ?? '').' '.($record->address_line_2 ?? '')),
                'city' => $record->city ?? '',
                'pincode' => $record->postal_code ?? '',
                'state' => $record->state ?? '',
                'country' => $record->country ?? 'India',
                'phone' => $record->phone ?? '',
            ];
        }

        if ($order->relationLoaded('shippingAddress') && $order->shippingAddress) {
            $record = $order->shippingAddress;

            return [
                'name' => $record->name ?? $order->user->name ?? 'Customer',
                'last_name' => $record->last_name ?? '',
                'address' => trim(($record->address_line_1 ?? '').' '.($record->address_line_2 ?? '')),
                'city' => $record->city ?? '',
                'pincode' => $record->postal_code ?? '',
                'state' => $record->state ?? '',
                'country' => $record->country ?? 'India',
                'phone' => $record->phone ?? '',
            ];
        }

        if ($order->shipping_address) {
            $pincode = '';
            if (preg_match('/-?\s*(\d{6})/', $order->shipping_address, $matches)) {
                $pincode = $matches[1];
            }

            $phone = '';
            if (preg_match('/Phone:\s*([\d\s\+\-]+)/i', $order->shipping_address, $matches)) {
                $phone = trim($matches[1]);
            }

            return [
                'name' => $order->user->name ?? 'Customer',
                'last_name' => '',
                'address' => $order->shipping_address,
                'city' => '',
                'pincode' => $pincode,
                'state' => '',
                'country' => 'India',
                'phone' => $phone,
            ];
        }

        return [
            'name' => $order->user->name ?? 'Customer',
            'last_name' => '',
            'address' => '',
            'city' => '',
            'pincode' => '',
            'state' => '',
            'country' => 'India',
            'phone' => $order->user->phone ?? '',
        ];
    }
}
