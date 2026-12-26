<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - moy gmail</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass-card {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        .input-premium {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .input-premium:focus {
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
        }
        .glow-bg {
            background: radial-gradient(circle at 50% 0%, rgba(99, 102, 241, 0.15) 0%, transparent 60%);
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        .animate-fade-in-up {
            animation: fadeInUp 0.6s ease-out forwards;
        }
        .animate-float {
            animation: float 3s ease-in-out infinite;
        }
        .option-card {
            transition: all 0.3s ease;
        }
        .option-card:hover {
            transform: translateY(-4px);
            border-color: rgba(99, 102, 241, 0.5);
        }
        .brand-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
    </style>
</head>
<body class="bg-slate-950 text-white min-h-screen flex items-center justify-center p-4 relative overflow-hidden">

    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[800px] h-[600px] glow-bg pointer-events-none"></div>
    <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-indigo-900/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="w-full max-w-2xl relative z-10 animate-fade-in-up">
        
        <!-- Brand Header -->
        <div class="text-center mb-8 animate-float">
            <div class="inline-flex items-center gap-3">
                <div class="w-12 h-12 brand-gradient rounded-xl flex items-center justify-center shadow-lg shadow-indigo-500/30">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <div class="text-left">
                    <h2 class="text-2xl font-bold bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text text-transparent">moy gmail</h2>
                    <p class="text-xs text-slate-500">Secure Account Manager</p>
                </div>
            </div>
        </div>

        <!-- Success Alert -->
        @if(session('success'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-sm flex items-center gap-3">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span>{{ session('success') }}</span>
        </div>
        @endif

        <!-- Error Alert dengan Countdown 3-2-1 -->
        @if(session('error'))
        <div id="error-alert" class="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/20 text-red-400 text-sm flex items-center gap-3 relative">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span class="flex-1">{{ session('error') }}</span>
            <span id="countdown-error" class="font-bold text-lg">3</span>
        </div>

        <script>
            let countdown = 3;
            const countdownElement = document.getElementById('countdown-error');
            const errorAlert = document.getElementById('error-alert');
            
            const interval = setInterval(() => {
                countdown--;
                if (countdown > 0) {
                    countdownElement.textContent = countdown;
                } else {
                    clearInterval(interval);
                    errorAlert.style.transition = 'opacity 0.5s';
                    errorAlert.style.opacity = '0';
                    setTimeout(() => errorAlert.remove(), 500);
                }
            }, 1000);
        </script>
        @endif

        <div class="glass-card rounded-2xl shadow-2xl shadow-black/40 p-8">
            
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-14 h-14 rounded-xl bg-indigo-500/10 border border-indigo-500/20 mb-4">
                    <svg class="w-7 h-7 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                    </svg>
                </div>
                <h1 class="text-2xl font-semibold tracking-tight text-white">Daftar Akun moy gmail</h1>
                <p class="text-slate-400 text-sm mt-2">Pilih metode pendaftaran yang Anda inginkan</p>
            </div>

            <!-- 2 Opsi Daftar -->
            <div class="grid md:grid-cols-2 gap-4 mb-6">
                
                <!-- Opsi 1: Daftar Manual -->
                <div class="option-card glass-card rounded-xl p-6 border border-slate-700/50 cursor-pointer" onclick="showManualForm()">
                    <div class="flex items-center justify-center w-12 h-12 rounded-lg bg-blue-500/10 border border-blue-500/20 mb-4 mx-auto">
                        <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-medium text-white text-center mb-2">Daftar Manual</h3>
                    <p class="text-slate-400 text-xs text-center">Gunakan email & password Anda sendiri</p>
                </div>

                <!-- Opsi 2: Daftar 1x Klik -->
                <div class="option-card glass-card rounded-xl p-6 border border-slate-700/50 cursor-pointer" onclick="showAutoGenerate()">
                    <div class="flex items-center justify-center w-12 h-12 rounded-lg bg-purple-500/10 border border-purple-500/20 mb-4 mx-auto">
                        <svg class="w-6 h-6 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-medium text-white text-center mb-2">Daftar 1x Klik</h3>
                    <p class="text-slate-400 text-xs text-center">Generate akun otomatis (cepat & aman)</p>
                </div>

            </div>

            <!-- Form Daftar Manual (Hidden by default) -->
            <div id="manual-form" class="hidden">
                <form action="{{ route('register.manual') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider mb-2">Email</label>
                        <input type="email" name="email" required
                            class="input-premium block w-full px-4 py-3 bg-slate-900/50 border border-slate-700/50 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500/50"
                            placeholder="nama@gmail.com">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider mb-2">Password</label>
                        <input type="password" name="password" required
                            class="input-premium block w-full px-4 py-3 bg-slate-900/50 border border-slate-700/50 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500/50"
                            placeholder="••••••••">
                    </div>
                    <button type="submit" class="w-full py-3 bg-blue-600 hover:bg-blue-500 text-white font-medium rounded-xl transition-all">
                        Daftar Sekarang
                    </button>
                </form>
            </div>

        </div>

        <!-- Login Link -->
        <div class="mt-6 text-center">
            <p class="text-slate-500 text-sm">
                Sudah punya akun? 
                <a href="{{ route('login') }}" class="text-indigo-400 hover:text-indigo-300 font-medium transition-colors">Login di sini</a>
            </p>
        </div>
    </div>

    <!-- Modal Konfirmasi 1x Klik -->
    <div id="modal-confirm" class="hidden fixed inset-0 bg-black/80 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="glass-card rounded-2xl p-8 max-w-md w-full animate-fade-in-up">
            <h3 class="text-xl font-semibold text-white mb-4">Konfirmasi Pendaftaran</h3>
            <p class="text-slate-300 mb-6">Apakah Anda yakin ingin mendaftar dengan akun yang di-generate otomatis?</p>
            <div class="flex gap-3">
                <button onclick="closeModal()" class="flex-1 py-3 bg-slate-700 hover:bg-slate-600 text-white rounded-xl transition-all">
                    Tidak
                </button>
                <button onclick="confirmGenerate()" class="flex-1 py-3 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl transition-all">
                    Ya, Lanjutkan
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Tampilkan Akun Generated -->
    <div id="modal-account" class="hidden fixed inset-0 bg-black/80 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="glass-card rounded-2xl p-8 max-w-md w-full animate-fade-in-up">
            <div class="text-center mb-6">
                <div class="inline-flex items-center justify-center w-14 h-14 rounded-xl bg-amber-500/10 border border-amber-500/20 mb-4">
                    <svg class="w-7 h-7 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-white mb-2">⚠️ PENTING: Simpan Data Ini!</h3>
                <p class="text-amber-400 text-sm font-medium">Jangan sampai hilang data akun ini</p>
            </div>

            <div class="space-y-4 mb-6">
                <div>
                    <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider mb-2">Email</label>
                    <div class="px-4 py-3 bg-slate-900/50 border border-slate-700/50 rounded-xl text-white font-mono text-sm" id="generated-email"></div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider mb-2">Password</label>
                    <div class="px-4 py-3 bg-slate-900/50 border border-slate-700/50 rounded-xl text-white font-mono text-sm" id="generated-password"></div>
                </div>
            </div>

            <button onclick="goToStore()" class="w-full py-3 bg-indigo-600 hover:bg-indigo-500 text-white font-medium rounded-xl transition-all flex items-center justify-center gap-2">
                <span>Siap, Lanjutkan</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </button>
        </div>
    </div>

    <script>
        function showManualForm() {
            document.getElementById('manual-form').classList.remove('hidden');
        }

        function showAutoGenerate() {
            document.getElementById('modal-confirm').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('modal-confirm').classList.add('hidden');
        }

        function confirmGenerate() {
            document.getElementById('modal-confirm').classList.add('hidden');
            
            fetch('{{ route("register.generate") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                // Simpan info akun ke session
                fetch('{{ route("save.new.account") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        email: data.email,
                        password: data.password
                    })
                }).then(() => {
                    document.getElementById('generated-email').textContent = data.email;
                    document.getElementById('generated-password').textContent = data.password;
                    document.getElementById('modal-account').classList.remove('hidden');
                });
            });
        }

        function goToStore() {
            // Redirect ke halaman sukses
            window.location.href = '{{ route("register.success") }}';
        }
    </script>
</body>
</html>