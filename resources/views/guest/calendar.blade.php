<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>{{ $practicalTraining->title }}カレンダー</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
</head>

<body>
    <div>
        <h1>{{ $practicalTraining->title }}カレンダー</h1>
        <div class="d-flex">
            <a href="{{ route('create', $practicalTraining) }}" class="btn btn-info border mx-auto">予約する</a>
        </div>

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
                    var title = arg.event.title;
                    var message = arg.event.extendedProps.message ?? '';
                    if(message === "満員")
                    {
                        var names = [];
                    }
                    else
                    {
                        var names = arg.event.extendedProps.names ?? [];
                        var namesText = names.join('\n');
                    }

                    return {
                        html: '<div>' +
                            '<div>' + title + '</div>' +
                            '<div>' + namesText + '</div>' +
                            '<div>' + message + '</div>' +
                            '</div>'
                    };
                }
            });
            calendar.render();
        });
    </script>
</body>
</html>