<?php

namespace App\Http\Controllers;

use App\Models\Symptom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SymptomController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $symptoms = Auth::user()->symptoms()->orderBy('occurred_at', 'desc')->get();
        return view('symptoms.index', compact('symptoms'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('symptoms.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'severity' => 'required|in:mild,moderate,severe',
            'occurred_at' => 'required|date',
        ]);

        Auth::user()->symptoms()->create($validated);

        return redirect()->route('home')->with('status', 'Symptom logged successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Symptom $symptom)
    {
        $this->authorize('view', $symptom);
        return view('symptoms.show', compact('symptom'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Symptom $symptom)
    {
        $this->authorize('view', $symptom);
        return view('symptoms.edit', compact('symptom'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Symptom $symptom)
    {
        $this->authorize('view', $symptom);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'severity' => 'required|in:mild,moderate,severe',
            'occurred_at' => 'required|date',
        ]);

        $symptom->update($validated);

        return redirect()->route('home')->with('status', 'Symptom updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Symptom $symptom)
    {
        $this->authorize('view', $symptom);
        $symptom->delete();
        return redirect()->route('home')->with('status', 'Symptom removed.');
    }
}
