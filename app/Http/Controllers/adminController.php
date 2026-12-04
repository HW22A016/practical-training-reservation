<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PracticalTraining;
use App\Http\Requests\StorePracticalTrainingRequest;

class adminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard');
    }

    public function create()
    {
        return view('admin.create');
    }

    public function store(StorePracticalTrainingRequest $request)
    {
        $validated = $request->validated();
        // dd($validated);
        PracticalTraining::create($validated);
        return redirect('/');
    }
}
