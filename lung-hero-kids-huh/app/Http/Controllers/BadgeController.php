<?php

namespace App\Http\Controllers;

use App\Models\Badge;
use App\Models\UserBadge;
use Illuminate\Support\Facades\Auth;

class BadgeController extends Controller
{
    public function index()
    {
        $badges = Badge::all();
        $userBadges = [];
        $newBadge = null;
        
        if (Auth::check()) {
            $userBadges = UserBadge::where('user_id', Auth::id())->pluck('badge_id')->toArray();
            
            // Cek apakah ada badge baru
            $recentBadge = UserBadge::where('user_id', Auth::id())
                ->orderBy('created_at', 'desc')
                ->first();
                
            if ($recentBadge && session('new_badge') != $recentBadge->badge_id) {
                $newBadge = Badge::find($recentBadge->badge_id);
                session(['new_badge' => $recentBadge->badge_id]);
            }
        }
        
        return view('badge.index', compact('badges', 'userBadges', 'newBadge'));
    }
}