<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();

        $nextAppointment = $user->appointments()
            ->where('scheduled_at', '>=', now())
            ->where('status', 'scheduled')
            ->orderBy('scheduled_at')
            ->first();

        $pendingReminders = $user->appointments()
            ->where('scheduled_at', '>=', now())
            ->where('scheduled_at', '<=', now()->addWeek())
            ->where('status', 'scheduled')
            ->count();

        $recentSymptoms = $user->symptoms()
            ->orderBy('occurred_at', 'desc')
            ->take(5)
            ->get();

        $recentConversations = $user->conversations()
            ->where('role', 'user')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $healthRecords = $user->healthRecords()
            ->orderBy('recorded_at', 'desc')
            ->take(5)
            ->get();

        $pregnancyWeek = $user->pregnancy_week ?? 0;
        $progressPercent = min(($pregnancyWeek / 40) * 100, 100);

        $healthStatus = $this->calculateHealthStatus($recentSymptoms);
        $riskStatus = $this->calculateRiskStatus($recentSymptoms);

        $tips = [
            'Stay hydrated! Drinking enough water during pregnancy helps maintain amniotic fluid levels and supports healthy digestion.',
            'Take your prenatal vitamins daily, especially folic acid, to support your baby\'s neural development.',
            'Get plenty of rest. Aim for 7-9 hours of sleep each night to support your changing body.',
            'Eat a balanced diet with plenty of fruits, vegetables, whole grains, and lean proteins.',
            'Attend all scheduled prenatal appointments to monitor your health and your baby\'s development.',
            'Practice gentle exercise like walking or prenatal yoga, if approved by your healthcare provider.',
        ];
        $dailyTip = $tips[now()->dayOfWeek % count($tips)];

        return view('home', compact(
            'user',
            'nextAppointment',
            'pendingReminders',
            'recentSymptoms',
            'recentConversations',
            'healthRecords',
            'pregnancyWeek',
            'progressPercent',
            'healthStatus',
            'riskStatus',
            'dailyTip'
        ));
    }

    private function calculateHealthStatus($symptoms)
    {
        if ($symptoms->isEmpty()) {
            return ['label' => 'Good', 'class' => 'text-success'];
        }

        $severeCount = $symptoms->where('severity', 'severe')->count();
        $moderateCount = $symptoms->where('severity', 'moderate')->count();

        if ($severeCount > 0) {
            return ['label' => 'Needs Attention', 'class' => 'text-danger'];
        }

        if ($moderateCount > 0) {
            return ['label' => 'Fair', 'class' => 'text-warning'];
        }

        return ['label' => 'Good', 'class' => 'text-success'];
    }

    private function calculateRiskStatus($symptoms)
    {
        $severeCount = $symptoms->where('severity', 'severe')->count();

        if ($severeCount > 0) {
            return ['label' => 'High Risk - Contact Doctor', 'class' => 'text-danger'];
        }

        return ['label' => 'Up to date', 'class' => 'text-success'];
    }
}
