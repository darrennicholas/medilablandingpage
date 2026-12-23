<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $startInput = trim((string) $request->query('start', ''));
        $endInput = trim((string) $request->query('end', ''));

        $start = $this->parseDate($startInput);
        $end = $this->parseDate($endInput);

        if ($start && $end && $start->gt($end)) {
            [$start, $end] = [$end, $start];
        }

        $messagesQuery = ContactMessage::query();
        $usersQuery = User::query();

        if ($start && $end) {
            $messagesQuery->whereBetween('created_at', [$start->copy()->startOfDay(), $end->copy()->endOfDay()]);
            $usersQuery->whereBetween('created_at', [$start->copy()->startOfDay(), $end->copy()->endOfDay()]);
        } elseif ($start) {
            $messagesQuery->where('created_at', '>=', $start->copy()->startOfDay());
            $usersQuery->where('created_at', '>=', $start->copy()->startOfDay());
        } elseif ($end) {
            $messagesQuery->where('created_at', '<=', $end->copy()->endOfDay());
            $usersQuery->where('created_at', '<=', $end->copy()->endOfDay());
        }

        $messages = (clone $messagesQuery)->count();
        $messagesToday = (clone $messagesQuery)->whereDate('created_at', today())->count();

        $activities = $messages + (clone $usersQuery)->count();
        $activitiesToday = $messagesToday + (clone $usersQuery)->whereDate('created_at', today())->count();

        return view('admin.dashboard', [
            'stats' => [
                'services' => 10,
                'services_publish' => 10,
                'services_draft' => 0,
                'doctors' => 6,
                'doctors_publish' => 6,
                'doctors_draft' => 0,
                'branches' => 2,
                'branches_publish' => 2,
                'branches_draft' => 0,
                'articles' => 8,
                'articles_publish' => 8,
                'articles_draft' => 0,
                'messages' => $messages,
                'messages_today' => $messagesToday,
                'activities' => $activities,
                'activities_today' => $activitiesToday,
            ],
            'periodStart' => $startInput,
            'periodEnd' => $endInput,
        ]);
    }

    public function messages(): View
    {
        return view('admin.messages', [
            'messages' => ContactMessage::latest()->paginate(10),
        ]);
    }

    private function parseDate(string $value): ?Carbon
    {
        if (! preg_match('/^\d{2}\/\d{2}\/\d{2}$/', $value)) {
            return null;
        }

        try {
            $date = Carbon::createFromFormat('!d/m/y', $value);
        } catch (\Throwable) {
            return null;
        }

        return $date && $date->format('d/m/y') === $value ? $date : null;
    }
}
