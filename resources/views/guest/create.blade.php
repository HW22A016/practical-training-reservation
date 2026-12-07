<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>{{ $practicalTraining->title }}の登録</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
</head>

<body>
    <div class="d-flex align-items-center mt-1 mb-5">
         <h1 class="ms-2">{{ $practicalTraining->title }}の登録</h1>
        <a href="{{ route('index') }}" class="btn btn-light border ms-auto me-3">ゲスト</a>
    </div>

    <form action="{{ route('store', $practicalTraining) }}" method="POST">
        @csrf
        <div class="mb-3">
            <div class="d-flex align-items-center gap-2 mb-3">
                <label for="name">名前:</label>
                <input type="text" id="name" name="name" style="min-width: 150px; width:50%;" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}">
            </div>

            @error('name')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror

            <div>
                @foreach($free as $item)
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <input type="checkbox" name="dates[]" value="{{ $item['date'] }}">
                        <p class="mb-0">{{ \Carbon\Carbon::parse($item['date'])->format('Y年m月d日') }}</p>
                    </div>
                    <div class="ms-5">
                        <p>参加者</p>
                        @forelse($item['names'] as $name)
                            <p>{{ $name }}</p>
                        @empty
                            <p>登録者なし</p>
                        @endforelse
                    </div>
                @endforeach
            </div>

             @error('dates')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">登録</button>
    </form>
</body>

</html>