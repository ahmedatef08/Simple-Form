<?php

namespace App\Http\Controllers;

use App\Models\Idea;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class IdeaController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        $ideas = Auth::user()->ideas;
        return view('ideas', ['ideas' => $ideas]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'idea' => 'required|max:255|min:8',
        ]);
        Auth::user()->ideas()->create([
        'description' => request('idea'),
        'state' => 'new',
        ]);
        return redirect('/');
    }

    /**
     * Display the specified resource.
     */
    public function show(Idea $idea)
    {
        Gate::authorize('modify', $idea);
        return view('show', ['idea' => $idea]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Idea $idea)
    {
        Gate::authorize('modify', $idea);
        return view('edit', ['idea' => $idea]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Idea $idea)
    {
        Gate::authorize('modify', $idea);

        $idea->update([
        'description' => request('idea'),
        ]);
        return redirect('/');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Idea $idea)
    {
        Gate::authorize('modify', $idea);
        $idea->delete();
        return redirect('/');
    }
}
