<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Perjalanan Dinas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .content {
            background-color: #fff;
            padding: 20px;
            border: 1px solid #dee2e6;
            border-radius: 8px;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }

        .info-table td {
            padding: 8px;
            border-bottom: 1px solid #eee;
        }

        .info-table td:first-child {
            font-weight: bold;
            width: 30%;
        }

        .attachments {
            background-color: #e3f2fd;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
        }

        .attachment-item {
            display: flex;
            align-items: center;
            margin: 5px 0;
            padding: 5px;
        }

        .attachment-icon {
            margin-right: 10px;
            color: #1976d2;
        }

        .footer {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>

<body>
    <div class="header">
        <h2 style="margin: 0; color: #1976d2;">Laporan Perjalanan Dinas</h2>
        <p style="margin: 5px 0 0 0; color: #666;">Sistem Manajemen Perjalanan Dinas</p>
    </div>
    <div class="content">
        <p>Yang Terhormat,</p>
        <p>Dengan ini kami sampaikan laporan perjalanan dinas dengan detail sebagai berikut:</p>

        @if ($customMessage)
            <div
                style="background-color: #fff3cd; padding: 15px; border-radius: 8px; margin: 15px 0; border-left: 4px solid #ffc107;">
                <p style="margin: 0;"><strong>Pesan Khusus:</strong></p>
                <p style="margin: 5px 0 0 0;">{{ $customMessage }}</p>
            </div>
        @endif


        <table class="info-table">
            <tr>
                <td>Nama Pegawai</td>
                <td>: {{ $application->user->name }}</td>
            </tr>
            @if ($application->user->nip)
                <tr>
                    <td>NIP</td>
                    <td>: {{ $application->user->nip }}</td>
                </tr>
            @endif
            <tr>
                <td>Unit Kerja</td>
                <td>: {{ $application->unit_kerja }}</td>
            </tr>
            @if ($application->sppd)
                <tr>
                    <td>Kegiatan</td>
                    <td>: {{ $application->sppd->kegiatan->name ?? 'Tidak tersedia' }}</td>
                </tr>
                <tr>
                    <td>Tanggal Berangkat</td>
                    <td>: {{ \Carbon\Carbon::parse($application->sppd->start_date)->format('d F Y') }}</td>
                </tr>
                <tr>
                    <td>Tanggal Kembali</td>
                    <td>: {{ \Carbon\Carbon::parse($application->sppd->end_date)->format('d F Y') }}</td>
                </tr>
                <tr>
                    <td>Durasi</td>
                    <td>:
                        {{ \Carbon\Carbon::parse($application->sppd->start_date)->diffInDays(\Carbon\Carbon::parse($application->sppd->end_date)) + 1 }}
                        hari</td>
                </tr>
            @endif
            <tr>
                <td>Tanggal Dibuat</td>
                <td>: {{ $application->created_at->format('d F Y, H:i') }} WIB</td>
            </tr>
        </table>
        @if ($application->sppd && $application->sppd->kegiatan && $application->sppd->kegiatan->description)
            <div style="margin: 20px 0;"> <strong>Deskripsi Kegiatan:</strong>
                <p
                    style="background-color: #f8f9fa; padding: 10px; border-radius: 4px; margin: 5px 0; font-style: italic;">
                    {{ $application->sppd->kegiatan->description }} </p>
            </div>
        @endif
        <div class="attachments">
            <h4 style="margin-top: 0; color: #1976d2;">📎 Dokumen Terlampir:</h4>
            @if ($application->sp_path)
                <div class="attachment-item"> <span class="attachment-icon">📋</span>
                    <div> <strong>SP (Surat Perintah)</strong> <br><small style="color: #666;">File:
                            {{ $application->sp_path }}</small> </div>
                </div>
                @endif @if ($application->sppd && $application->sppd->sppd_path)
                    <div class="attachment-item"> <span class="attachment-icon">📄</span>
                        <div> <strong>SPPD (Surat Perintah Perjalanan Dinas)</strong> <br><small
                                style="color: #666;">File: {{ $application->sppd->sppd_path }}</small> </div>
                    </div>
                    @endif @if (!$application->sp_path && (!$application->sppd || !$application->sppd->sppd_path))
                        <p style="color: #666; font-style: italic; margin: 0;">Tidak ada dokumen terlampir untuk
                            surat pernyataan ini.</p>
                    @endif
        </div>
        <p>Demikian laporan perjalanan dinas ini kami sampaikan. Apabila ada pertanyaan atau memerlukan informasi
            lebih lanjut, silakan menghubungi kami.</p>
        <p>Terima kasih atas perhatiannya.</p>
        <div style="margin-top: 30px;">
            <p><strong>Hormat kami,</strong></p>
            <p style="margin-top: 20px;"> <strong>{{ $application->user->name }}</strong><br>
                {{ $application->user->position ?? 'Pegawai' }}<br> {{ $application->user->department ?? '' }}
            </p>
        </div>
    </div>
    <div class="footer">
        <p>Email ini dikirim secara otomatis dari Sistem Manajemen Perjalanan Dinas.</p>
        <p>Dikirim pada: {{ now()->format('d F Y, H:i') }} WIB</p>
        <p>Jangan membalas email ini karena dikirim dari alamat yang tidak dipantau.</p>
    </div>
</body>

</html>
