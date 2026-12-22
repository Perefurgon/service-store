<?php

namespace App\Http\Controllers\Admin;

use App\Enums\FeedbackStatus;
use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Обращения из формы обратной связи. */
class FeedbackController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->enum('status', FeedbackStatus::class);

        return view('admin.feedback', [
            'status' => $status,
            'statuses' => FeedbackStatus::cases(),
            'items' => Feedback::when($status, fn ($query) => $query->where('status', $status))
                ->latest()->orderByDesc('id')->paginate(20)->withQueryString(),
        ]);
    }

    public function update(Request $request, Feedback $feedback): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::enum(FeedbackStatus::class)]]);
        $feedback->status = $data['status'];
        $feedback->save();

        return back()->with('success', 'Статус обращения изменён');
    }
}
