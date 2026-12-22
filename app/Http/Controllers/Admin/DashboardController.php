<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'articles' => 8,
                'services' => 10,
                'doctors' => 6,
                'messages' => ContactMessage::count(),
                'today' => ContactMessage::whereDate('created_at', today())->count(),
            ],
            'recent' => ContactMessage::latest()->take(5)->get(),
        ]);
    }

    public function messages(): View
    {
        return view('admin.messages', [
            'messages' => ContactMessage::latest()->paginate(10),
        ]);
    }
}
