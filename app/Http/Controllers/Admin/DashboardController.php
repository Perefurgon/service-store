<?php

namespace App\Http\Controllers\Admin;

use App\Enums\FeedbackStatus;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Feedback;
use App\Models\Service;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'servicesCount' => Service::count(),
            'categoriesCount' => Category::count(),
            'usersCount' => User::count(),
            'newFeedbackCount' => Feedback::where('status', FeedbackStatus::New)->count(),
        ]);
    }
}
