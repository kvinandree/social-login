<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Content;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function dashboard()
    {
        $totalContents = Content::count();
        $articles = Content::where('type', 'article')->count();
        $videos = Content::where('type', 'video')->count();

        $accessCounts = Content::select('membership_access', DB::raw('count(*) as cnt'))
            ->groupBy('membership_access')
            ->pluck('cnt', 'membership_access');

        $usersByMembership = User::select('membership', DB::raw('count(*) as cnt'))
            ->groupBy('membership')
            ->pluck('cnt', 'membership');

        $adminCount = User::where('is_admin', true)->count();

        return view('admin.dashboard', compact('totalContents', 'articles', 'videos', 'accessCounts', 'usersByMembership', 'adminCount'));
    }
}
