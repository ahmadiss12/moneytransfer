<?php


namespace App\Http\Controllers;

use App\Models\Agent;
use Illuminate\Http\Request;

class AgentController extends Controller
{
    public function map()
    {
        return view('agents.map');
    }

    public function geo(Request $request)
    {
        $agents = Agent::query()
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get(['id', 'store_name', 'address', 'latitude', 'longitude']);

        $agents->transform(function($a) {
            $a->latitude = (float) $a->latitude;
            $a->longitude = (float) $a->longitude;
            return $a;
        });

        return response()->json($agents);
    }
}