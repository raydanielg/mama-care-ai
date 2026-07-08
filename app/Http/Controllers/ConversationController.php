<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConversationController extends Controller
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
        $conversations = Auth::user()->conversations()
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy(function ($item) {
                return $item->created_at->format('Y-m-d H:i');
            });

        return view('conversations.index', compact('conversations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('conversations.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        $user = Auth::user();
        $message = strtolower($validated['message']);

        // Save user message
        $user->conversations()->create([
            'message' => $validated['message'],
            'role' => 'user',
        ]);

        // Simple rule-based AI response
        $response = $this->generateResponse($message);

        // Save assistant response
        $user->conversations()->create([
            'message' => $response,
            'role' => 'assistant',
        ]);

        return redirect()->route('conversations.index')->with('status', 'Message sent.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Conversation $conversation)
    {
        $this->authorize('view', $conversation);
        return view('conversations.show', compact('conversation'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Conversation $conversation)
    {
        $this->authorize('view', $conversation);
        $conversation->delete();
        return redirect()->route('conversations.index')->with('status', 'Conversation removed.');
    }

    private function generateResponse(string $message): string
    {
        if (str_contains($message, 'headache') || str_contains($message, 'migraine')) {
            return 'Headaches can be common during pregnancy, but severe headaches, especially with vision changes or swelling, need immediate medical attention. Rest, stay hydrated, and mention this to your healthcare provider at your next visit.';
        }

        if (str_contains($message, 'nausea') || str_contains($message, 'vomiting') || str_contains($message, 'morning sickness')) {
            return 'Morning sickness is common, especially in the first trimester. Try eating small, frequent meals, staying hydrated, and avoiding strong smells. If you cannot keep fluids down, contact your doctor immediately.';
        }

        if (str_contains($message, 'bleeding') || str_contains($message, 'spotting')) {
            return 'Any bleeding during pregnancy should be taken seriously. Please contact your healthcare provider or go to the nearest clinic immediately, especially if accompanied by pain or dizziness.';
        }

        if (str_contains($message, 'appointment') || str_contains($message, 'clinic') || str_contains($message, 'doctor')) {
            return 'Regular prenatal checkups are essential. You can schedule an appointment through the Book Appointment feature on your dashboard, or visit your nearest clinic.';
        }

        if (str_contains($message, 'diet') || str_contains($message, 'food') || str_contains($message, 'eat')) {
            return 'A balanced pregnancy diet includes fruits, vegetables, whole grains, lean proteins, and dairy. Avoid alcohol, raw seafood, unpasteurized products, and excessive caffeine. Take your prenatal vitamins daily.';
        }

        if (str_contains($message, 'exercise') || str_contains($message, 'walk') || str_contains($message, 'yoga')) {
            return 'Gentle exercise like walking, swimming, and prenatal yoga is usually safe and beneficial. Always check with your healthcare provider before starting a new exercise routine.';
        }

        if (str_contains($message, 'hello') || str_contains($message, 'hi') || str_contains($message, 'help')) {
            return 'Hello! I am MamaCare AI. I can help answer questions about pregnancy symptoms, diet, exercise, appointments, and when to seek medical care. What would you like to know?';
        }

        return 'Thank you for your message. While I can provide general pregnancy guidance, please consult your healthcare provider for personalized medical advice, especially for urgent concerns.';
    }
}
