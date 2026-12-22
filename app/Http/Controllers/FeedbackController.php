<?php

namespace App\Http\Controllers;

use App\Http\Requests\FeedbackRequest;
use App\Models\Feedback;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** Форма обратной связи: доступна и гостям. */
class FeedbackController extends Controller
{
    public function create(): View
    {
        return view('feedback.create');
    }

    public function store(FeedbackRequest $request): RedirectResponse
    {
        $feedback = new Feedback($request->validated());
        $feedback->user()->associate($request->user());
        $feedback->save();

        return redirect()->route('feedback.create')
            ->with('success', 'Спасибо! Сообщение отправлено, мы ответим на указанный e-mail.');
    }
}
