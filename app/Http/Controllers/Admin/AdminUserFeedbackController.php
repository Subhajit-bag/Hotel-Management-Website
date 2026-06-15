<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UserFeedback;

class AdminUserFeedbackController extends Controller
{
    public function index()
    {
        $feedbacks = UserFeedback::latest()->paginate(10);

        return view('admin.user-feedbacks', compact('feedbacks'));
    }
}
