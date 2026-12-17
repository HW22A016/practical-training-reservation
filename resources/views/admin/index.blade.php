<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>実習一覧</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
</head>

<body>
    <x-admin-navbar />
    <div class="d-flex align-items-center mt-1 mb-5">
         <h1 class="mb-0 ms-2">実習一覧</h1>
        <a href="{{ route('index') }}" class="btn btn-light border ms-auto me-3">ゲスト</a>
    </div>

    <div class="d-flex justify-content-center mb-3">
        <form method="GET" action="{{ route('admin.index') }}">
            <select name="sort" class="form-select w-auto" onchange="this.form.submit()">
                <option value="desc" @selected(($sort ?? 'desc') === 'desc')>新しい順</option>
                <option value="asc" @selected(($sort ?? '') === 'asc')>古い順</option>
                <option value="deadline" @selected(($sort ?? '') === 'deadline')>期限順</option>
            </select>
        </form>
    </div>

    @forelse($practicalTrainings as $practicalTraining)
        <div class="d-flex justify-content-center mb-3">
            <div class="card text-center" style="width:20rem;">
                <div class="card-body">
                    <h5 class="card-title">{{ $practicalTraining->title }}</h5>
                    <p class="card-text mb-0">募集期間</p>
                    <p class="card-text">{{ $practicalTraining->application_start_date?->format('Y年m月d日') }} ~ {{ $practicalTraining->application_end_date?->format('Y年m月d日') }}まで</p>
                    <p class="card-text mb-0">実習日</p>
                    <p class="card-text">{{ $practicalTraining->practical_trainings_start_date?->format('Y年m月d日') }} ~ {{ $practicalTraining->practical_trainings_end_date?->format('Y年m月d日') }}まで</p>
                    <a href="{{ route('admin.calendar', $practicalTraining) }}" class="btn btn-light border">カレンダー</a>
                    <a href="{{ route('admin.edit', $practicalTraining) }}" class="btn btn-light border">編集</a>
                    <a href="{{ route('admin.cancel', $practicalTraining) }}" class="btn btn-light border">参加取り消し</a>
                </div>
            </div>
        </div>
    @empty
        <div class="text-center">
            <p>現在登録している実習はありません。</p>
        </div>
    @endforelse
</body>
</html>