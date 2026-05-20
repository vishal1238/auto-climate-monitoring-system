<?php

namespace App\Http\Controllers;

use App\Models\Alert;

class AlertController extends Controller
{
    public function index()
    {
        $alerts = Alert::latest('id')->paginate(12);

        return view('alerts.index', compact('alerts'));
    }
}
