<?php

namespace App\Http\Controllers;

use App\Models\PracticalTraining;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    public function index()
    {
        // "Y-m-d"で出力される
        $today = now()->toDateString();
        $practicalTrainings = PracticalTraining::query()->whereDate('application_start_date', '<=', $today)->whereDate('application_end_date', '>=', $today)->get();
        return view('guest.index', compact('practicalTrainings'));
    }

    public function calendar(PracticalTraining $practicalTraining)
    {
        return view('guest.calendar', compact('practicalTraining'));
    }
}
