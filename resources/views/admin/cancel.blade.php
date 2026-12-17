<!-- 参加するときに連続で何日も追加すると参加者の名前が一人分しか追加されないのでイベント全てが消えてしまうと思うから参加者を作成するときに名前も同じだけ作成する -->
<!-- あとバリデーションエラー吐いたときにチェックボックスのチェックが外れるからそれの修正 -->
<!-- イベントの削除もする -->

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>{{ $practicalTraining->title }}の参加者取り消し</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
</head>

<body>
    <x-admin-navbar />

    <div class="d-flex align-items-center mt-1 mb-5">
         <h1 class="mb-0 ms-2">{{ $practicalTraining->title }}の参加者取り消し</h1>
        <a href="{{ route('index') }}" class="btn btn-light border ms-auto me-3">ゲスト</a>
    </div>

    @if(empty($events))
        <h3 class="ms-2">まだ登録されていません</h3>

    @else
        <form action="{{ route('admin.participantDestroy', $practicalTraining) }}" method="POST">
            @csrf
            @method('DELETE')
            <div class="d-flex flex-wrap">
                @foreach($events as $practicalTrainingDates)
                    <div class="card d-flex flex-column text-center mx-2 mb-4">
                        <div class="mx-4 my-2">
                            <div class="mb-3">
                                <p class="mb-0">{{ \Carbon\Carbon::parse($practicalTrainingDates[0]->training_date)->format('Y年m月d日') }}</p>
                            </div>
                            <div>
                                <p class="mb-2">参加者</p>
                                @foreach($practicalTrainingDates as $practicalTrainingDate)
                                    @foreach($practicalTrainingDate->participants as $participant)
                                        <div class="d-flex justify-content-center align-items-center">
                                            <input type="checkbox" name="participants_id[]" style="width: 16px; height: 16px;" value="{{ $participant->id }}" @checked(in_array((string) $practicalTrainingDate->participant_id, old('participants_id', []), true))>
                                            <p class="ms-2 mb-0">{{ $participant->name }}</p>
                                        </div>
                                    @endforeach
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            @error('participants_id')
                <div class="text-danger mb-3">{{ $message }}</div>
            @enderror

            @error('participants_id.*')
                <div class="text-danger mb-3">{{ $message }}</div>
            @enderror
            <button type="submit" class="btn btn-danger" onclick='return confirm("参加者の参加を取り消ししますか?")'>削除</button>
        </form>
    @endif
</body>

</html>