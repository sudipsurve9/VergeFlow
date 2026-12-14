<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmailConfiguration;
use App\Services\ClientMailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class EmailConfigurationController extends Controller
{
    protected $clientMailService;

    public function __construct(ClientMailService $clientMailService)
    {
        $this->clientMailService = $clientMailService;
    }

    /**
     * Get the current client database connection
     */
    protected function getClientConnection()
    {
        $user = Auth::user();
        if (!$user || !$user->client_id) {
            abort(403, 'Client not found');
        }

        $connectionName = 'client_' . $user->client_id;
        
        // Ensure connection exists
        $client = \App\Models\Client::on('main')->find($user->client_id);
        if (!$client || !$client->database_name) {
            abort(403, 'Client database not found');
        }

        $databaseService = new \App\Services\DatabaseService();
        $databaseService->createClientConnection($client, $connectionName);

        return $connectionName;
    }

    /**
     * Display a listing of email configurations
     */
    public function index()
    {
        try {
            $connectionName = $this->getClientConnection();
            $emailConfigs = EmailConfiguration::on($connectionName)
                ->where('status', '!=', 3)
                ->orderBy('created_date', 'desc')
                ->get();

            return view('admin.email_configuration.index', compact('emailConfigs'));
        } catch (\Exception $e) {
            Log::error('Failed to load email configurations: ' . $e->getMessage());
            return redirect()->route('admin.dashboard')
                ->with('error', 'Failed to load email configurations. Please ensure your company database is set up.');
        }
    }

    /**
     * Show the form for creating a new email configuration
     */
    public function create()
    {
        return view('admin.email_configuration.create');
    }

    /**
     * Store a newly created email configuration
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'from_name' => 'required|string|max:255',
            'email_id' => 'required|email|max:255',
            'password' => 'required|string|max:255',
            'email_host' => 'required|string|max:255',
            'email_port' => 'required|string|max:10',
            'email_protocol' => 'required|string|in:tls,ssl',
            'status' => 'nullable|integer|in:1,2',
        ]);

        try {
            $connectionName = $this->getClientConnection();
            $user = Auth::user();

            EmailConfiguration::on($connectionName)->create([
                'status' => $request->input('status', 1),
                'name' => $request->input('name'),
                'from_name' => $request->input('from_name'),
                'email_id' => $request->input('email_id'),
                'password' => $request->input('password'),
                'email_host' => $request->input('email_host'),
                'email_port' => $request->input('email_port'),
                'email_protocol' => strtolower($request->input('email_protocol')),
                'created_date' => now(),
                'created_by' => $user->id,
                'modified_date' => now(),
                'modified_by' => $user->id,
            ]);

            return redirect()->route('admin.email-configuration.index')
                ->with('success', 'Email configuration created successfully!');
        } catch (\Exception $e) {
            Log::error('Failed to create email configuration: ' . $e->getMessage());
            return back()->withInput()
                ->with('error', 'Failed to create email configuration: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified email configuration
     */
    public function edit($id)
    {
        try {
            $connectionName = $this->getClientConnection();
            $emailConfig = EmailConfiguration::on($connectionName)
                ->where('id', $id)
                ->where('status', '!=', 3)
                ->firstOrFail();

            return view('admin.email_configuration.edit', compact('emailConfig'));
        } catch (\Exception $e) {
            Log::error('Failed to load email configuration: ' . $e->getMessage());
            return redirect()->route('admin.email-configuration.index')
                ->with('error', 'Email configuration not found.');
        }
    }

    /**
     * Update the specified email configuration
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'from_name' => 'required|string|max:255',
            'email_id' => 'required|email|max:255',
            'password' => 'required|string|max:255',
            'email_host' => 'required|string|max:255',
            'email_port' => 'required|string|max:10',
            'email_protocol' => 'required|string|in:tls,ssl',
            'status' => 'nullable|integer|in:1,2',
        ]);

        try {
            $connectionName = $this->getClientConnection();
            $user = Auth::user();

            $emailConfig = EmailConfiguration::on($connectionName)
                ->where('id', $id)
                ->where('status', '!=', 3)
                ->firstOrFail();

            $emailConfig->update([
                'status' => $request->input('status', $emailConfig->status),
                'name' => $request->input('name'),
                'from_name' => $request->input('from_name'),
                'email_id' => $request->input('email_id'),
                'password' => $request->input('password'),
                'email_host' => $request->input('email_host'),
                'email_port' => $request->input('email_port'),
                'email_protocol' => strtolower($request->input('email_protocol')),
                'modified_date' => now(),
                'modified_by' => $user->id,
            ]);

            return redirect()->route('admin.email-configuration.index')
                ->with('success', 'Email configuration updated successfully!');
        } catch (\Exception $e) {
            Log::error('Failed to update email configuration: ' . $e->getMessage());
            return back()->withInput()
                ->with('error', 'Failed to update email configuration: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified email configuration (soft delete)
     */
    public function destroy($id)
    {
        try {
            $connectionName = $this->getClientConnection();
            $user = Auth::user();

            $emailConfig = EmailConfiguration::on($connectionName)
                ->where('id', $id)
                ->where('status', '!=', 3)
                ->firstOrFail();

            $emailConfig->update([
                'status' => 3,
                'modified_date' => now(),
                'modified_by' => $user->id,
            ]);

            return redirect()->route('admin.email-configuration.index')
                ->with('success', 'Email configuration deleted successfully!');
        } catch (\Exception $e) {
            Log::error('Failed to delete email configuration: ' . $e->getMessage());
            return redirect()->route('admin.email-configuration.index')
                ->with('error', 'Failed to delete email configuration.');
        }
    }

    /**
     * Show test email form
     */
    public function showTestForm($id)
    {
        try {
            $connectionName = $this->getClientConnection();
            $emailConfig = EmailConfiguration::on($connectionName)
                ->where('id', $id)
                ->where('status', '!=', 3)
                ->firstOrFail();

            return view('admin.email_configuration.test', compact('emailConfig'));
        } catch (\Exception $e) {
            return redirect()->route('admin.email-configuration.index')
                ->with('error', 'Email configuration not found.');
        }
    }

    /**
     * Send test email
     */
    public function sendTestEmail(Request $request, $id)
    {
        $request->validate([
            'test_email' => 'required|email',
        ]);

        try {
            $connectionName = $this->getClientConnection();
            $emailConfig = EmailConfiguration::on($connectionName)
                ->where('id', $id)
                ->where('status', 1)
                ->firstOrFail();

            // Get client for context
            $user = Auth::user();
            $client = \App\Models\Client::on('main')->find($user->client_id);

            // Configure mailer for this email config
            $this->clientMailService->configureForClient($client, $emailConfig->id);

            // Send test email
            Mail::raw("This is a test email from {$client->name}.\n\nEmail Configuration: {$emailConfig->name}\n\nIf you receive this, your email configuration is working correctly!\n\nSent at: " . now()->toDateTimeString(), function($message) use ($request, $emailConfig, $client) {
                $message->to($request->input('test_email'))
                        ->subject("Test Email - {$emailConfig->name} - {$client->name}");
            });

            return back()->with('success', "Test email sent successfully to {$request->input('test_email')}!");
        } catch (\Exception $e) {
            Log::error('Failed to send test email: ' . $e->getMessage());
            return back()->withInput()
                ->with('error', 'Failed to send test email: ' . $e->getMessage());
        }
    }
}
