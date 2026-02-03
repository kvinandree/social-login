<?php

namespace App\Http\Controllers\Admin;

use App\Models\Content;
use Illuminate\Http\Request;

class ContentAdminController extends AdminController
{
    public function index()
    {
        $contents = Content::orderBy('type')->orderBy('id')->paginate(50);

        return view('admin.contents.index', compact('contents'));
    }

    public function create()
    {
        return view('admin.contents.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string'],
            'type' => ['required', 'in:article,video'],
            'body' => ['nullable', 'string'],
            'url' => ['nullable', 'url'],
            'membership_access' => ['required', 'in:Beginner,Advance,Royal'],
        ]);

        Content::create($data);

        return redirect()->route('admin.contents.index')->with('status', 'Content created.');
    }

    public function edit(Content $content)
    {
        return view('admin.contents.edit', compact('content'));
    }

    public function update(Request $request, Content $content)
    {
        $data = $request->validate([
            'membership_access' => ['required', 'in:Beginner,Advance,Royal'],
            'title' => ['required', 'string'],
        ]);

        $content->update($data);

        return redirect()->route('admin.contents.index')->with('status', 'Content updated.');
    }

    public function destroy(Content $content)
    {
        $content->delete();

        return redirect()->route('admin.contents.index')->with('status', 'Content deleted.');
    }
}
