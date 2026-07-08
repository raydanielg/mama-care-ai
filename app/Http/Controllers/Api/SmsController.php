<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SmsLog;
use App\Services\MamaCareAiService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SmsController extends Controller
{
    public function __construct(
        private MamaCareAiService $aiService
    ) {}

    /**
     * Receive incoming SMS from provider webhook.
     *
     * Africa's Talking fields: from, to, text, linkId, date
     * Twilio fields: From, To, Body
     */
    public function receive(Request $request): JsonResponse
    {
        $phone = $request->input('from', $request->input('From'));
        $message = $request->input('text', $request->input('Body'));

        if (!$phone || !$message) {
            return response()->json(['status' => 'error', 'message' => 'Missing phone or message'], 400);
        }

        $user = $this->aiService->findUserByPhone($phone);
        $response = $this->aiService->respond($message, $user, 'sms');

        $channelMessage = $this->aiService->logExchange('sms', $phone, $message, $response, $user, $request->all());

        SmsLog::create([
            'channel_message_id' => $channelMessage->id,
            'provider' => $request->input('provider', 'africastalking'),
            'phone' => $phone,
            'message' => $message,
            'direction' => 'incoming',
            'status' => 'delivered',
        ]);

        SmsLog::create([
            'channel_message_id' => $channelMessage->id,
            'provider' => $request->input('provider', 'africastalking'),
            'phone' => $phone,
            'message' => $response,
            'direction' => 'outgoing',
            'status' => 'pending',
        ]);

        return response()->json([
            'status' => 'success',
            'phone' => $phone,
            'message' => $response,
        ]);
    }

    /**
     * Send an outgoing SMS (useful for reminders or admin broadcasts).
     */
    public function send(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'phone' => 'required|string',
            'message' => 'required|string|max:1600',
        ]);

        $user = $this->aiService->findUserByPhone($validated['phone']);

        $channelMessage = $this->aiService->logExchange('sms', $validated['phone'], null, $validated['message'], $user);

        SmsLog::create([
            'channel_message_id' => $channelMessage->id,
            'provider' => $request->input('provider', 'africastalking'),
            'phone' => $validated['phone'],
            'message' => $validated['message'],
            'direction' => 'outgoing',
            'status' => 'pending',
        ]);

        // TODO: Integrate Africa's Talking / Twilio SDK here to actually send the SMS
        return response()->json([
            'status' => 'success',
            'message' => 'SMS queued for delivery.',
            'phone' => $validated['phone'],
        ]);
    }

    /**
     * Provider delivery status callback.
     */
    public function statusCallback(Request $request): JsonResponse
    {
        SmsLog::where('phone', $request->input('phone'))
            ->where('direction', 'outgoing')
            ->latest()
            ->first()
            ?->update([
                'status' => $this->mapStatus($request->input('status')),
                'provider_response' => json_encode($request->all()),
            ]);

        return response()->json(['status' => 'ok']);
    }

    private function mapStatus(?string $status): string
    {
        $status = strtolower($status ?? '');

        return match ($status) {
            'sent', 'success', 'delivered' => 'delivered',
            'failed', 'rejected' => 'failed',
            default => 'pending',
        };
    }
}
