<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\UssdSession;
use App\Services\MamaCareAiService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class UssdController extends Controller
{
    public function __construct(
        private MamaCareAiService $aiService
    ) {}

    /**
     * Handle Africa's Talking / standard USSD requests.
     *
     * Expected fields: sessionId, phoneNumber, text
     */
    public function handle(Request $request): Response
    {
        $sessionId = $request->input('sessionId', $request->input('session_id'));
        $phone = $request->input('phoneNumber', $request->input('phone_number'));
        $text = $request->input('text', '');

        if (!$sessionId || !$phone) {
            return response("END Missing session or phone number.");
        }

        $user = $this->aiService->findUserByPhone($phone);
        $session = $this->getOrCreateSession($sessionId, $phone, $user);

        $input = trim($text);
        $menu = $session->current_menu;
        $data = $session->data ?? [];

        $response = match ($menu) {
            'main' => $this->handleMainMenu($input, $session, $data),
            'tips' => $this->handleTipsMenu($input, $session, $data),
            'symptoms' => $this->handleSymptomsMenu($input, $session, $data, $user),
            'appointment' => $this->handleAppointmentMenu($input, $session, $data, $user),
            'emergency' => $this->handleEmergencyMenu($input, $session, $data),
            'ai' => $this->handleAiMenu($input, $session, $data, $user),
            default => $this->showMainMenu($session),
        };

        $session->update(['last_active_at' => now()]);

        $this->aiService->logExchange('ussd', $phone, $input, $response, $user, [
            'session_id' => $sessionId,
            'menu' => $session->fresh()->current_menu,
        ]);

        return response($response);
    }

    private function getOrCreateSession(string $sessionId, string $phone, ?\App\Models\User $user): UssdSession
    {
        return UssdSession::firstOrCreate(
            ['session_id' => $sessionId],
            [
                'phone' => $phone,
                'user_id' => $user?->id,
                'current_menu' => 'main',
                'data' => [],
                'last_active_at' => now(),
            ]
        );
    }

    private function showMainMenu(UssdSession $session): string
    {
        $session->update(['current_menu' => 'main']);

        return "CON Welcome to MamaCare AI\n"
            . "1. Health Tips\n"
            . "2. Log Symptom\n"
            . "3. Book Appointment\n"
            . "4. Emergency Info\n"
            . "5. Ask AI Assistant\n"
            . "0. Exit";
    }

    private function handleMainMenu(string $input, UssdSession $session, array $data): string
    {
        return match ($input) {
            '1' => $this->showTipsMenu($session),
            '2' => $this->startSymptomFlow($session),
            '3' => $this->startAppointmentFlow($session),
            '4' => $this->showEmergencyInfo($session),
            '5' => $this->startAiFlow($session),
            '0' => "END Thank you for using MamaCare AI. Stay safe!",
            default => $this->showMainMenu($session),
        };
    }

    private function showTipsMenu(UssdSession $session): string
    {
        $session->update(['current_menu' => 'tips']);

        return "CON Health Tips\n"
            . "1. Diet & Nutrition\n"
            . "2. Exercise\n"
            . "3. Hydration\n"
            . "4. Vitamins\n"
            . "0. Back";
    }

    private function handleTipsMenu(string $input, UssdSession $session, array $data): string
    {
        $response = match ($input) {
            '1' => "END Diet: Eat fruits, vegetables, whole grains, lean proteins. Avoid alcohol and raw foods.",
            '2' => "END Exercise: Gentle walking and prenatal yoga are safe. Avoid strenuous activity.",
            '3' => "END Hydration: Drink 8-10 glasses of water daily.",
            '4' => "END Vitamins: Take prenatal vitamins with folic acid and iron daily.",
            '0' => $this->showMainMenu($session),
            default => $this->showTipsMenu($session),
        };

        if (!str_starts_with($response, 'CON')) {
            $session->update(['current_menu' => 'main']);
        }

        return $response;
    }

    private function startSymptomFlow(UssdSession $session): string
    {
        $session->update(['current_menu' => 'symptoms', 'data' => ['step' => 'title']]);

        return "CON Log Symptom\nEnter symptom (e.g. headache, nausea):";
    }

    private function handleSymptomsMenu(string $input, UssdSession $session, array $data, ?\App\Models\User $user): string
    {
        $step = $data['step'] ?? 'title';

        if ($step === 'title') {
            $data['title'] = $input;
            $data['step'] = 'severity';
            $session->update(['data' => $data]);

            return "CON Select severity:\n1. Mild\n2. Moderate\n3. Severe";
        }

        if ($step === 'severity') {
            $severityMap = ['1' => 'mild', '2' => 'moderate', '3' => 'severe'];
            $data['severity'] = $severityMap[$input] ?? 'mild';
            $data['step'] = 'confirm';
            $session->update(['data' => $data]);

            return "CON Symptom: {$data['title']}\nSeverity: " . ucfirst($data['severity']) . "\n1. Save\n2. Cancel";
        }

        if ($step === 'confirm') {
            if ($input === '1') {
                if ($user) {
                    $user->symptoms()->create([
                        'title' => $data['title'],
                        'severity' => $data['severity'],
                        'description' => 'Logged via USSD',
                        'occurred_at' => now(),
                    ]);
                }

                $session->update(['current_menu' => 'main', 'data' => []]);

                return "END Symptom logged. If severe, please see a doctor immediately.";
            }

            $session->update(['current_menu' => 'main', 'data' => []]);

            return "END Cancelled.";
        }

        return $this->showMainMenu($session);
    }

    private function startAppointmentFlow(UssdSession $session): string
    {
        $session->update(['current_menu' => 'appointment', 'data' => ['step' => 'title']]);

        return "CON Book Appointment\nEnter appointment title:";
    }

    private function handleAppointmentMenu(string $input, UssdSession $session, array $data, ?\App\Models\User $user): string
    {
        $step = $data['step'] ?? 'title';

        if ($step === 'title') {
            $data['title'] = $input;
            $data['step'] = 'date';
            $session->update(['data' => $data]);

            return "CON Enter date (YYYY-MM-DD):";
        }

        if ($step === 'date') {
            $data['date'] = $input;
            $data['step'] = 'confirm';
            $session->update(['data' => $data]);

            return "CON Appointment: {$data['title']}\nDate: {$data['date']}\n1. Save\n2. Cancel";
        }

        if ($step === 'confirm') {
            if ($input === '1') {
                if ($user) {
                    $user->appointments()->create([
                        'title' => $data['title'],
                        'scheduled_at' => $data['date'] . ' 09:00:00',
                        'status' => 'scheduled',
                    ]);
                }

                $session->update(['current_menu' => 'main', 'data' => []]);

                return "END Appointment requested. A health worker will confirm shortly.";
            }

            $session->update(['current_menu' => 'main', 'data' => []]);

            return "END Cancelled.";
        }

        return $this->showMainMenu($session);
    }

    private function showEmergencyInfo(UssdSession $session): string
    {
        $session->update(['current_menu' => 'emergency']);

        return "CON Emergency Signs\n"
            . "1. Heavy bleeding\n"
            . "2. Severe pain\n"
            . "3. High fever\n"
            . "4. Severe headache + vision changes\n"
            . "5. Reduced baby movements\n"
            . "0. Back";
    }

    private function handleEmergencyMenu(string $input, UssdSession $session, array $data): string
    {
        $response = match ($input) {
            '1' => "END Heavy bleeding: Go to the nearest hospital immediately.",
            '2' => "END Severe pain: Seek emergency care now.",
            '3' => "END High fever: Contact your doctor or go to a clinic urgently.",
            '4' => "END Severe headache with vision changes: This can be serious. Go to hospital now.",
            '5' => "END Reduced baby movements: Contact your midwife or go to hospital immediately.",
            '0' => $this->showMainMenu($session),
            default => $this->showEmergencyInfo($session),
        };

        if (!str_starts_with($response, 'CON')) {
            $session->update(['current_menu' => 'main']);
        }

        return $response;
    }

    private function startAiFlow(UssdSession $session): string
    {
        $session->update(['current_menu' => 'ai', 'data' => []]);

        return "CON Ask MamaCare AI\nType your question:";
    }

    private function handleAiMenu(string $input, UssdSession $session, array $data, ?\App\Models\User $user): string
    {
        $response = $this->aiService->respond($input, $user, 'ussd');
        $session->update(['current_menu' => 'main']);

        // USSD messages should be short; truncate if needed
        if (strlen($response) > 160) {
            $response = substr($response, 0, 157) . '...';
        }

        return "END " . substr($response, 4); // remove CON prefix added by service
    }
}
