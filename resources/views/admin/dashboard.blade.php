<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>管理者画面</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
</head>

<body>
    <x-admin-navbar />
    <div class="d-flex align-items-center mt-1 mb-5">
         <h1 class="mb-0 ms-2">管理者画面</h1>
        <a href="{{ route('index') }}" class="btn btn-light border ms-auto me-3">ゲスト</a>
    </div>
    <div>
        <a href="{{ route('admin.create') }}" class="btn btn-light border mb-3">実習の登録</a>
    </div>

    <div>
        <a href="{{ route('admin.allCalendar') }}" class="btn btn-light border mb-3">カレンダー</a>
    </div>

    <div>
        <a href="{{ route('admin.index') }}" class="btn btn-light border mb-3">実習一覧</a>
    </div>
</body>

</html>