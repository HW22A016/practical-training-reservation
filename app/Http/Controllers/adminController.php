<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PracticalTraining;
use App\Models\PracticalTrainingDate;
use App\Http\Requests\StorePracticalTrainingRequest;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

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

    public function allCalendar()
    {
        $practicalTrainingDate = PracticalTrainingDate::with(['practicalTraining', 'participant'])->get();

        // 日付ごとの配列を作成
        $groupedDates = $practicalTrainingDate->groupBy(function ($data) {
            return Carbon::parse($data->training_date)->format('Y-m-d');
        });

        // 日付の配列の中身を実習ごとに配列を分ける
        $groupedDateAndPracticalTraining = $groupedDates->map(function ($data) {
            return $data->groupBy('practical_training_id');
        });

        $events = [];

        // 日付ごとに分かれた配列
        foreach($groupedDateAndPracticalTraining as $date)
        {
            // 実習ごとに分かれた配列
            foreach($date as $practicalTrainings)
            {
                // 日付の取得
                $dateStr = $practicalTrainings[0]->training_date->format('Y-m-d');

                // 実習ごとの参加者の名前を取得
                $names = $practicalTrainings->pluck('participant.name')->filter()->values()->all();

                $events[] = [
                    'title' => $practicalTrainings[0]->practicalTraining->title,
                    'start' => $dateStr,
                    'extendedProps' => [
                        'title' => $practicalTrainings[0]->practicalTraining->title,
                        'names' => $names,
                    ],
                ];
            }
        }
        return view('admin.allCalendar', compact('events'));
    }

    public function calendar(PracticalTraining $practicalTraining)
    {
        // 紐づく関連データを読み込む
        $practicalTraining->load('PracticalTrainingDate.participant');

        // 日付ごとの配列を作成
        $groupedDates = $practicalTraining->PracticalTrainingDate->groupBy(function ($item) {
            return Carbon::parse($item->training_date)->format('Y-m-d');
        });

        // 開始日～終了日までの期間の配列を作成
        $period = CarbonPeriod::create($practicalTraining->practical_trainings_start_date, $practicalTraining->practical_trainings_end_date);
        $events = [];

        foreach($period as $date)
        {
            $dateStr = $date->format('Y-m-d');

            // groupedDatesから指定した日付のデータを取り出す、なかったら空のコレクション
            $records = $groupedDates->get($dateStr, collect());

            $names = $records->pluck('participant.name')->values()->all();

            if(empty($names))
            {
                continue;
            }

            $events[] = [
                'start' => $dateStr,
                'extendedProps' => [
                    'names' => $names,
                ]
            ];
        }
        return view('admin.calendar', compact('practicalTraining', 'events'));
    }
}
