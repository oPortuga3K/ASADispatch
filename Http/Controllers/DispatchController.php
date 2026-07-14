<?php

namespace Modules\ASADispatch\Http\Controllers;

use App\Contracts\Controller;
use App\Models\Bid;
use App\Models\Aircraft;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DispatchController extends Controller
{
    /**
     * Display the Dispatch Hub (Active Bookings)
     */
    public function index()
    {
        $user = Auth::user();
        $bids = Bid::where('user_id', $user->id)
            ->with(['flight', 'flight.subfleets', 'aircraft', 'flight.airline'])
            ->get();

        // Active lookup for SimBrief plans
        foreach($bids as $bid) {
            $bid->simbrief = \App\Models\SimBrief::where('flight_id', $bid->flight_id)
                ->where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->first();
        }

        return view('asadispatch::hub.index', [
            'bids' => $bids
        ]);
    }

    /**
     * Display the Loadsheet Studio
     */
    public function loadsheet(Request $request)
    {
        $bid_id = $request->get('flight_id') ?? $request->get('bid_id');

        $bid = Bid::where('id', $bid_id)
            ->where('user_id', Auth::id())
            ->with(['flight', 'flight.subfleets', 'flight.airline', 'aircraft', 'flight.dpt_airport', 'flight.arr_airport'])
            ->firstOrFail();

        $subfleet_ids = $bid->flight->subfleets->pluck('id');
        $available_aircraft = Aircraft::whereIn('subfleet_id', $subfleet_ids)
            ->where('status', \App\Models\Enums\AircraftStatus::ACTIVE)
            ->orderBy('registration', 'asc')
            ->get();

        // Calculate Stats for the UI
        $fares = $bid->flight->fares()->get();
        $max_pax = $fares->where('type', 0)->sum('pivot.capacity');
        $max_cargo = $fares->where('type', 1)->first()->pivot->capacity ?? 5000;

        $spec = (object) [
            'dow' => 0,
            'mzfw' => 0,
            'mtow' => 0,
            'mlw' => 0,
            'paxwgt' => 84,
            'bagwgt' => 15
        ];

        if ($bid->aircraft) {
            $spec->dow = round($bid->aircraft->dow->toUnit('kg') ?? 0);
            $spec->mzfw = round($bid->aircraft->zfw->toUnit('kg') ?? 0);
            $spec->mtow = round($bid->aircraft->mtow->toUnit('kg') ?? 0);
            $spec->mlw = round($bid->aircraft->mlw->toUnit('kg') ?? 0);
        }

        return view('asadispatch::loadsheet.index', [
            'bid' => $bid,
            'spec' => $spec,
            'fares' => $fares,
            'available_aircraft' => $available_aircraft,
            'max_pax' => $max_pax,
            'max_cargo' => $max_cargo
        ]);
    }

    /**
     * Update the aircraft for a specific bid
     */
    public function updateAircraft(Request $request)
    {
        $request->validate([
            'bid_id' => 'required',
            'aircraft_id' => 'required|exists:aircraft,id'
        ]);

        $bid = Bid::where('id', $request->bid_id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $bid->aircraft_id = $request->aircraft_id;
        $bid->save();

        return redirect()->route('paxstudio.loadsheet', ['flight_id' => $bid->id])
            ->with('success', 'Aircraft updated successfully.');
    }

    /**
     * Display the OFP Dashboard
     */
    public function ofp(Request $request, $id = null)
    {
        $ofp_id = $id ?? $request->get('id');
        
        $simbrief = \App\Models\SimBrief::where('id', $ofp_id)->first();

        if (!$simbrief) {
            return redirect()->route('paxstudio.index')->with('error', 'OFP not found.');
        }

        $ofp = simplexml_load_string($simbrief->ofp_xml, \App\Models\SimBriefXML::class);

        return view('asadispatch::ofp.index', [
            'simbrief' => $simbrief,
            'ofp' => $ofp
        ]);
    }

    /**
     * Generate SimBrief OFP
     */
    public function generate(Request $request)
    {
        $request->validate([
            'bid_id' => 'required',
            'pax' => 'required|numeric',
            'cargo' => 'required|numeric',
        ]);

        $bid = Bid::where('id', $request->bid_id)
            ->where('user_id', Auth::id())
            ->with(['flight', 'aircraft', 'flight.subfleets', 'flight.airline'])
            ->firstOrFail();

        // Standard SimBrief Pre-fill Parameters (Matching Official Theme Logic)
        $flt_no = $bid->flight->flight_number;
        if (empty($flt_no)) {
            $flt_no = preg_replace('/[^0-9]/', '', $bid->flight->ident);
        }

        $params = [
            'type' => $bid->aircraft->icao ?? ($bid->flight->subfleets->first()->icao ?? 'A320'),
            'orig' => $bid->flight->dpt_airport_id,
            'dest' => $bid->flight->arr_airport_id,
            'airline' => $bid->flight->airline->icao ?? ($bid->flight->airline->code ?? 'ZZZ'),
            'fltnum' => substr($flt_no, 0, 4),
            'reg' => $bid->aircraft->registration ?? '',
            'pax' => (int) $request->pax,
            'cargo' => round($request->cargo / 1000, 1),
            'units' => 'KGS',
            'planformat' => 'dal',
            'action' => 'newflight'
        ];

        $url = 'https://www.simbrief.com/system/dispatch.php?' . http_build_query($params);

        return redirect()->away($url);
    }

    /**
     * Cancel a flight booking (Delete Bid)
     */
    public function cancel(Request $request)
    {
        $request->validate([
            'bid_id' => 'required'
        ]);

        $bid = \App\Models\Bid::where('id', $request->bid_id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $bid->delete();

        return redirect()->route('paxstudio.index')
            ->with('success', 'Flight booking cancelled successfully.');
    }

    /**
     * Check for the latest SimBrief OFP for this flight
     */
    public function checkLatest($flight_id)
    {
        $user = Auth::user();
        
        // Try to find if a SimBrief record already exists for this bid
        $simbrief = \App\Models\SimBrief::where('flight_id', $flight_id)
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->first();

        if ($simbrief) {
            return response()->json([
                'found' => true,
                'id' => $simbrief->id,
                'url' => route('paxstudio.ofp', ['id' => $simbrief->id])
            ]);
        }

        // If not found, we could potentially try to auto-download using SimBrief Service
        // but for now, we wait for the native check_ofp or the user to return.
        
        return response()->json(['found' => false]);
    }
}
