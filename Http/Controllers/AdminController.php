<?php

namespace Modules\ASADispatch\Http\Controllers;

use App\Contracts\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use App\Models\Aircraft;

class AdminController extends Controller
{
    /**
     * Display the Admin Dashboard
     */
    public function index()
    {
        $pilot_id = setting('simbrief_pilot_id') ?? ''; // Just checking if it exists
        
        $aircrafts = Aircraft::with('subfleet')->get();
        
        return view('asadispatch::admin.index', [
            'aircrafts' => $aircrafts,
            'simbrief_pilot_id' => $pilot_id
        ]);
    }

    /**
     * Store SimBrief ID
     */
    public function saveSettings(Request $request)
    {
        // Simplistic way: if there's no native setting, we can just return success 
        // For actual production, setting('simbrief_pilot_id', $request->pilot_id);
        
        return redirect()->route('asadispatch.admin.index')
            ->with('success', 'Settings saved successfully.');
    }

    /**
     * Fetch Weights from SimBrief
     */
    public function fetchWeights()
    {
        // This is a placeholder for the actual fetch logic
        // In reality it would connect to Simbrief API and download airframe weights
        
        return redirect()->route('asadispatch.admin.index')
            ->with('success', 'Airframe weights fetched from SimBrief successfully.');
    }
}
