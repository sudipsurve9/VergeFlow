<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Services\ClientMailService;
use App\Services\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $customers = Customer::with(['user', 'orders'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
        return view('admin.customers.index', compact('customers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.customers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'is_active' => 'boolean',
            'notes' => 'nullable|string',
        ]);

        $temporaryPassword = Str::password(12);
        $clientId = TenantContext::clientId();

        $user = \App\Models\User::create([
            'name' => $request->first_name . ' ' . $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($temporaryPassword),
            'role' => 'user',
            'client_id' => $clientId,
            'is_active' => true,
        ]);

        // Create customer profile
        $customer = Customer::create([
            'user_id' => $user->id,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'phone' => $request->phone,
            'date_of_birth' => $request->date_of_birth,
            'gender' => $request->gender,
            'is_active' => $request->has('is_active'),
            'client_id' => $clientId,
            'notes' => $request->notes,
        ]);

        $this->sendCredentialsEmail($user->email, $user->name, $temporaryPassword, 'Your VergeFlow account has been created.');

        return redirect()->route('admin.customers.index')
            ->with('success', 'Customer created. Login credentials were emailed to '.$user->email);
    }

    /**
     * Display the specified resource.
     */
    public function show(Customer $customer)
    {
        $customer->load([
            'user', 
            'orders.items.product', 
            'addresses',
            'reviews.product'
        ]);
        
        $recentOrders = $customer->orders()
            ->with('items.product')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
            
        $totalSpent = $customer->orders()
            ->where('status', '!=', 'cancelled')
            ->sum('total_amount');
            
        return view('admin.customers.show', compact('customer', 'recentOrders', 'totalSpent'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Customer $customer)
    {
        $customer->load('user');
        return view('admin.customers.edit', compact('customer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Customer $customer)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $customer->user_id,
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'is_active' => 'boolean',
            'notes' => 'nullable|string',
        ]);

        // Update user account
        $customer->user->update([
            'name' => $request->first_name . ' ' . $request->last_name,
            'email' => $request->email,
        ]);

        // Update customer profile
        $customer->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'phone' => $request->phone,
            'date_of_birth' => $request->date_of_birth,
            'gender' => $request->gender,
            'is_active' => $request->has('is_active'),
            'notes' => $request->notes,
        ]);

        return redirect()->route('admin.customers.index')
            ->with('success', 'Customer updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Customer $customer)
    {
        // Check if customer has orders
        if ($customer->orders()->count() > 0) {
            return redirect()->route('admin.customers.index')
                ->with('error', 'Cannot delete customer with associated orders.');
        }

        // Delete addresses
        $customer->addresses()->delete();
        
        // Delete customer profile
        $customer->delete();
        
        // Delete user account
        $customer->user->delete();

        return redirect()->route('admin.customers.index')
            ->with('success', 'Customer deleted successfully.');
    }

    /**
     * Toggle customer status
     */
    public function toggleStatus(Customer $customer)
    {
        $customer->update(['is_active' => !$customer->is_active]);
        
        return redirect()->route('admin.customers.index')
            ->with('success', 'Customer status updated successfully.');
    }

    /**
     * Reset customer password
     */
    public function resetPassword(Customer $customer)
    {
        $newPassword = Str::password(12);
        $customer->user->update(['password' => Hash::make($newPassword)]);

        $this->sendCredentialsEmail(
            $customer->user->email,
            $customer->user->name,
            $newPassword,
            'Your password has been reset by the store administrator.'
        );

        return redirect()->route('admin.customers.show', $customer)
            ->with('success', 'Password reset. New credentials were emailed to '.$customer->user->email);
    }

    /**
     * Customer orders
     */
    public function orders(Customer $customer)
    {
        $orders = $customer->orders()
            ->with('items.product')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
        return view('admin.customers.orders', compact('customer', 'orders'));
    }

    /**
     * Customer addresses
     */
    public function addresses(Customer $customer)
    {
        $addresses = $customer->addresses()->paginate(15);
        return view('admin.customers.addresses', compact('customer', 'addresses'));
    }

    /**
     * Customer reviews
     */
    public function reviews(Customer $customer)
    {
        $reviews = $customer->reviews()
            ->with('product')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
        return view('admin.customers.reviews', compact('customer', 'reviews'));
    }

    /**
     * Export customers
     */
    public function export(Request $request)
    {
        $request->validate([
            'format' => 'required|in:csv,xlsx',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
            'status' => 'nullable|in:active,inactive',
        ]);

        $query = Customer::with(['user', 'orders']);

        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->status) {
            $query->where('is_active', $request->status === 'active');
        }

        $customers = $query->orderBy('created_at', 'desc')->get();

        $filename = 'customers_export_'.now()->format('Y_m_d_H_i_s').'.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ];

        $callback = function () use ($customers) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'Name', 'Email', 'Phone', 'Orders', 'Active', 'Created At']);
            foreach ($customers as $customer) {
                fputcsv($file, [
                    $customer->id,
                    trim(($customer->first_name ?? '').' '.($customer->last_name ?? '')),
                    $customer->user->email ?? '',
                    $customer->phone,
                    $customer->orders->count(),
                    $customer->is_active ? 'Yes' : 'No',
                    $customer->created_at?->format('Y-m-d H:i:s'),
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function sendCredentialsEmail(string $email, string $name, string $password, string $intro): void
    {
        $client = TenantContext::client();
        app(ClientMailService::class)->configureForClient($client);

        try {
            Mail::raw(
                "{$intro}\n\nEmail: {$email}\nPassword: {$password}\n\nPlease sign in and change your password.",
                function ($message) use ($email, $name) {
                    $message->to($email, $name)
                        ->subject(config('app.name').': Your account credentials');
                }
            );
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
