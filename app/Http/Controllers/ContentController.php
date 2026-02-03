<?php

namespace App\Http\Controllers;

use App\Models\Content;
use Illuminate\Http\Request;

class ContentController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        $query = Content::orderBy('type')->orderBy('id');

        if ($request->filled('type') && in_array($request->type, ['article', 'video'])) {
            $query->where('type', $request->type);
        }

        $contents = $query->paginate(12)->withQueryString();

        return view('contents.index', compact('contents'));
    }

    public function show(Content $content)
    {
        $user = auth()->user();

        if (! $this->canAccess($user, $content)) {
            return redirect()->route('dashboard')->withErrors(['access' => 'Your membership level does not allow access to this content.']);
        }

        return view('content.show', compact('content'));
    }

    protected function canAccess($user, Content $content)
    {
        // Royal users can access everything
        if ($user->membership === 'Royal') {
            return true;
        }

        $order = [
            'Beginner' => 0,
            'Advance' => 1,
            'Royal' => 2,
        ];

        $userLevel = $order[$user->membership] ?? -1;
        $contentLevel = $order[$content->membership_access ?? 'Royal'] ?? 2;

        return $userLevel >= $contentLevel;
    }
}
