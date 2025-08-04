<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Lib\Api;
use App\Models\League;
use App\Models\Prediction;
use App\Models\SubscriptionPlan;
use App\Models\Team;
use App\Models\Tip;
use App\Models\VipPrediction;
use App\Services\FootballApiService;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class PredictionController extends Controller
{

    protected $api;

    private $pageTitle;

    public function __construct(Api $api)
    {
        $this->api = $api;
    }

    public function newfreetips()
    {
        $pageTitle = 'New Free Prediction Tips';
        $leagues = League::orderBy('name', 'asc')->get();
        $teams = Team::orderBy('name', 'asc')->get();
        $tips = Tip::all();
        return view('admin.prediction.freetips', compact('pageTitle', 'leagues', 'teams', 'tips'));
    }


public function pfreetips(Request $request)
{
    // Validation rules
    $request->validate([
        'teamOne' => 'required|exists:teams,id',
        'teamTwo' => 'required|exists:teams,id|different:teamOne',
        'league' => 'required|exists:leagues,id',
        'gameDate' => 'required|date_format:d-m-Y',
        'gameTime' => 'required|date_format:h:i A',
        'tip' => 'required|exists:tips,id',
        'odds' => 'nullable|numeric|min:1',
        'pod' => 'required|in:yes,no',
        'homepicks' => 'required|in:Yes,No',
        'drawNoBet' => 'required_if:tip,3|in:1 DNB,2 DNB',
        'doubleChance' => 'required_if:tip,4|in:1X,12,X2',
        'straightWin' => 'required_if:tip,5|in:Home (1),Away (2)',
        'oneFiveGoals' => 'required_if:tip,6|in:Over 1.5,Under 1.5',
        'twoFiveGoals' => 'required_if:tip,7|in:Over 2.5,Under 2.5',
        'threeFiveGoals' => 'required_if:tip,8|in:Over 3.5,Under 3.5',
        'BTTS' => 'required_if:tip,9|in:Yes (GG),No (NG)', 
        'draws' => 'required_if:tip,10|in:Draw (X)',
        'matchCorners' => 'nullable|string|max:255',
        'matchCards' => 'nullable|string|max:255',
        'HTResults' => 'required_if:tip,13|in:1,2,X,12',
        'overZeroFiveHT' => 'required_if:tip,14|in:Over 0.5,Under 0.5',
    ]);

    $gameDate = Carbon::createFromFormat('d-m-Y', $request->gameDate)->format('Y-m-d');
    $gameTime = Carbon::createFromFormat('h:i A', $request->gameTime)->format('H:i:s');

    $teamOne = Team::find($request->teamOne);
    $teamTwo = Team::find($request->teamTwo);

    $slug = Prediction::generateSlug($gameDate, $teamOne->name, $teamTwo->name);
    while (Prediction::where('slug', $slug)->exists()) {
        $slug = Prediction::generateSlug($gameDate, $teamOne->name, $teamTwo->name);
    }

    $team1Data = $this->api->TeamLastMatches($teamOne->team_id);
    $team1Form = $team1Data['form'];
    $team1LastMatches = $team1Data['last_matches'];

    $team2Data = $this->api->TeamLastMatches($teamTwo->team_id);
    $team2Form = $team2Data['form'];
    $team2LastMatches = $team2Data['last_matches'];

    $headToHeadMatches = $this->api->LastH2HMatches($teamOne->team_id, $teamTwo->team_id);

    $subtip = null;
    switch ($request->tip) {
        case 1: // Banker Tips
        case 2: // Sure 2 Odds
            $subtip = null; // No sub-tips
            break;
        case 3: // Draw No Bet
            $subtip = $request->drawNoBet;
            break;
        case 4: // Double Chance
            $subtip = $request->doubleChance;
            break;
        case 5: // Straight Win
            $subtip = $request->straightWin;
            break;
        case 6: // Over 1.5
            $subtip = $request->oneFiveGoals;
            break;
        case 7: // Over 2.5
            $subtip = $request->twoFiveGoals;
            break;
        case 8: // O/U 3.5 Goals
            $subtip = $request->threeFiveGoals;
            break;
        case 9: // BTTS/GG
            $subtip = $request->BTTS;
            break;
        case 10: // Draws
            $subtip = $request->draws;
            break;
        case 11: // Corners
            $subtip = $request->matchCorners;
            break;
        case 12: // Cards
            $subtip = $request->matchCards;
            break;
        case 13: // Halftime Results
            $subtip = $request->HTResults;
            break;
        case 14: // Over 0.5 HT
            $subtip = $request->overZeroFiveHT;
            break;
    }

    // Create prediction
    Prediction::create([
        'team_one_id' => $request->teamOne,
        'team_two_id' => $request->teamTwo,
        'league_id' => $request->league,
        'game_date' => $gameDate,
        'game_time' => $gameTime,
        'tip_id' => $request->tip,
        'odds' => $request->odds ?? null,
        'pod' => $request->pod,
        'homepicks' => $request->homepicks,
        'type' => 'free',
        'slug' => $slug,
        'team1_form' => implode('', $team1Form),
        'team2_form' => implode('', $team2Form),
        'head_to_head' => $headToHeadMatches,
        'team1_last_matches' => $team1LastMatches,
        'team2_last_matches' => $team2LastMatches,
        'subtips' => $subtip,
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Prediction added successfully!'
    ]);
}

public function newviptips()
{
    $pageTitle = 'New VIP Prediction Tips';
    $planNames = SubscriptionPlan::distinct()->pluck('name')->sort()->toArray();
    return view('admin.prediction.viptips', compact('pageTitle', 'planNames'));
}

public function pviptips(Request $request)
{
    $request->validate([
        'gameDate' => 'required|date',
        'gameType' => 'required|string|exists:subscription_plans,name',
        'status' => 'required|in:0,1',
        'title' => 'required|string',
        'matches' => 'required|array',
        'matches.*.country' => 'required|string',
        'matches.*.match' => 'required|string',
        'matches.*.prediction' => 'required|string',
        'matches.*.odd' => 'nullable|string',
        'total_odds' => 'nullable|string',
        'booking_code' => 'nullable|string',
    ]);

    $ticketData = [
        'title' => $request->title,
        'matches' => $request->matches,
        'total_odds' => $request->total_odds,
        'booking_code' => $request->booking_code
    ];

    // Fetch all plan IDs for the given plan name
    $planIds = SubscriptionPlan::where('name', $request->gameType)->pluck('id');

    // Create a VipPrediction for each plan ID
    foreach ($planIds as $planId) {
        VipPrediction::create([
            'game_date' => $request->gameDate,
            'game_type' => $planId,
            'status' => $request->status,
            'ticket_data' => $ticketData
        ]);
    }

    $notify[] = ['success', 'VIP prediction added successfully!'];
    return back()->withNotify($notify);
}

    public function managefreetips()
    {
        $this->pageTitle = 'All Free Predictions';
        return $this->predictionData();
    }

    protected function predictionData($scope = null)
    {
        $predictions = Prediction::query();
        if ($scope) {
            $predictions = Prediction::$scope();
        }

        if (request()->has('league_id')) {
            $predictions->where('league_id', request()->league_id);
        }

        $request = request();

        $predictions->selectRaw('
            predictions.id,
            predictions.team_one_id,
            predictions.team_two_id,
            predictions.league_id,
            predictions.game_date,
            predictions.game_time,
            predictions.tip_id,
            predictions.odds,
            predictions.pod,
            predictions.type,
            team1.name AS team_one_name,
            team2.name AS team_two_name,
            leagues.name AS league_name,
            tips.name AS tip_name
        ')
            ->leftJoin('teams AS team1', 'predictions.team_one_id', '=', 'team1.id')
            ->leftJoin('teams AS team2', 'predictions.team_two_id', '=', 'team2.id')
            ->leftJoin('leagues', 'predictions.league_id', '=', 'leagues.id')
            ->leftJoin('tips', 'predictions.tip_id', '=', 'tips.id')
            ->where('predictions.type', 'free')
            ->searchable(['team1.name', 'team2.name', 'leagues.name', 'tips.name', 'game_date', 'odds'])
            ->filterable()
            ->orderable();

        $predictions = $predictions->dynamicPaginate();

        // Pre-load teams, leagues, and tips for the modal
        $teams = Team::all(['id', 'name']);
        $leagues = League::all(['id', 'name']);
        $tips = Tip::all(['id', 'name']);

        $pageTitle = $this->pageTitle;
        return view('admin.prediction.mftips', compact('pageTitle', 'predictions', 'teams', 'leagues', 'tips'));
    }

    public function efreetips($id)
    {

        $pageTitle = 'Edit Prediction Tips';
        $prediction = Prediction::findOrFail($id);
        $teams = Team::all();
        $leagues = League::all();
        $tips = Tip::all();

        return view('admin.prediction.etips', compact('pageTitle', 'prediction', 'teams', 'leagues', 'tips'));
    }
    


    public function manageviptips()
    {
        $pageTitle = 'Manage VIP Prediction';
        $predictions = VipPrediction::with('gameType')->paginate(10);
        return view('admin.prediction.mvtips', compact('predictions', 'pageTitle'));

    }


 public function updatefPrediction(Request $request, $id)
    {
        try {
            $request->validate([
                'id' => 'required|exists:predictions,id',
                'teamOne' => 'required|exists:teams,id',
                'teamTwo' => 'required|exists:teams,id|different:teamOne',
                'league' => 'required|exists:leagues,id',
                'gameDate' => 'required|date_format:d-m-Y',
                'gameTime' => 'required|date_format:h:i A',
                'tip' => 'required|exists:tips,id',
                'odds' => 'required|numeric|min:1',
                'pod' => 'required|in:yes,no',
                'homepicks' => 'required|in:Yes,No',
                'drawNoBet' => 'required_if:tip,3|in:1 DNB,2 DNB',
                'doubleChance' => 'required_if:tip,4|in:1X,12,X2',
                'straightWin' => 'required_if:tip,5|in:Home (1),Away (2)',
                'oneFiveGoals' => 'required_if:tip,6|in:Over 1.5,Under 1.5',
                'twoFiveGoals' => 'required_if:tip,7|in:Over 2.5,Under 2.5',
                'threeFiveGoals' => 'required_if:tip,8|in:Over 3.5,Under 3.5',
                'BTTS' => 'required_if:tip,9|in:Yes (GG),No (NG)',
                'draws' => 'required_if:tip,10|in:Draw (X)',
                'matchCorners' => 'nullable|string|max:255',
                'matchCards' => 'nullable|string|max:255',
                'HTResults' => 'required_if:tip,13|in:1,2,X,12',
                'overZeroFiveHT' => 'required_if:tip,14|in:Over 0.5,Under 0.5',
            ]);
        } catch (ValidationException $e) {
            // Log validation errors
            Log::error('Validation failed for updatefPrediction', [
                'errors' => $e->errors(),
                'request_data' => $request->all(),
                'prediction_id' => $id,
            ]);

            // Return JSON response for AJAX
            return response()->json([
                'errors' => $e->errors()
            ], 422);
        }

        $prediction = Prediction::findOrFail($id);

        // Format date and time
        $gameDate = Carbon::createFromFormat('d-m-Y', $request->gameDate)->format('Y-m-d');
        $gameTime = Carbon::createFromFormat('h:i A', $request->gameTime)->format('H:i:s');

        // Get team data
        $teamOne = Team::find($request->teamOne);
        $teamTwo = Team::find($request->teamTwo);

        // Generate unique slug
        $slug = Prediction::generateSlug($gameDate, $teamOne->name, $teamTwo->name);
        while (Prediction::where('slug', $slug)->where('id', '!=', $prediction->id)->exists()) {
            $slug = Prediction::generateSlug($gameDate, $teamOne->name, $teamTwo->name);
        }

        $subtip = null;
        switch ($request->tip) {
            case 1: // Banker Tips
            case 2: // Sure 2 Odds
                $subtip = null; // No sub-tips
                break;
            case 3: // Draw No Bet
                $subtip = $request->drawNoBet;
                break;
            case 4: // Double Chance
                $subtip = $request->doubleChance;
                break;
            case 5: // Straight Win
                $subtip = $request->straightWin;
                break;
            case 6: // Over 1.5
                $subtip = $request->oneFiveGoals;
                break;
            case 7: // Over 2.5
                $subtip = $request->twoFiveGoals;
                break;
            case 8: // O/U 3.5 Goals
                $subtip = $request->threeFiveGoals;
                break;
            case 9: // BTTS/GG
                $subtip = $request->BTTS;
                break;
            case 10: // Draws
                $subtip = $request->draws;
                break;
            case 11: // Corners
                $subtip = $request->matchCorners;
                break;
            case 12: // Cards
                $subtip = $request->matchCards;
                break;
            case 13: // Halftime Results
                $subtip = $request->HTResults;
                break;
            case 14: // Over 0.5 HT
                $subtip = $request->overZeroFiveHT;
                break;
        }

        // Update prediction
        $prediction->update([
            'team_one_id' => $request->teamOne,
            'team_two_id' => $request->teamTwo,
            'league_id' => $request->league,
            'game_date' => $gameDate,
            'game_time' => $gameTime,
            'tip_id' => $request->tip,
            'odds' => $request->odds,
            'pod' => $request->pod,
            'homepicks' => $request->homepicks,
            'slug' => $slug,
            'subtips' => $subtip,
        ]);

        // Return JSON response for AJAX
        return response()->json([
            'notify' => [['success', 'Prediction updated successfully']]
        ]);
    }



public function eviptips($id)
{
    $pageTitle = 'Edit VIP Prediction';
    $prediction = VipPrediction::with('plan')->findOrFail($id);
    $planNames = SubscriptionPlan::distinct()->pluck('name')->sort()->toArray();
    $currentPlanName = $prediction->plan->name;

    return view('admin.prediction.evtips', compact('pageTitle', 'prediction', 'planNames', 'currentPlanName'));
}

public function updateVipPrediction(Request $request, $id)
{
    $request->validate([
        'gameDate' => 'required|date',
        'gameType' => 'required|string|exists:subscription_plans,name',
        'status' => 'required|in:0,1',
        'title' => 'required|string',
        'matches' => 'required|array',
        'matches.*.country' => 'required|string',
        'matches.*.match' => 'required|string',
        'matches.*.prediction' => 'required|string',
        'matches.*.odd' => 'nullable|string',
        'total_odds' => 'nullable|string',
        'booking_code' => 'nullable|string',
    ]);

    $originalPrediction = VipPrediction::with('plan')->findOrFail($id);
    $originalPlanName = $originalPrediction->plan->name;

    $ticketData = [
        'title' => $request->title,
        'matches' => $request->matches,
        'total_odds' => $request->total_odds,
        'booking_code' => $request->booking_code
    ];

    // Fetch all plan IDs for the new plan name
    $newPlanIds = SubscriptionPlan::where('name', $request->gameType)->pluck('id')->toArray();

    // If the plan name hasn't changed, update existing predictions
    if ($originalPlanName === $request->gameType) {
        $existingPlanIds = SubscriptionPlan::where('name', $originalPlanName)->pluck('id')->toArray();
        foreach ($existingPlanIds as $planId) {
            VipPrediction::updateOrCreate(
                [
                    'game_date' => $originalPrediction->game_date,
                    'game_type' => $planId,
                    'status' => $originalPrediction->status
                ],
                [
                    'game_date' => $request->gameDate,
                    'game_type' => $planId,
                    'status' => $request->status,
                    'ticket_data' => $ticketData
                ]
            );
        }
    } else {
        // If the plan name changed, delete old predictions and create new ones
        $oldPlanIds = SubscriptionPlan::where('name', $originalPlanName)->pluck('id')->toArray();
        VipPrediction::where('game_date', $originalPrediction->game_date)
            ->where('status', $originalPrediction->status)
            ->whereIn('game_type', $oldPlanIds)
            ->delete();

        foreach ($newPlanIds as $planId) {
            VipPrediction::create([
                'game_date' => $request->gameDate,
                'game_type' => $planId,
                'status' => $request->status,
                'ticket_data' => $ticketData
            ]);
        }
    }

    $notify[] = ['success', 'VIP prediction updated successfully!'];
    return back()->withNotify($notify);
}


    public function delfreetips($id)
    {
        $pre = Prediction::findOrFail($id);
        $pre->delete();

        $notify[] = ['success', "Prediction deleted successfully"];
        return back()->withNotify($notify);

    }


    public function delviptips($id)
    {
        $pre = VipPrediction::findOrFail($id);
        $pre->delete();

        $notify[] = ['success', "Prediction deleted successfully"];
        return back()->withNotify($notify);

    }


    public function vipstatus($id)
    {
        return VipPrediction::changeStatus($id);
    }

    public function freestatus($id)
    {
        return Prediction::changeStatus($id);
    }




}
