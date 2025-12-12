<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Geocoder\Laravel\Facades\Geocoder;
use MatanYadaev\EloquentSpatial\Objects\Point;

class UserProfileController extends Controller
{
    public function update(Request $request)
    {
        // Validate all profile fields
        $validated = $request->validate([
            'bio' => 'nullable|string|max:1000',
            'address' => 'nullable|string|max:500',
        ]);

        //convert address to geo location
        $results = Geocoder::geocode($request->address)->get();

        if ($results->isEmpty()) {
            return back()->withErrors(['address' => 'Could not find this address.']);
        }

        // 2. Get the first result (best match)
        $coordinates = $results->first()->getCoordinates();
        
        // 3. Create the spatial Point
        $point = new Point($coordinates->getLatitude(), $coordinates->getLongitude());

        auth()->user()->update([
            'location' => $point
        ]);

        // Handle avatar upload if present
        $avatar = $request->file('avatar_url');
        if ($avatar) {
            $path = $avatar->store('avatars', 'public');
            $validated['avatar_url'] = $path;
        }

        $user = Auth::user();

        // If user doesn't have a profile, create one
        if (!$user->profile) {
            $user->profile()->create($validated);
        } else {
            // Update existing profile
            $user->profile->update($validated);
        }

        return Redirect::route('dashboard')->with('status', 'profile-updated');
    }
}
