<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PracticalTraining;
use App\Models\Participant;
use App\Models\PracticalTrainingDate;
use App\Http\Requests\StorePracticalTrainingRequest;
use App\Http\Requests\DestroyParticipantRequest;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use DateTime;
use DateTimeImmutable;
use Illuminate\Support\Facades\DB;

class adminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard');
    }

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

        return view('admin.index', compact('practicalTrainings', 'sort'));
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

    public function practicalTrainingDestroy(PracticalTraining $practicalTraining)
    {
        $practicalTraining->delete();

        return redirect()->route('admin.index');
    }

    public function edit(PracticalTraining $practicalTraining)
    {
        return view('admin.edit', compact('practicalTraining'));
    }

    public function update(PracticalTraining $practicalTraining, StorePracticalTrainingRequest $request)
    {
        $validated = $request->validated();

        // 人数が超える日付を取得
        $overParticipantList = $this->findOverParticipant($practicalTraining, $validated['number_of_participants']);

        // 予約人数が超える日がある時エラーメッセージを返す
        if(!empty($overParticipantList))
        {
            $overParticipantText = $this->formatJapaneseDates($overParticipantList);
            return back()
                ->withInput()   // 入力データを保持したまま戻す
                ->withErrors([
                    'number_of_participants' => "{$overParticipantText}の予約人数が超えるため、変更できません",
                ]);
        }

        
        // 編集後の実習開始日と最終日を取得
        $startDate = Carbon::parse($validated['practical_trainings_start_date'])->toDateString();
        $endDate = Carbon::parse($validated['practical_trainings_end_date'])->toDateString();

        $outsideReservedDateList = $this->findOutsideReservedDates($practicalTraining, $startDate, $endDate);

        if(!empty($outsideReservedDateList))
        {
            $outsideReservedDateText = $this->formatJapaneseDates($outsideReservedDateList);

            $errorMessage = [];

            // エラー時の入力ボックスに出る!マークを片方ずつ判定
            if(new DateTime(array_first($outsideReservedDateList)) < new DateTime($startDate))
            {
                $errorMessage['practical_trainings_start_date'] = "{$outsideReservedDateText}に予約が入っているため、変更できません。";
            }

            if(new DateTime($endDate) < new DateTime(array_last($outsideReservedDateList)))
            {
                $errorMessage['practical_trainings_end_date'] = "{$outsideReservedDateText}に予約が入っているため、変更できません。";
            }
            
            return back()
                ->withInput()   // 入力データを保持したまま戻す
                ->withErrors($errorMessage);
        }

        $practicalTraining->update($validated);
        
        return redirect()->route('admin.index');
    }

    // 人数を超える日付を配列で返す
    private function findOverParticipant(PracticalTraining $practicalTraining, int $maxParticipant): array
    {
        // 日付ごとの配列を作成
        $groupedDates = $practicalTraining->PracticalTrainingDate->groupBy(function ($item) {
            return Carbon::parse($item->training_date)->format('Y-m-d');
        });

        $overParticipantList = [];

        // 人数が超える日付を取得
        foreach($groupedDates as $date)
        {
            // 日付の取得
            $dateStr = $date[0]->training_date->format('Y-m-d');

            $numParticipantsDay = count($date->first()->participants);

            if($maxParticipant < $numParticipantsDay)
            {
                $overParticipantList[] = $dateStr;
            }
        }

        sort($overParticipantList);

        return $overParticipantList;
    }

    private function findOutsideReservedDates(PracticalTraining $practicalTraining, string $startDate, string $endDate): array
    {
        // 編集後の期間範囲外の予約を取得
        $outsideReservedRecords = $practicalTraining->PracticalTrainingDate()
        ->where(function ($query) use ($startDate, $endDate)
        {
            $query->whereDate('training_date', '<', $startDate)->orWhereDate('training_date', '>', $endDate);
        })
        ->orderBy('training_date')
        ->get();
        
        // 日付ごとの配列を作成
        $groupedDates = $outsideReservedRecords->groupBy(function ($item) {
            return Carbon::parse($item->training_date)->format('Y-m-d');
        });

        $outsideReservedDateList = [];

        // 範囲外の予約があれば
        foreach($groupedDates as $date)
        {
            // 日付の取得
            $dateStr = $date[0]->training_date->format('Y-m-d');

            $outsideReservedDateList[] = $dateStr;
        }

        sort($outsideReservedDateList);

        return $outsideReservedDateList;
    }

    // Y-m-d形式からY年m月d日形式に変更する
    private function formatJapaneseDates(array $dates): string
    {
        $formattedDateList = array_map(fn($date) => (new DateTimeImmutable($date))->format('Y年m月d日'), $dates);
        $formattedDateText = join(', ', $formattedDateList);

        return $formattedDateText;
    }

    public function cancel(PracticalTraining $practicalTraining)
    {
        $practicalTraining->load('PracticalTrainingDate.participants');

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
            $record = $groupedDates->get($dateStr, collect());

            if($record->isEmpty())
            {
                continue;
            }

            $events[] = $record;
        }
        
        return view('admin.cancel', compact('practicalTraining', 'events'));
    }

    public function participantDestroy(DestroyParticipantRequest $request)
    {
        $validated = $request->validated();
        $participantIds = $validated['participants_id'];
        DB::transaction(function () use ($participantIds)
        {
            foreach($participantIds as $id)
            {
                $participant = Participant::find($id);
                
                $participant->delete();

                $practicalTrainingDate_id = $participant->practical_training_dates_id;
                if(!Participant::where('practical_training_dates_id', $practicalTrainingDate_id)->exists())
                {
                    PracticalTrainingDate::find($practicalTrainingDate_id)->delete();
                }
            }
        });

        return back();
    }

    public function allCalendar()
    {
        $practicalTrainingDate = PracticalTrainingDate::with(['practicalTraining', 'participants'])->orderBy('training_date')->get();

        // 日付ごとの配列を作成
        $groupedDates = $practicalTrainingDate->groupBy(function ($data) {
            return Carbon::parse($data->training_date)->format('Y-m-d');
        });

        // 日付の配列の中身を実習ごとに配列を分ける
        $groupedDateAndPracticalTraining = $groupedDates->map(function ($data) {
            return $data->groupBy('practical_training_id')->sortKeys();
        });

        $events = [];
        $backgroundColorList = ['#ffcabf', '#ffff80', '#d8f255', '#bfe4ff', '#ffca80', '#77d9a8', '#c9ace6'];
        $backgroundColorNumber = 0;

        // 日付ごとに分かれた配列
        foreach($groupedDateAndPracticalTraining as $dateStr => $date)
        {
            // 実習ごとに分かれた配列
            foreach($date as $practicalTrainings)
            {
                // 実習ごとの参加者の名前を取得
                $names = $practicalTrainings->flatMap(fn ($item) => $item->participants)->pluck('name')->values()->all();

                $events[] = [
                    'start' => $dateStr,
                    'backgroundColor' => $backgroundColorList[$backgroundColorNumber],
                    'textColor' => '#000',
                    'extendedProps' => [
                        'title' => $practicalTrainings[0]->practicalTraining->title,
                        'names' => $names,
                    ],
                ];
                $backgroundColorNumber++;
                $backgroundColorNumber %= 7;
            }
        }
        return view('admin.allCalendar', compact('events'));
    }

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

        foreach($period as $date)
        {
            $dateStr = $date->format('Y-m-d');

            // groupedDatesから指定した日付のデータを取り出す
            $practicalTrainingDate = $groupedDates->get($dateStr)?->first();

            $names = $practicalTrainingDate? $practicalTrainingDate->participants->pluck('name')->values()->all() : [];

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
