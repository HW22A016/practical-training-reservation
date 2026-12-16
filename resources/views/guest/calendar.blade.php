<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>{{ $practicalTraining->title }}カレンダー</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
</head>

<body>
    <x-guest-navbar />
    <div class="d-flex align-items-center mt-1 mb-3">
         <h1 class="mb-0 ms-2">{{ $practicalTraining->title }}カレンダー</h1>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-light border ms-auto me-3">管理者</a>
    </div>
    <div>
        <div class="d-flex">
            <a href="{{ route('create', $practicalTraining) }}" class="btn btn-info border mx-auto mb-2">予約する</a>
        </div>

        <div id="calendar"></div>
    </div>

    <a href="{{ route('index') }}" class="btn btn-secondary border mt-3">戻る</a>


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
                    var message = arg.event.extendedProps.message ?? '';
                    var namesText = "";
                    var messageClass = "";
                    if(message === "満員")
                    {
                        messageClass = "text-warning";
                    }
                    else
                    {
                        var names = arg.event.extendedProps.names ?? [];
                        namesText = names.join('<br>');
                    }

                    return {
                        html: '<div class="text-center">' +
                            '<div>' + namesText + '</div>' +
                            '<div class="' + messageClass + '">' + message + '</div>' +
                            '</div>'
                    };
                }
            });
            calendar.render();
        });
    </script>
</body>
</html>