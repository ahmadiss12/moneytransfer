<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AgentStoreSettingsController extends Controller
{
    /**
     * Display the store settings form
     */
    public function edit()
    {
        $user = Auth::user();
        $agent = $user->agent;
        
        if (!$agent) {
            // Create agent profile if it doesn't exist
            $agent = $user->agent()->create([
                'is_approved' => false,
            ]);
        }
        
        return view('agent.store-settings.edit', compact('agent'));
    }
    
    /**
     * Update the store settings
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        $agent = $user->agent;
        
        if (!$agent) {
            return redirect()->route('agent.store-settings.edit')
                ->with('error', 'Agent profile not found.');
        }
        
        $validated = $request->validate([
            'store_name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:500'],
            'city' => ['required', 'string', 'max:100'],
            'country' => ['required', 'string', 'max:100'],
            'phone_number' => ['required', 'string', 'max:20'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'working_hours_start' => ['required', 'date_format:H:i'],
            'working_hours_end' => ['required', 'date_format:H:i', 'after:working_hours_start'],
        ]);
        
        $agent->update($validated);
        
        return redirect()->route('agent.store-settings.edit')
            ->with('success', 'Store settings updated successfully.');
    }
}

