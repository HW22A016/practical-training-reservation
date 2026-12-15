<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>実習一覧</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
</head>

<body>
    <x-guest-navbar />

    <div class="d-flex align-items-center mt-1 mb-5">
         <h1 class="mb-0 ms-2">実習一覧</h1>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-light border ms-auto me-3">管理者</a>
    </div>

    <div class="d-flex justify-content-center mb-3">
        <form method="GET" action="{{ route('index') }}">
            <select name="sort" class="form-select w-auto" onchange="this.form.submit()">
                <option value="desc" @selected(($sort ?? 'desc') === 'desc')>新しい順</option>
                <option value="asc" @selected(($sort ?? '') === 'asc')>古い順</option>
                <option value="deadline" @selected(($sort ?? '') === 'deadline')>期限順</option>
            </select>
        </form>
    </div>

    @forelse($practicalTrainings as $practicalTraining)
        <div class="d-flex justify-content-center mb-3">
            <a href="{{ route('calendar', $practicalTraining) }}" class="card text-center text-decoration-none" style="width:20rem;">
                <div class="card-body">
                    <h5 class="card-title">{{ $practicalTraining->title }}</h5>
                    <p class="card-text mb-0">募集期間</p>
                    <p class="card-text">{{ $practicalTraining->application_start_date?->format('Y年m月d日') }} ~ {{ $practicalTraining->application_end_date?->format('Y年m月d日') }}まで</p>
                    <p class="card-text mb-0">実習日</p>
                    <p class="card-text">{{ $practicalTraining->practical_trainings_start_date?->format('Y年m月d日') }} ~ {{ $practicalTraining->practical_trainings_end_date?->format('Y年m月d日') }}まで</p>
                </div>
            </a>
        </div>
    @empty
        <div class="text-center">
            <p>現在予約できる実習はありません。</p>
        </div>
    @endforelse
</body>
</html>