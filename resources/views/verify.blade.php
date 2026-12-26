<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Email - Secure Vault</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass-card {
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }
        .input-premium {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .input-premium:focus {
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.3);
            border-color: rgba(99, 102, 241, 0.6);
        }
        .glow-bg {
            background: radial-gradient(circle at 50% 0%, rgba(99, 102, 241, 0.2) 0%, transparent 60%);
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 20px rgba(99, 102, 241, 0.3); }
            50% { box-shadow: 0 0 40px rgba(99, 102, 241, 0.5); }
        }
        .animate-fade-in-up {
            animation: fadeInUp 0.7s ease-out forwards;
        }
        .pulse-glow {
            animation: pulse-glow 2s ease-in-out infinite;
        }
        .gradient-border {
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.3), rgba(168, 85, 247, 0.3));
            padding: 2px;
            border-radius: 16px;
        }
        .gradient-border-inner {
            background: rgba(15, 23, 42, 0.9);
            border-radius: 14px;
        }
    </style>
</head>
<body class="bg-slate-950 text-white min-h-screen flex items-center justify-center p-4 relative overflow-hidden">

    <!-- Background Effects -->
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[900px] h-[700px] glow-bg pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 w-[600px] h-[600px] bg-purple-900/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute top-1/2 right-0 w-[400px] h-[400px] bg-indigo-900/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="w-full max-w-md relative z-10 animate-fade-in-up">
        
        <!-- Success Alert -->
        @if(session('success'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-sm flex items-center gap-3 backdrop-blur-sm">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span>{{ session('success') }}</span>
        </div>
        @endif

        <!-- Main Card with Gradient Border -->
        <div class="gradient-border">
            <div class="gradient-border-inner p-8 text-center">
                
                <!-- Icon -->
                <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-gradient-to-br from-indigo-500/20 to-purple-500/20 border border-indigo-500/30 mb-6 mx-auto pulse-glow">
                    <svg class="w-10 h-10 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                </div>

                <!-- Title -->
                <h1 class="text-3xl font-bold text-white mb-3 bg-gradient-to-r from-white to-slate-400 bg-clip-text text-transparent">Verifikasi Email</h1>
                <p class="text-slate-400 text-sm mb-2">Kami telah mengirimkan kode 6 digit ke</p>
                <p class="text-indigo-400 font-semibold text-base mb-4">{{ session('pending_email') }}</p>

                <!-- Panduan Cek Spam -->
                <div class="mb-6 p-3 rounded-lg bg-slate-800/30 border border-slate-700/30">
                    <div class="flex items-start gap-2 text-left">
                        <svg class="w-4 h-4 text-amber-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p class="text-xs text-slate-400">
                            <span class="text-slate-300 font-medium">Email tidak masuk?</span> Cek folder Spam atau Promosi di inbox Anda.
                        </p>
                    </div>
                </div>

                <!-- Error Alert -->
                @if($errors->has('code'))
                <div class="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/30 text-red-400 text-sm flex items-center gap-3">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>{{ $errors->first('code') }}</span>
                </div>
                @endif

                <!-- Form -->
                <form action="{{ route('verify.process') }}" method="POST" class="space-y-6">
                    @csrf
                    <div>
                        <input type="text" name="code" id="code" maxlength="6" required
                            class="input-premium block w-full text-center text-4xl font-bold tracking-[0.6em] px-4 py-5 bg-slate-900/60 border-2 border-slate-700/50 rounded-2xl text-white placeholder-slate-600 focus:outline-none"
                            placeholder="000000"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                    </div>

                    <button type="submit" class="w-full py-4 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white font-semibold rounded-2xl shadow-lg shadow-indigo-500/30 transition-all transform hover:scale-[1.02] active:scale-[0.98]">
                        Verifikasi & Lanjutkan
                    </button>
                </form>

                <!-- Resend Code Section -->
                <div class="mt-8 pt-6 border-t border-slate-800/50">
                    <p class="text-slate-500 text-sm mb-3">Tidak menerima kode?</p>
                    <button id="resend-btn" onclick="resendCode()" class="text-indigo-400 hover:text-indigo-300 font-medium text-sm transition-colors disabled:text-slate-600 disabled:cursor-not-allowed">
                        Kirim Ulang Kode
                    </button>
                    <span id="countdown" class="hidden ml-2 text-slate-500 text-sm"></span>
                </div>

                <!-- Back Button -->
                <div class="mt-6">
                    <a href="{{ route('register') }}" class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-slate-300 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Kembali ke halaman daftar
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        let countdownInterval;
        let countdownSeconds = 0;

        // Auto-focus ke input kode
        document.getElementById('code').focus();

        function resendCode() {
            const btn = document.getElementById('resend-btn');
            const countdown = document.getElementById('countdown');
            
            // Disable button
            btn.disabled = true;
            
            // Fetch resend code
            fetch('{{ route("verify.resend") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Start countdown 30 detik
                    countdownSeconds = 30;
                    countdown.classList.remove('hidden');
                    countdown.textContent = `(${countdownSeconds}s)`;
                    
                    countdownInterval = setInterval(() => {
                        countdownSeconds--;
                        countdown.textContent = `(${countdownSeconds}s)`;
                        
                        if (countdownSeconds <= 0) {
                            clearInterval(countdownInterval);
                            countdown.classList.add('hidden');
                            btn.disabled = false;
                        }
                    }, 1000);
                    
                    // Show success message
                    alert('Kode verifikasi baru telah dikirim ke email Anda!');
                }
            })
            .catch(error => {
                alert('Gagal mengirim ulang kode. Silakan coba lagi.');
                btn.disabled = false;
            });
        }
    </script>
</body>
</html>