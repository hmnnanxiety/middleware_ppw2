<!DOCTYPE html>
<html>
<head>
    <title>Welcome Email</title>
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            background: #f9f9f9;
            padding: 30px;
            border: 1px solid #ddd;
            border-radius: 0 0 10px 10px;
        }
        .info-box {
            background: white;
            padding: 15px;
            margin: 20px 0;
            border-left: 4px solid #667eea;
            border-radius: 5px;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            color: #777;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Selamat Datang!</h1>
    </div>
    
    <div class="content">
        <h2>Halo, {{ $user->name }}!</h2>
        
        <p>Terima kasih telah mendaftar di <strong>{{ config('app.name') }}</strong>. Akun Anda telah berhasil dibuat!</p>
        
        <div class="info-box">
            <h3>Informasi Akun Anda:</h3>
            <table style="width: 100%;">
                <tr>
                    <td><strong>Nama:</strong></td>
                    <td>{{ $user->name }}</td>
                </tr>
                <tr>
                    <td><strong>Email:</strong></td>
                    <td>{{ $user->email }}</td>
                </tr>
                <tr>
                    <td><strong>Role:</strong></td>
                    <td>{{ ucfirst($user->role) }}</td>
                </tr>
                <tr>
                    <td><strong>Tanggal Registrasi:</strong></td>
                    <td>{{ $user->created_at->format('d F Y, H:i') }}</td>
                </tr>
            </table>
        </div>
        
        <p>Anda sekarang dapat login dan mengakses semua fitur yang tersedia.</p>
        
        <p style="margin-top: 30px;">Salam hangat,<br><strong>Tim {{ config('app.name') }}</strong></p>
    </div>
    
    <div class="footer">
        <p>Email ini dikirim secara otomatis, mohon tidak membalas email ini.</p>
    </div>
</body>
</html>