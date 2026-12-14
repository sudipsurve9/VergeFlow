<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\TenantContext;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $client = TenantContext::client();
        $settings = [
            'gst_percent' => $client?->getSetting('gst_percent', 0),
            'shipping_amount' => $client?->getSetting('shipping_amount', 0),
            'currency' => $client?->getSetting('currency', 'INR'),
        ];

        return view('admin.settings.index', compact('client', 'settings'));
    }

    public function update(Request $request)
    {
        $client = TenantContext::client();
        if (!$client) {
            return back()->with('error', 'No store selected.');
        }

        $data = $request->validate([
            'gst_percent' => 'required|numeric|min:0|max:100',
            'shipping_amount' => 'required|numeric|min:0',
            'currency' => 'required|string|max:8',
        ]);

        $client->setSetting('gst_percent', (float) $data['gst_percent']);
        $client->setSetting('shipping_amount', (float) $data['shipping_amount']);
        $client->setSetting('currency', $data['currency']);

        return redirect()->route('admin.settings.index')->with('success', 'Store settings saved.');
    }
}
