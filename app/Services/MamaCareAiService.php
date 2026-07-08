<?php

namespace App\Services;

use App\Models\ChannelMessage;
use App\Models\Conversation;
use App\Models\User;

class MamaCareAiService
{
    /**
     * Generate a response to a maternal health question.
     */
    public function respond(string $message, ?User $user = null, string $channel = 'sms'): string
    {
        $text = strtolower(trim($message));

        // Save conversation if user is authenticated
        if ($user) {
            $user->conversations()->create([
                'message' => $message,
                'role' => 'user',
            ]);

            $response = $this->generateResponse($text, $user);

            $user->conversations()->create([
                'message' => $response,
                'role' => 'assistant',
            ]);
        } else {
            $response = $this->generateResponse($text);
        }

        return $this->formatForChannel($response, $channel);
    }

    /**
     * Log the message exchange for analytics and debugging.
     */
    public function logExchange(string $channel, string $phone, ?string $incoming, ?string $outgoing, ?User $user = null, array $metadata = []): ChannelMessage
    {
        return ChannelMessage::create([
            'channel' => $channel,
            'phone' => $phone,
            'user_id' => $user?->id,
            'incoming_message' => $incoming,
            'outgoing_message' => $outgoing,
            'metadata' => $metadata,
        ]);
    }

    /**
     * Find or suggest a user by phone number.
     */
    public function findUserByPhone(string $phone): ?User
    {
        $normalized = $this->normalizePhone($phone);

        return User::where('phone', $normalized)
            ->orWhere('phone', $phone)
            ->first();
    }

    /**
     * Normalize phone numbers to international format.
     */
    public function normalizePhone(string $phone): string
    {
        $phone = preg_replace('/[^0-9]/', '', $phone);

        // Convert local Kenyan/Tanzanian/Ugandan formats to +254...
        if (str_starts_with($phone, '0')) {
            $phone = '254' . substr($phone, 1);
        } elseif (str_starts_with($phone, '7') || str_starts_with($phone, '1')) {
            $phone = '254' . $phone;
        }

        return $phone;
    }

    private function generateResponse(string $text, ?User $user = null): string
    {
        if (str_contains($text, 'hello') || str_contains($text, 'hi') || str_contains($text, 'help') || str_contains($text, 'menu')) {
            return "Hello! Welcome to MamaCare AI. Reply with:\n1. Tips\n2. Symptoms\n3. Appointment\n4. Emergency\n5. Talk to AI";
        }

        if (str_contains($text, 'tips') || str_contains($text, 'advice') || str_contains($text, 'diet') || str_contains($text, 'eat')) {
            return "Pregnancy tips: Eat fruits, vegetables, whole grains, and lean proteins. Drink plenty of water. Take prenatal vitamins daily. Avoid alcohol and raw foods.";
        }

        if (str_contains($text, 'symptom') || str_contains($text, 'nausea') || str_contains($text, 'vomit') || str_contains($text, 'headache')) {
            return "For mild symptoms like nausea or headache, rest and stay hydrated. For severe pain, bleeding, fever, or reduced baby movements, seek care immediately.";
        }

        if (str_contains($text, 'appointment') || str_contains($text, 'clinic') || str_contains($text, 'doctor')) {
            return "Please visit your nearest clinic for prenatal checkups. You can also book an appointment through the MamaCare AI app or ask a community health worker for help.";
        }

        if (str_contains($text, 'emergency') || str_contains($text, 'bleeding') || str_contains($text, 'pain') || str_contains($text, 'urgent')) {
            return "EMERGENCY: If you have heavy bleeding, severe abdominal pain, high fever, severe headache with vision changes, or cannot feel your baby move, go to the nearest hospital or call emergency services immediately.";
        }

        if (str_contains($text, 'exercise') || str_contains($text, 'walk') || str_contains($text, 'yoga')) {
            return "Gentle exercise like walking and prenatal yoga is usually safe. Avoid strenuous activity and always check with your healthcare provider first.";
        }

        if (str_contains($text, 'water') || str_contains($text, 'hydration')) {
            return "Stay hydrated! Aim for 8-10 glasses of water daily during pregnancy to support amniotic fluid and digestion.";
        }

        if (str_contains($text, 'vitamin') || str_contains($text, 'folic')) {
            return "Take your prenatal vitamins daily, especially folic acid and iron, as recommended by your healthcare provider.";
        }

        return "Thank you for reaching out. For personalized advice, please speak with your healthcare provider or use the MamaCare AI app. Reply MENU for options.";
    }

    private function formatForChannel(string $response, string $channel): string
    {
        if ($channel === 'ussd') {
            // USSD uses CON for continue and END for terminate
            return "CON " . $response;
        }

        if ($channel === 'whatsapp') {
            return $response;
        }

        // SMS: keep under typical 160-char segment where possible
        return $response;
    }
}
