<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Notifications\OrderStatusChanged;
use App\Services\TenantContext;
use App\Services\ShiprocketService;

class OrderController extends Controller
{
    protected function tenantConnection(): string
    {
        return TenantContext::connectionName();
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $connection = $this->tenantConnection();
        
        try {
            $orders = Order::on($connection)->with(['user', 'items.product', 'payment'])
                ->orderBy('created_at', 'desc')
                ->paginate(15);
        } catch (\Exception $e) {
            \Log::error('Admin Orders index error: ' . $e->getMessage());
            // Create empty paginated collection
            $orders = new \Illuminate\Pagination\LengthAwarePaginator(
                collect(), 0, 15, 1, ['path' => request()->url()]
            );
        }
            
        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Orders are typically created through the checkout process
        return redirect()->route('admin.orders.index')
            ->with('info', 'Orders are created through the checkout process.');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Orders are typically created through the checkout process
        return redirect()->route('admin.orders.index')
            ->with('info', 'Orders are created through the checkout process.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $connection = $this->tenantConnection();
        
        try {
            $order = Order::on($connection)->with([
                'user', 
                'items.product', 
                'payment', 
                'statusHistory.user',
                'shippingAddress',
                'billingAddress'
            ])->findOrFail($id);
        } catch (\Exception $e) {
            \Log::error('Admin Orders show error: ' . $e->getMessage());
            return redirect()->route('admin.orders.index')
                ->with('error', 'Order not found.');
        }
        
        return view('admin.orders.show', compact('order'));
    }
    
    /**
     * Display invoice for the specified order
     */
    public function invoice($id)
    {
        $connection = $this->tenantConnection();
        
        try {
            $order = Order::on($connection)->with([
                'user', 'items.product', 'payment'
            ])->findOrFail($id);
        } catch (\Exception $e) {
            \Log::error('Admin Orders invoice error: ' . $e->getMessage());
            return redirect()->route('admin.orders.index')
                ->with('error', 'Order not found.');
        }
        
        return view('admin.orders.invoice', compact('order'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $connection = $this->tenantConnection();
        
        try {
            $order = Order::on($connection)->with([
                'user', 
                'items.product', 
                'payment',
                'statusHistory' => function($query) {
                    $query->orderBy('created_at', 'desc');
                }
            ])->findOrFail($id);
        } catch (\Exception $e) {
            \Log::error('Admin Orders edit error: ' . $e->getMessage());
            return redirect()->route('admin.orders.index')
                ->with('error', 'Order not found.');
        }

        return view('admin.orders.edit', compact('order'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled,refunded',
            'tracking_number' => 'nullable|string|max:255',
            'tracking_url' => 'nullable|url',
            'notes' => 'nullable|string',
            'shipping_cost' => 'nullable|numeric|min:0',
            'tax_amount' => 'nullable|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
        ]);

        $connection = $this->tenantConnection();
        
        try {
            $order = Order::on($connection)->findOrFail($id);
        } catch (\Exception $e) {
            \Log::error('Admin Orders update error: ' . $e->getMessage());
            return redirect()->route('admin.orders.index')
                ->with('error', 'Order not found.');
        }
        
        $oldStatus = $order->status;
        $data = $request->all();

        DB::transaction(function () use ($order, $data, $oldStatus, $request) {
            $order->update($data);

            // Create status history entry
            if ($oldStatus !== $data['status']) {
                OrderStatusHistory::create([
                    'order_id' => $order->id,
                    'status' => $data['status'],
                    'notes' => $request->notes,
                    'user_id' => auth()->id(),
                ]);
                // Send notification to user
                $order->user->notify(new OrderStatusChanged($order, $oldStatus, $data['status']));
            }
        });

        return redirect()->route('admin.orders.show', $order->id)
            ->with('success', 'Order updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        // Check if order has payments
        if ($order->payment()->exists()) {
            return redirect()->route('admin.orders.index')
                ->with('error', 'Cannot delete order with associated payments.');
        }

        // Delete related records
        $order->items()->delete();
        $order->statusHistory()->delete();
        $order->delete();

        return redirect()->route('admin.orders.index')
            ->with('success', 'Order deleted successfully.');
    }



    /**
     * Cancel order
     */
    public function cancel($id)
    {
        $connection = $this->tenantConnection();
        
        try {
            $order = Order::on($connection)->findOrFail($id);
        } catch (\Exception $e) {
            \Log::error('Admin Orders cancel error: ' . $e->getMessage());
            return redirect()->route('admin.orders.index')
                ->with('error', 'Order not found.');
        }
        
        if (!in_array($order->status, ['pending', 'processing'])) {
            return redirect()->route('admin.orders.show', $order->id)
                ->with('error', 'Order cannot be cancelled in its current status.');
        }

        DB::transaction(function () use ($order) {
            $oldStatus = $order->status;
            $order->update(['status' => 'cancelled']);

            // Restore stock quantities
            foreach ($order->items as $item) {
                $item->product->increment('stock_quantity', $item->quantity);
            }

            // Create status history entry
            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => 'cancelled',
                'notes' => 'Order cancelled by admin',
                'user_id' => auth()->id(),
            ]);
            // Send notification to user
            $order->user->notify(new OrderStatusChanged($order, $oldStatus, 'cancelled'));
        });

        return redirect()->route('admin.orders.show', $order->id)
            ->with('success', 'Order cancelled successfully.');
    }

    /**
     * Refund order
     */
    public function refund(Request $request, $id)
    {
        $connection = $this->tenantConnection();
        
        try {
            $order = Order::on($connection)->findOrFail($id);
        } catch (\Exception $e) {
            \Log::error('Admin Orders refund error: ' . $e->getMessage());
            return redirect()->route('admin.orders.index')
                ->with('error', 'Order not found.');
        }
        
        $request->validate([
            'refund_amount' => 'required|numeric|min:0|max:' . $order->total_amount,
            'refund_reason' => 'required|string',
        ]);

        if ($order->status !== 'delivered') {
            return redirect()->route('admin.orders.show', $order->id)
                ->with('error', 'Only delivered orders can be refunded.');
        }

        if ($order->payment_method === 'stripe' && $order->payment && $order->payment->transaction_id) {
            $secret = ApiIntegrationService::stripeSecret(TenantContext::clientId());
            if ($secret) {
                try {
                    \Stripe\Stripe::setApiKey($secret);
                    \Stripe\Refund::create([
                        'payment_intent' => $order->payment->transaction_id,
                        'amount' => (int) round($request->refund_amount * 100),
                    ]);
                } catch (\Throwable $e) {
                    \Log::error('Stripe refund failed: '.$e->getMessage());

                    return redirect()->route('admin.orders.show', $order->id)
                        ->with('error', 'Stripe refund failed: '.$e->getMessage());
                }
            }
        }

        DB::transaction(function () use ($order, $request) {
            $oldStatus = $order->status;
            $order->update([
                'status' => 'refunded',
                'refund_amount' => $request->refund_amount,
                'refund_reason' => $request->refund_reason,
            ]);

            // Create status history entry
            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => 'refunded',
                'notes' => 'Refund: ' . $request->refund_reason,
                'user_id' => auth()->id(),
            ]);
            // Send notification to user
            $order->user->notify(new OrderStatusChanged($order, $oldStatus, 'refunded'));
        });

        return redirect()->route('admin.orders.show', $order->id)
            ->with('success', 'Order refunded successfully.');
    }

    /**
     * Update order status
     */
    public function updateStatus(Request $request, $id)
    {
        $connection = $this->tenantConnection();
        
        try {
            $order = Order::on($connection)->findOrFail($id);
        } catch (\Exception $e) {
            \Log::error('Admin Orders updateStatus error: ' . $e->getMessage());
            return redirect()->route('admin.orders.index')
                ->with('error', 'Order not found.');
        }
        
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled,refunded',
            'tracking_number' => 'nullable|string|max:255',
            'tracking_url' => 'nullable|url',
            'notes' => 'nullable|string',
        ]);

        $oldStatus = $order->status;
        $order->update($request->only(['status', 'tracking_number', 'tracking_url']));

        // Create status history entry
        if ($oldStatus !== $request->status) {
            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => $request->status,
                'notes' => $request->notes,
                'user_id' => auth()->id(),
            ]);
        }

        return redirect()->route('admin.orders.show', $order->id)
            ->with('success', 'Order status updated successfully.');
    }

    /**
     * Place order on Shiprocket
     */
    public function placeShiprocketOrder($id)
    {
        $connection = $this->tenantConnection();
        
        try {
            $order = Order::on($connection)->with(['user', 'items.product'])->findOrFail($id);
        } catch (\Exception $e) {
            \Log::error('Admin Orders placeShiprocketOrder error: ' . $e->getMessage());
            return redirect()->route('admin.orders.index')
                ->with('error', 'Order not found.');
        }

        // Shiprocket integration delegates to placeOnShiprocket().
        return $this->placeOnShiprocket($id);
    }

    /**
     * Get available couriers from Shiprocket
     */
    public function getShiprocketCouriers($id)
    {
        $connection = $this->tenantConnection();
        
        try {
            $order = Order::on($connection)->findOrFail($id);
        } catch (\Exception $e) {
            \Log::error('Admin Orders getShiprocketCouriers error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Order not found.']);
        }

        return $this->checkShiprocketCouriers($id);
    }

    /**
     * Export orders
     */
    public function export(Request $request)
    {
        $request->validate([
            'format' => 'required|in:csv,xlsx',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
            'status' => 'nullable|in:pending,processing,shipped,delivered,cancelled,refunded',
        ]);

        $query = Order::with(['user', 'items.product']);

        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $orders = $query->orderBy('created_at', 'desc')->get();

        $filename = 'orders_export_'.now()->format('Y_m_d_H_i_s').'.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ];

        $callback = function () use ($orders) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Order ID', 'Order Number', 'Customer', 'Status', 'Payment', 'Total', 'Created At']);
            foreach ($orders as $order) {
                fputcsv($file, [
                    $order->id,
                    $order->order_number ?? $order->id,
                    $order->user->name ?? '',
                    $order->status,
                    $order->payment_status ?? optional($order->payment)->status,
                    $order->total_amount,
                    $order->created_at?->format('Y-m-d H:i:s'),
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Place order on Shiprocket
     */
    public function placeOnShiprocket($id)
    {
        $order = \App\Models\Order::with(['user', 'items.product', 'payment', 'shippingAddress'])->findOrFail($id);
        $shiprocket = new \App\Services\ShiprocketService();
        if (!config('services.shiprocket.email') && !\App\Models\ApiIntegration::where('type', 'shiprocket')->exists()) {
            return redirect()->route('admin.orders.show', $order)->with('error', 'Shiprocket credentials are not configured.');
        }
        $result = $shiprocket->createOrder($order);
        if ($result && isset($result['awb_code'])) {
            $order->tracking_number = $result['awb_code'];
            $order->save();
            return redirect()->route('admin.orders.show', $order)->with('success', 'Order placed on Shiprocket. AWB: ' . $result['awb_code']);
        } elseif ($result && isset($result['message'])) {
            return redirect()->route('admin.orders.show', $order)->with('error', 'Shiprocket: ' . $result['message']);
        } else {
            return redirect()->route('admin.orders.show', $order)->with('error', 'Failed to place order on Shiprocket.');
        }
    }

    /**
     * Check available Shiprocket couriers for an order (AJAX)
     */
    public function checkShiprocketCouriers($id)
    {
        $order = \App\Models\Order::with(['user', 'items.product', 'payment', 'shippingAddress'])->findOrFail($id);
        $shiprocket = new \App\Services\ShiprocketService();
        $result = $shiprocket->getAvailableCouriers($order);
        if ($result && isset($result['data']['available_courier_companies'])) {
            return response()->json([
                'success' => true,
                'couriers' => $result['data']['available_courier_companies'],
            ]);
        } elseif ($result && isset($result['message'])) {
            return response()->json([
                'success' => false,
                'message' => $result['message'],
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch courier companies from Shiprocket.'
            ]);
        }
    }

    /**
     * Download invoice as PDF
     */
    public function downloadInvoicePdf($id)
    {
        $order = \App\Models\Order::with(['user', 'items.product', 'payment', 'shippingAddress'])->findOrFail($id);
        $pdf = Pdf::loadView('admin.orders.invoice', compact('order'));
        $filename = 'invoice_order_' . $order->id . '.pdf';
        return $pdf->download($filename);
    }

    /**
     * Generate a custom invoice PDF using raw TCPDF commands
     */
    public function tcpdfInvoice(Order $order)
    {
        return app(\App\Http\Controllers\OrderController::class)->tcpdfInvoice($order);
    }
}
