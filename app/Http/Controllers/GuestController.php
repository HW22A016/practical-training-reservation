<?php

namespace App\Http\Controllers;

use App\Models\PracticalTraining;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    public function index()
    {
        $practicalTrainings = PracticalTraining::all();
        return view('guest.index', compact('practicalTrainings'));
    }
}
