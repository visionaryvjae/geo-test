<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use MatanYadaev\EloquentSpatial\Objects\Point;  

class LocationController extends Controller
{
    // Route: /api/freelancers?lat=x&lng=y&radius=50
    public function index(Request $request)
    {
        $lat = $request->get('lat');
        $lng = $request->get('lng'); 
        $radius = $request->get('radius', 5); // Default 50km

        // This uses the spatial engine to find users within $radius meters
        $freelancers = User::query()
            ->whereDistance('location', new Point($lat, $lng), '<', $radius * 1000)
            ->where('id', '!=', auth()->id())
            ->get();

        // Return GeoJSON-friendly format
        return response()->json($freelancers->map(function($user) {
            return [
                'id' => $user->id,
                'name' => $user->name,
                'lat' => $user->location->latitude,
                'lng' => $user->location->longitude,
                'popup' => "<div>
                                <img src='/storage/{$user->profile->avatar_url}' alt='Avatar' class='w-12 h-12 rounded-full object-cover mx-auto mb-2'/>
                                <b>{$user->name}</b>
                            </div><br>Available for hire!<br> <div class='flex space-x-2 '><a href='/profiles/{$user->id}' class='flex items-center justify-center px-2 py-1 border rounded-md bg-blue-500' style='color:#fff;'>View Profile</a> <a href='/users/{$user->id}' class='flex items-center justify-center px-2 py-1 border rounded-md bg-purple-500' style='color:#fff;'>Message</a></div>"
            ];
        }));
    }
}
