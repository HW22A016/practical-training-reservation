<nav class="navbar navbar-expand-md bg-light" data-bs-theme="">
    <div class="container-fluid d-flex align-items-baseline">
        <a class="navbar-brand" href="{{ route('admin.dashboard') }}">実習予約アプリ</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar" aria-controls="navbar" aria-expanded="false" aria-label="ナビゲーションの切替">
        <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbar">
            <ul class="navbar-nav me-auto mb-2 mb-md-0">
                <li class="nav-item ms-3">
                    <a class="nav-link" href="{{ route('admin.dashboard') }}">管理者画面</a>
                </li>
                <li class="nav-item ms-3">
                    <a class="nav-link" href="{{ route('admin.create') }}">実習登録</a>
                </li>
                <li class="nav-item ms-3">
                    <a class="nav-link" href="{{ route('admin.allCalendar') }}">カレンダー</a>
                </li>
                <li class="nav-item ms-3">
                    <a class="nav-link" href="{{ route('admin.index') }}">実習一覧</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>