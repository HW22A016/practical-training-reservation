<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>実習一覧</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
</head>

<body>
   

    <div class="d-flex mb-5">
         <h1 class="ms-2">実習一覧</h1>
        <a href="{{ route('dashboard') }}" class="btn btn-light border ms-auto me-3">管理者</a>
    </div>

    @forelse($practicalTrainings as $practicalTraining)
        <div class="d-flex justify-content-center">
            <div class="card text-center" style="width:18rem;">
                <div class="card-body">
                    <h5 class="card-title">{{ $practicalTraining->title }}</h5>
                    <p class="card-text mb-0">募集期間: ~ まで</p>
                    <p class="card-text">実習日: ~ まで</p>
                </div>
            </div>
        </div>
    @empty
        <div class="text-center">
            <p>現在予約できる実習はありません。</p>
        </div>
    @endforelse
</body>
</html>