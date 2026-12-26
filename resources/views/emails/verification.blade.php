<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; background-color: #f8fafc; padding: 20px; }
        .container { max-width: 500px; margin: 0 auto; background: #ffffff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .code { font-size: 32px; font-weight: bold; color: #4f46e5; letter-spacing: 8px; text-align: center; margin: 20px 0; padding: 15px; background: #eef2ff; border-radius: 8px; }
        .footer { margin-top: 30px; font-size: 12px; color: #94a3b8; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <h2 style="text-align: center; color: #1e293b;">Verifikasi Akun Storan</h2>
        <p style="color: #475569; text-align: center;">Gunakan kode di bawah ini untuk memverifikasi alamat email Anda:</p>
        
        <div class="code">{{ $code }}</div>
        
        <p style="color: #475569; text-align: center; font-size: 14px;">Kode ini hanya berlaku untuk satu kali penggunaan. Jangan berikan kode ini kepada siapapun.</p>
        
        <div class="footer">
            &copy; {{ date('Y') }} Secure Vault. All rights reserved.
        </div>
    </div>
</body>
</html>