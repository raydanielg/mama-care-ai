<?php

namespace App\Http\Controllers;

use App\Models\HealthRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HealthRecordController extends Controller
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
        $records = Auth::user()->healthRecords()->orderBy('recorded_at', 'desc')->get();
        return view('health_records.index', compact('records'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('health_records.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'record_type' => 'required|string|max:255',
            'value' => 'nullable|numeric',
            'unit' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
            'recorded_at' => 'required|date',
        ]);

        Auth::user()->healthRecords()->create($validated);

        return redirect()->route('home')->with('status', 'Health record added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(HealthRecord $healthRecord)
    {
        $this->authorize('view', $healthRecord);
        return view('health_records.show', compact('healthRecord'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(HealthRecord $healthRecord)
    {
        $this->authorize('view', $healthRecord);
        return view('health_records.edit', compact('healthRecord'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, HealthRecord $healthRecord)
    {
        $this->authorize('view', $healthRecord);

        $validated = $request->validate([
            'record_type' => 'required|string|max:255',
            'value' => 'nullable|numeric',
            'unit' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
            'recorded_at' => 'required|date',
        ]);

        $healthRecord->update($validated);

        return redirect()->route('home')->with('status', 'Health record updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(HealthRecord $healthRecord)
    {
        $this->authorize('view', $healthRecord);
        $healthRecord->delete();
        return redirect()->route('home')->with('status', 'Health record removed.');
    }
}
