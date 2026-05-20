<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Intervention;

class InterventionController extends Controller
{
    public function index()
    {
        $interventions = Intervention::all();
        return view('dashboard.interventions', compact('interventions'));
    }
}
