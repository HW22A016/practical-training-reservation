<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>{{ $practicalTraining->title }}の編集</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
</head>

<body>
    <x-admin-navbar />
    <div class="d-flex align-items-center mt-1 mb-5">
         <h1 class="ms-2">{{ $practicalTraining->title }}の編集</h1>
        <a href="{{ route('index') }}" class="btn btn-light border ms-auto me-3">ゲスト</a>
    </div>

    <form id="practicalTrainingUpdate" action="{{ route('admin.update', $practicalTraining) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <div class="d-flex align-items-center gap-2">
                <label for="title">タイトル:</label>
                <input type="text" id="title" name="title" style="min-width: 150px; width:50%;" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $practicalTraining->title) }}">
            </div>

            @error('title')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <div class="d-flex align-items-center gap-2">
                <label for="number_of_participants">人数:</label>
                <input type="number"  id="number_of_participants" name="number_of_participants" style="min-width: 150px; width:50%;" class="form-control @error('number_of_participants') is-invalid @enderror" value="{{ old('number_of_participants', $practicalTraining->number_of_participants) }}">
            </div>

            @error('number_of_participants')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <div class="d-flex align-items-center gap-2">
                <label>募集期間:</label>
                <input type="date" name="application_start_date" style="min-width: 150px; width:25%;" class="form-control @error('application_start_date') is-invalid @enderror" value="{{ old('application_start_date', $practicalTraining->application_start_date?->format('Y-m-d')) }}">
                <span>～</span>
                <input type="date" name="application_end_date" style="min-width: 150px; width:25%;" class="form-control @error('application_end_date') is-invalid @enderror" value="{{ old('application_end_date', $practicalTraining->application_end_date?->format('Y-m-d')) }}">
                <span>まで</span>
            </div>

            @error('application_start_date')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror

            @error('application_end_date')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <div class="d-flex align-items-center gap-2">
                <label>実習期間:</label>
                <input type="date" name="practical_trainings_start_date" style="min-width: 150px; width:25%;" class="form-control @error('practical_trainings_start_date') is-invalid @enderror" value="{{ old('practical_trainings_start_date', $practicalTraining->practical_trainings_start_date?->format('Y-m-d')) }}">
                <span>～</span>
                <input type="date" name="practical_trainings_end_date" style="min-width: 150px; width:25%;" class="form-control @error('practical_trainings_end_date') is-invalid @enderror" value="{{ old('practical_trainings_end_date', $practicalTraining->practical_trainings_end_date?->format('Y-m-d')) }}">
                <span>まで</span>
            </div>

            <!-- @error('practical_trainings_start_date')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror

            @error('practical_trainings_end_date')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror -->

            @if($errors->has('practical_trainings_start_date') || $errors->has('practical_trainings_end_date'))
                <div class="text-danger mt-1">
                    {{ $errors->first('practical_trainings_start_date') ?: $errors->first('practical_trainings_end_date') }}
                </div>
            @endif
        </div>
    </form>

    <form id="practicalTrainingDelete" action="{{ route('admin.practicalTrainingDestroy', $practicalTraining) }}" method="POST">
        @csrf
        @method('delete')
    </form>
    
    <div>
        <button type="submit" form="practicalTrainingDelete" class="btn btn-danger" onclick='return confirm("{{ $practicalTraining->title }}を削除しますか?")'>削除</button>
        <button type="submit" form="practicalTrainingUpdate" class="btn btn-primary">更新</button>
    </div>

    <form action="{{ route('admin.practicalTrainingDestroy', $practicalTraining) }}" method="POST">
        @csrf
        @method('delete')

    </form>

</body>

</html>