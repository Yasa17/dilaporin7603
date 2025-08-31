<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Reminder Kegiatan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
        }

        .content {
            padding: 20px 0;
        }

        .kegiatan-info {
            background-color: #e9ecef;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }

        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
            color: #6c757d;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>Reminder Kegiatan</h1>
        </div>

        <div class="content">
            <p>Halo <strong>{{ $user->name }}</strong>,</p>

            <p>Ini adalah reminder untuk kegiatan yang akan datang:</p>

            <div class="kegiatan-info">
                <h3>{{ $kegiatan->name }}</h3>
                <p><strong>Tanggal Mulai:</strong> {{ $kegiatan->start_date }}</p>
                <p><strong>Tanggal Selesai:</strong> {{ $kegiatan->end_date }}</p>

                @if (\Carbon\Carbon::parse($kegiatan->start_date)->isToday())
                    <p style="color: #dc3545; font-weight: bold;">🔔 Kegiatan dimulai HARI INI!</p>
                @elseif(\Carbon\Carbon::parse($kegiatan->start_date)->isTomorrow())
                    <p style="color: #fd7e14; font-weight: bold;">⏰ Kegiatan dimulai BESOK!</p>
                @else
                    <p style="color: #28a745;">📅 Kegiatan dimulai dalam
                        {{ \Carbon\Carbon::parse($kegiatan->start_date)->diffInDays(now()) }}
                        hari</p>
                @endif
            </div>

            <p>Pastikan Anda sudah mempersiapkan segala sesuatu yang diperlukan untuk kegiatan ini.</p>

            <p>Terima kasih!</p>
        </div>

        <div class="footer">
            <p><em>Email ini dikirim secara otomatis oleh sistem.</em></p>
        </div>
    </div>
</body>

</html>
