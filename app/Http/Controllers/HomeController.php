<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Jogo;
use App\Models\User;
use App\Models\Cenario;
use App\Models\Activity;
use App\Models\Scenario;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $stats = $this->getStatistics();
        // $recent_activities = $this->getRecentActivities();

        return view('home', compact('stats'));
    }

    /**
     * Get system statistics
     *
     * @return array
     */
    private function getStatistics()
    {
        return [
            'active_games' => Jogo::where('status', 'ativo')->count(),
            'total_users' => User::count(),
            'total_scenarios' => Cenario::count(),
            'total_games' => Jogo::count(),
        ];
    }

    /**
     * Get recent activities
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    // private function getRecentActivities()
    // {
    //     return Activity::with('user')
    //         ->orderBy('created_at', 'desc')
    //         ->limit(5)
    //         ->get();
    // }

    // /**
    //  * API endpoint for real-time stats
    //  *
    //  * @return \Illuminate\Http\JsonResponse
    //  */
    // public function apiStats()
    // {
    //     return response()->json($this->getStatistics());
    // }
}
