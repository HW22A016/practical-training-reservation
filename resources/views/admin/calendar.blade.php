<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>カレンダー</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
</head>

<body>
    <x-admin-navbar />
    <div class="d-flex align-items-center mt-1 mb-3">
        <h1 class="mb-0 ms-2">{{ $practicalTraining->title }}カレンダー</h1>
        <a href="{{ route('index') }}" class="btn btn-light border ms-auto me-3">ゲスト</a>
    </div>
    <div>
        <div id="calendar"></div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js'></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                locale: 'ja',
                initialView: 'dayGridMonth',
                events: @json($events),

                eventContent: function(arg)
                {
                    var title = arg.event.extendedProps.title ?? [];
                    var names = arg.event.extendedProps.names ?? [];
                    var namesText = names.join('<br>');

                    return {
                        html: '<div class="text-center">' +
                            '<div>' + title + '</div>' +
                            '<div>' + namesText + '</div>' +
                            '</div>'
                    };
                }
            });
            calendar.render();
        });
    </script>
</body>
</html>