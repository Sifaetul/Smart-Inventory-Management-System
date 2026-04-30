<?php

namespace App\Http\Controllers;

use App\Models\Alert;

class AlertController extends Controller
{
    public function index()
    {
        $alerts = Alert::unresolved()->with('product')->latest()->get();
        return view('alerts.index', compact('alerts'));
    }

    public function resolve(Alert $alert)
    {
        $alert->update(['is_resolved' => true, 'resolved_at' => now()]);
        return back()->with('success', 'Alert resolved.');
    }

    public function resolveAll()
    {
        Alert::unresolved()->update(['is_resolved' => true, 'resolved_at' => now()]);
        return back()->with('success', 'All alerts resolved.');
    }
}
