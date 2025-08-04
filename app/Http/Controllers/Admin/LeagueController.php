<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\League;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class LeagueController extends Controller
{
    public function getLeagues()
    {
        $pageTitle = ' Leagues';

        $leaguesData = League::get();

        return view('admin.leagues', compact('pageTitle', 'leaguesData'));
    }



    public function fetchAndStoreLeagues()
    {
        // Path to JSON file inside views folder
        $jsonFile = resource_path('views/leagues.json');

        // Check if file exists
        if (!File::exists($jsonFile)) {
            return response()->json(['error' => 'File not found!'], 404);
        }

        // Read JSON file
        $jsonData = File::get($jsonFile);
        $leagues = json_decode($jsonData, true);

        // Check if JSON is valid
        if (!$leagues) {
            return response()->json(['error' => 'Invalid JSON format'], 400);
        }

        // Insert or Update Data
        foreach ($leagues as $league) {
            League::updateOrCreate(
                ['name' => $league['name']],  // Check by name
                [
                    'league_name' => $league['league_name'],
                    'country' => $league['country'],
                    'image' => $league['image']
                ]
            );
        }

        return response()->json(['message' => 'Leagues imported successfully!']);
    }



public function tsearch(Request $request)
    {
        $query = $request->input('q');
        $page = $request->input('page', 1);
        $perPage = 10;

        $teams = Team::where('name', 'LIKE', "%{$query}%")
        ->select('id', 'name', 'country') // Include country column
        ->paginate($perPage, ['*'], 'page', $page);

        return response()->json([
            'items' => $teams->items(),
            'total_count' => $teams->total(),
        ]);
    }

public function lsearch(Request $request)
{
    $query = $request->input('q');
    $page = $request->input('page', 1);
    $perPage = 10;

    $leagues = League::where('name', 'LIKE', "%{$query}%")
        ->orWhere('country', 'LIKE', "%{$query}%")
        ->paginate($perPage, ['*'], 'page', $page);

    return response()->json([
        'items' => $leagues->items(),
        'total_count' => $leagues->total(),
    ]);
}


}