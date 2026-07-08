<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\MamaCareAiService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class WhatsAppController extends Controller
{
    public function __construct(
        private MamaCareAiService $aiService
    ) {}

    /**
     * WhatsApp webhook verification (Meta / Twilio).
     */
    public function verify(Request $request): Response
    {
        $mode = $request->input('hub.mode');
        $token = $request->input('hub.verify_token');
        $challenge = $request->input('hub.challenge');

        if ($mode === 'subscribe' && $token === config('services.whatsapp.verify_token')) {
            return response($challenge);
        }

        return response('Forbidden', 403);
    }

    /**
     * Receive incoming WhatsApp messages.
     *
     * Supports Meta Graph API and Twilio formats.
     */
    public function receive(Request $request): JsonResponse
    {
        $payload = $request->all();

        // Meta Graph API format
        $entry = $request->input('entry');
        if ($entry) {
            foreach ($entry as $item) {
                foreach ($item['changes'] ?? [] as $change) {
                    $message = $change['value']['messages'][0] ?? null;
                    if ($message) {
                        $phone = $message['from'];
                        $text = $message['text']['body'] ?? '';
                        $this->processMessage($phone, $text, $payload);
                    }
                }
            }

            return response()->json(['status' => 'ok']);
        }

        // Twilio format
        $phone = $request->input('From', $request->input('from'));
        $text = $request->input('Body', $request->input('body'));

        if ($phone && $text) {
            $this->processMessage($phone, $text, $payload);
        }

        return response()->json(['status' => 'ok']);
    }

    private function processMessage(string $phone, string $text, array $payload): void
    {
        $user = $this->aiService->findUserByPhone($phone);
        $response = $this->aiService->respond($text, $user, 'whatsapp');

        $this->aiService->logExchange('whatsapp', $phone, $text, $response, $user, $payload);

        // TODO: Send reply via Meta Graph API or Twilio WhatsApp API
    }

    /**
     * Send an outgoing WhatsApp message.
     */
    public function send(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'phone' => 'required|string',
            'message' => 'required|string|max:4096',
        ]);

        $user = $this->aiService->findUserByPhone($validated['phone']);

        $this->aiService->logExchange('whatsapp', $validated['phone'], null, $validated['message'], $user);

        // TODO: Integrate Meta / Twilio WhatsApp API here
        return response()->json([
            'status' => 'success',
            'message' => 'WhatsApp message queued for delivery.',
            'phone' => $validated['phone'],
        ]);
    }
}
