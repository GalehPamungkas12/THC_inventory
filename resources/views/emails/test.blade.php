<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Notifikasi Peminjaman</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f7;
            padding: 20px;
            color: #333;
        }
        .card {
            background: #fff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0px 4px 6px rgba(0,0,0,0.1);
            max-width: 600px;
            margin: auto;
        }
        h2 {
            color: #28a745;
        }
        p {
            line-height: 1.6;
        }
        .footer {
            margin-top: 20px;
            font-size: 12px;
            color: #777;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="card">
        <h2>Halo!</h2>
        <p>{{ $messageContent }}</p>

        <p>Salam hangat,<br>
        <strong>E-Inventory</strong></p>
    </div>

    <div class="footer">
        &copy; {{ date('Y') }} E-Inventory. Semua Hak Dilindungi.
    </div>
</body>
</html>
