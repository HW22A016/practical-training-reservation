<?php

namespace App\Http\Controllers;

use App\Models\PracticalTraining;
use App\Models\Participant;
use App\Models\PracticalTrainingDate;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use App\Http\Requests\StoreparticipantsRequest;
use Illuminate\Support\Facades\DB;

class GuestController extends Controller
{
    public function index(Request $request)
    {
        // "Y-m-d"で出力される
        $today = now()->toDateString();

        // urlにsortがついていない時第二引数を初期値とする
        $sort = $request->query('sort', 'desc');

        $query = PracticalTraining::query()->whereDate('application_start_date', '<=', $today)->whereDate('application_end_date', '>=', $today);

        match($sort)
        {
            'desc' => $query->orderBy('created_at', 'desc'),
            'asc' => $query->orderBy('created_at', 'asc'),
            default => $query->orderBy('application_end_date', 'asc'),
        };

        $practicalTrainings = $query->orderBy('id', 'desc')->get();

        return view('guest.index', compact('practicalTrainings', 'sort'));
    }

    public function create(PracticalTraining $practicalTraining)
    {
        // 紐づく関連データを読み込む
        $practicalTraining->load('PracticalTrainingDate.participants');

        // 日付ごとの配列を作成
        $groupedDates = $practicalTraining->PracticalTrainingDate->groupBy(function ($item) {
            return Carbon::parse($item->training_date)->format('Y-m-d');
        });

        // 開始日～終了日までの期間の配列を作成
        $period = CarbonPeriod::create($practicalTraining->practical_trainings_start_date, $practicalTraining->practical_trainings_end_date);

        // 定員数を取得
        $limitPeople = $practicalTraining->number_of_participants;
        
        $free = [];

        foreach($period as $date)
        {
            $dateStr = $date->format('Y-m-d');

            // groupedDatesから指定した日付のデータを取り出す、なかったら空のコレクション
            $practicalTrainingDate = $groupedDates->get($dateStr)?->first();

            // 名前だけの配列を作成
            $names = $practicalTrainingDate? $practicalTrainingDate->participants->pluck('name')->values()->all() : [];

            $numPeople = count($names);

            if($numPeople < $limitPeople)
            {
                $free[] = [
                    'date' => $dateStr,
                    'names' => $names,
                ];
            }
        }

        return view('guest.create', compact('practicalTraining', 'free'));
    }

    public function store(PracticalTraining $practicalTraining, StoreparticipantsRequest $request)
    {
        $validated = $request->validated();

        DB::transaction(function () use ($practicalTraining, $validated) {
            foreach($validated['dates'] as $dateStr)
            {
                $practicalTrainingDate = PracticalTrainingDate::firstOrCreate([
                    'practical_training_id' => $practicalTraining->id,
                    'training_date' => $dateStr,
                ]);

                Participant::create([
                    'practical_training_dates_id' => $practicalTrainingDate->id,
                    'name' => $validated['name'],
                ]);
            }
        });

        return redirect()->route('calendar', $practicalTraining);
    }

    // ルートモデルバインディング
    // findOrFail($id)をLaravelが裏側で自動で行う
    public function calendar(PracticalTraining $practicalTraining)
    {
        // 紐づく関連データを読み込む
        $practicalTraining->load('PracticalTrainingDate.participants');

        // 日付ごとの配列を作成
        $groupedDates = $practicalTraining->PracticalTrainingDate->groupBy(function ($item) {
            return Carbon::parse($item->training_date)->format('Y-m-d');
        });

        // 開始日～終了日までの期間の配列を作成
        $period = CarbonPeriod::create($practicalTraining->practical_trainings_start_date, $practicalTraining->practical_trainings_end_date);
        $events = [];

        // 定員数を取得
        $limitPeople = $practicalTraining->number_of_participants;

        foreach($period as $date)
        {
            $dateStr = $date->format('Y-m-d');

            // groupedDatesから指定した日付のデータを取り出す
            $practicalTrainingDate = $groupedDates->get($dateStr)?->first();
            
            // 名前だけの配列を作成
            $names = $practicalTrainingDate? $practicalTrainingDate->participants->pluck('name')->values()->all() : [];

            $numPeople = count($names);

            $backgroundColor = null;
            $textColor = null;

            if($limitPeople <= $numPeople)
            {
                $backgroundColor = '#aaa';
                $textColor = '#f00';
                $message = "満員";
            }
            else
            {
                $remainingPeople = $limitPeople - $numPeople;
                $message = "残り" . $remainingPeople . "名";
            }            

            $events[] = [
                'start' => $dateStr,
                'backgroundColor' => $backgroundColor,
                'textColor' => $textColor,
                'extendedProps' => [
                    'names' => $names,
                    'message' => $message,
                ],
            ];
        }

        return view('guest.calendar', compact('practicalTraining', 'events'));
    }
}
