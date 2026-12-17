<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>{{ $practicalTraining->title }}の登録</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
</head>

<body>
    <x-guest-navbar />
    <div class="d-flex align-items-center mt-1 mb-5">
         <h1 class="mb-0 ms-2">{{ $practicalTraining->title }}の登録</h1>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-light border ms-auto me-3">管理者</a>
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

            <div class="d-flex flex-wrap">
                @foreach($free as $item)
                    <div class="card d-flex flex-column text-center mx-2 mb-4">
                        <div class="mx-4 my-2">
                            <div class="mb-3">
                                <input type="checkbox" name="dates[]" style="width: 20px; height: 20px;" value="{{ $item['date'] }}" @checked(in_array($item['date'], old('dates', []), true))>
                                <p class="mb-0">{{ \Carbon\Carbon::parse($item['date'])->format('Y年m月d日') }}</p>
                            </div>
                            <div>
                                <p class="mb-2">参加者</p>
                                @forelse($item['names'] as $name)
                                    <p class="mb-1">{{ $name }}</p>
                                @empty
                                    <p>登録者なし</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

             @error('dates')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary" onclick="this.disabled = true; this.form.submit();">登録</button>
    </form>

    <a href="{{ route('calendar', $practicalTraining) }}" class="btn btn-secondary border mt-3">戻る</a>
</body>

</html>