<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalender Kegiatan</title>

    <!-- FullCalendar CSS -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">

    <!-- Custom CSS for FullCalendar -->
    <style>
        /* Membatasi ukuran teks event agar lebih kecil */
        .fc-event-title {
            font-size: 0.8em;
            white-space: normal;
            /* Membungkus teks agar tidak meluas keluar */
            line-height: 1.2;
            /* Mengatur tinggi baris agar teks rapi */
        }

        /* Menyempurnakan tampilan event box */
        .fc-daygrid-event {
            padding: 2px;
            /* Menambahkan sedikit padding */
        }

        /* Mengatur agar keterangan event tidak berlebihan */
        .fc-daygrid-event-dot {
            display: inline-block;
            /* Memastikan elemen titik event tetap tampil */
        }
    </style>

    <!-- FullCalendar JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/locales-all.min.js"></script>
</head>

<body>
    <!-- ##### Breadcrumb Area End ##### -->
    <div class="mag-breadcrumb py-3">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#"><i class="fa fa-home" aria-hidden="true"></i> Beranda</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Kalender</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!-- ##### About Us Area Start ##### -->
    <section class="about-us-area">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-xl-12">
                    <!-- About Us Content -->
                    <div class="about-us-content bg-white mb-30 p-30 box-shadow">
                        <div class="container">
                            <div class="section-heading">
                                <h2>Kalender Kegiatan</h2>
                            </div>
                            <div id="calendar"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');

            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                locale: 'id',
                events: <?php echo json_encode($datakalender, JSON_HEX_TAG); ?>,
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth'
                    //right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                eventColor: '#2AB08B'
            });

            calendar.render();
        });
    </script>
</body>

</html>