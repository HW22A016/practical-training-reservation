<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PracticalTraining;
use App\Http\Requests\StorePracticalTrainingRequest;

class adminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    public function index()
    {
        $practicalTrainings = PracticalTraining::all();
        return view('admin.index', compact('practicalTrainings'));
    }

    public function create()
    {
        return view('admin.create');
    }

    public function store(StorePracticalTrainingRequest $request)
    {
        $validated = $request->validated();
        PracticalTraining::create($validated);
        return redirect('/');
    }

    public function calendar()
    {
        return view('admin.calendar');
    }
}
