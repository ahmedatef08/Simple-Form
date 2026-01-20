<?php

namespace App\Http\Controllers;

use App\Models\Idea;
use Illuminate\Http\Request;

class IdeaController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        $ideas = Idea::all();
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
        Idea::create([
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
        $ideas = Idea::all();
        return view('index', ['ideas' => $ideas]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Idea $idea)
    {
        return view('edit', ['idea' => $idea]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Idea $idea)
    {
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
        $idea->delete();
        return redirect('/');
    }
}
