<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\View\View;

class UserCmsController extends Controller
{
    private const MONTHS = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
        5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
        9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
    ];

    public static function formatDate(?string $value): string
    {
        if (! $value) {
            return '—';
        }
        try {
            $date = \Carbon\Carbon::parse($value);
        } catch (\Throwable $e) {
            return '—';
        }

        return sprintf('%02d %s %d', $date->day, self::MONTHS[(int) $date->month], $date->year);
    }

    public function index(): View
    {
        $users = User::query()->orderBy('id')->get()->map(function (User $user) {
            return [
                'id' => $user->id,
                'name' => (string) $user->name,
                'initial' => mb_strtoupper(mb_substr(trim((string) $user->name) !== '' ? (string) $user->name : 'A', 0, 1)),
                'email' => (string) $user->email,
                'role' => 'Administrator',
                'registered' => self::formatDate($user->created_at?->toDateTimeString()),
            ];
        });

        return view('admin.users', [
            'users' => $users,
            'total' => $users->count(),
        ]);
    }
}
