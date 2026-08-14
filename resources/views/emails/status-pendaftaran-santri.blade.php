<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemberitahuan Status Pendaftaran</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #f4f7f6;
            font-family: Arial, Helvetica, sans-serif;
            color: #1f2937;
        }
        .wrapper {
            max-width: 640px;
            margin: 0 auto;
            padding: 24px;
        }
        .card {
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(0,0,0,0.08);
        }
        .header {
            background: linear-gradient(135deg, #198754, #146c43);
            color: #ffffff;
            padding: 28px 24px;
            text-align: center;
        }
        .body {
            padding: 28px 24px;
        }
        .status {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 999px;
            background: #e8f5e9;
            color: #198754;
            font-weight: bold;
            margin: 16px 0;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 0.4px;
        }
        .button {
            display: inline-block;
            background: #198754;
            color: #ffffff !important;
            text-decoration: none;
            padding: 12px 18px;
            border-radius: 10px;
            font-weight: bold;
        }
        .footer {
            padding: 0 24px 24px;
            font-size: 12px;
            color: #6b7280;
        }
        .note {
            background: #f8fafc;
            border-left: 4px solid #198754;
            padding: 14px 16px;
            border-radius: 10px;
            margin: 18px 0;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="card">
            <div class="header">
                <h2 style="margin:0 0 8px;">Pemberitahuan Pendaftaran Santri</h2>
                <p style="margin:0; opacity:0.92;">Ponpes Zaenul Huda Zen</p>
            </div>

            <div class="body">
                <p>Assalamualaikum, <strong>{{ $nama }}</strong>.</p>

                <div class="status">{{ $status }}</div>

                <p style="line-height:1.6; margin-top:0;">{{ $pesan }}</p>

                <div class="note">
                    Silakan login ke dashboard santri untuk melihat detail status terbaru dan langkah selanjutnya.
                </div>

                <p style="text-align:center; margin: 24px 0 8px;">
                    <a href="{{ $urlDashboard }}" class="button">Buka Dashboard Santri</a>
                </p>
            </div>

            <div class="footer">
                Email ini dikirim otomatis oleh sistem pendaftaran santri.
            </div>
        </div>
    </div>
</body>
</html>
