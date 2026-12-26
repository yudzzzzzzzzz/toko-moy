<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gmail</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans:wght@400;500;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Roboto', sans-serif; }
        .gmail-font { font-family: 'Google Sans', sans-serif; }
        .sidebar-item { transition: background 0.15s; }
        .sidebar-item:hover { background: #f1f3f4; }
        .sidebar-item.active { background: #fce8e6; color: #d93025; font-weight: 700; }
        .email-row { transition: box-shadow 0.15s; }
        .email-row:hover { box-shadow: inset 1px 0 0 #dadce0, inset -1px 0 0 #dadce0, 0 1px 2px 0 rgba(60,64,67,.3), 0 1px 3px 1px rgba(60,64,67,.15); z-index: 2; }
        .email-row.unread { background: #f2f6fc; }
        .email-row.unread .sender, .email-row.unread .subject { font-weight: 700; }
        @keyframes slideIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
        .animate-slide { animation: slideIn 0.2s ease-out; }
        @keyframes modalIn { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }
        .modal-animate { animation: modalIn 0.2s ease-out; }
        .link-reset { color: #1a73e8; font-weight: 600; cursor: pointer; }
        .link-reset:hover { text-decoration: underline; }
        .timer-badge { background: #fce8e6; color: #d93025; font-size: 11px; padding: 2px 8px; border-radius: 12px; font-weight: 500; }
    </style>
</head>
<body class="bg-white h-screen flex flex-col overflow-hidden">

    <!-- Header -->
    <header class="flex items-center px-4 py-2 border-b border-gray-200 bg-white flex-shrink-0">
        <div class="flex items-center gap-4">
            <button class="p-2 rounded-full hover:bg-gray-100">
                <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
            </button>
            <div class="flex items-center gap-2">
                <svg class="w-10 h-7" viewBox="0 0 40 30" fill="none">
                    <path d="M2 4h36a2 2 0 012 2v18a2 2 0 01-2 2H2a2 2 0 01-2-2V6a2 2 0 012-2z" fill="#fff"/>
                    <path d="M2 6l18 12L38 6" stroke="#ea4335" stroke-width="2" fill="none"/>
                    <path d="M2 6v18h36V6" stroke="#34a853" stroke-width="2" fill="none"/>
                </svg>
                <span class="gmail-font text-xl text-gray-600">Gmail</span>
            </div>
        </div>
        <div class="flex-1 max-w-2xl mx-8 hidden md:block">
            <div class="bg-[#f1f3f4] rounded-full px-5 py-3 flex items-center gap-3 hover:bg-[#e8eaed] transition-colors">
                <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                <input type="text" placeholder="Telusuri email" class="bg-transparent flex-1 outline-none text-sm gmail-font">
            </div>
        </div>
        <div class="w-9 h-9 rounded-full bg-purple-600 text-white flex items-center justify-center font-medium gmail-font cursor-pointer">U</div>
    </header>

    <div class="flex flex-1 overflow-hidden">
        <!-- Sidebar -->
        <aside class="w-64 py-3 pr-4 flex-shrink-0 hidden md:block">
            <button onclick="openCompose()" class="gmail-font bg-white hover:shadow-md text-gray-700 rounded-2xl px-6 py-4 flex items-center gap-4 shadow-sm mb-4 ml-2 transition-all border border-gray-200">
                <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                <span class="font-medium text-base">Tulis</span>
            </button>
            <nav class="space-y-0.5">
                <div class="sidebar-item active flex items-center gap-4 px-6 py-1.5 rounded-r-full cursor-pointer" onclick="showInbox()">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
                    <span class="flex-1 gmail-font text-sm">Inbox</span>
                    <span class="text-xs gmail-font" id="inbox-count">0</span>
                </div>
                <div class="sidebar-item flex items-center gap-4 px-6 py-1.5 rounded-r-full cursor-pointer" onclick="showEmpty('Berbintang')">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.539-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                    <span class="flex-1 gmail-font text-sm">Berbintang</span>
                </div>
                <div class="sidebar-item flex items-center gap-4 px-6 py-1.5 rounded-r-full cursor-pointer" onclick="showEmpty('Tertunda')">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="flex-1 gmail-font text-sm">Tertunda</span>
                </div>
                <div class="sidebar-item flex items-center gap-4 px-6 py-1.5 rounded-r-full cursor-pointer" onclick="showEmpty('Terkirim')">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                    <span class="flex-1 gmail-font text-sm">Terkirim</span>
                </div>
            </nav>
        </aside>

        <!-- Main -->
        <main class="flex-1 overflow-y-auto border-l border-gray-200 bg-white" id="main-content">
            <div id="inbox-view" class="divide-y divide-gray-100">
                <div id="email-list"></div>
            </div>

            <div id="email-detail" class="hidden p-6 md:p-8 max-w-3xl mx-auto">
                <div class="flex items-center gap-2 mb-6">
                    <button onclick="backToList()" class="p-2 rounded-full hover:bg-gray-100">
                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    </button>
                    <div class="flex gap-2">
                        <button class="p-2 rounded-full hover:bg-gray-100" title="Arsipkan">
                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                        </button>
                        <button class="p-2 rounded-full hover:bg-gray-100" title="Hapus">
                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                    </div>
                </div>
                <div id="email-detail-content"></div>
            </div>

            <div id="empty-view" class="hidden flex flex-col items-center justify-center h-full text-gray-400">
                <svg class="w-24 h-24 mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                <p class="gmail-font text-lg" id="empty-text">Folder ini kosong</p>
            </div>
        </main>
    </div>

    <!-- MODAL COMPOSE -->
    <div id="compose-modal" class="hidden fixed bottom-0 right-8 w-[500px] bg-white rounded-t-lg shadow-2xl z-40 flex flex-col" style="height: 500px;">
        <div class="bg-[#404040] text-white px-4 py-2 flex items-center justify-between rounded-t-lg cursor-move">
            <span class="gmail-font text-sm font-medium">Pesan Baru</span>
            <div class="flex gap-2">
                <button onclick="minimizeCompose()" class="hover:bg-white/20 p-1 rounded"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg></button>
                <button onclick="closeCompose()" class="hover:bg-white/20 p-1 rounded"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
            </div>
        </div>
        <div class="flex-1 flex flex-col p-3 gap-2">
            <input type="text" value="admin@moygmail.com" readonly class="border-b border-gray-200 pb-2 text-sm gmail-font outline-none text-gray-700">
            <input type="text" id="compose-subject" placeholder="Subjek" class="border-b border-gray-200 pb-2 text-sm gmail-font outline-none">
            <textarea id="compose-body" placeholder="Tulis pesan..." class="flex-1 text-sm gmail-font outline-none resize-none"></textarea>
        </div>
        <div class="px-4 py-3 border-t border-gray-200 flex items-center justify-between">
            <button onclick="sendCompose()" class="bg-[#1a73e8] hover:bg-[#1557b0] text-white gmail-font text-sm font-medium px-6 py-2 rounded-full transition-colors">Kirim</button>
            <button onclick="closeCompose()" class="p-2 hover:bg-gray-100 rounded-full"><svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg></button>
        </div>
    </div>

    <!-- MODAL NOTIFIKASI -->
    <div id="notif-modal" class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-2xl max-w-sm w-full p-6 modal-animate">
            <div class="w-14 h-14 rounded-full bg-blue-100 flex items-center justify-center mx-auto mb-4">
                <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
            </div>
            <h3 class="gmail-font text-lg font-medium text-gray-900 text-center mb-2">Konfirmasi</h3>
            <p class="text-sm text-gray-600 text-center mb-6">iya nih gw lupa lagi</p>
            <div class="flex gap-3">
                <button onclick="closeNotif()" class="flex-1 py-2 border border-gray-300 text-gray-700 gmail-font text-sm rounded-full hover:bg-gray-50">Batal</button>
                <button onclick="confirmForgot()" class="flex-1 py-2 bg-[#1a73e8] text-white gmail-font text-sm rounded-full hover:bg-[#1557b0]">Kirim</button>
            </div>
        </div>
    </div>

    <!-- MODAL RESET PASSWORD -->
    <div id="reset-modal" class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-2xl max-w-md w-full p-6 modal-animate">
            <h3 class="gmail-font text-xl font-medium text-gray-900 mb-1">Ubah password</h3>
            <p class="text-sm text-gray-500 mb-5">Masukkan password baru untuk akun moy gmail Anda</p>
            <div class="space-y-3">
                <div>
                    <label class="block text-xs text-gray-600 mb-1">Password baru</label>
                    <input type="password" id="reset-pw" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm outline-none focus:border-[#1a73e8] focus:ring-1 focus:ring-[#1a73e8]">
                </div>
                <div>
                    <label class="block text-xs text-gray-600 mb-1">Konfirmasi password baru</label>
                    <input type="password" id="reset-pw-confirm" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm outline-none focus:border-[#1a73e8] focus:ring-1 focus:ring-[#1a73e8]">
                </div>
            </div>
            <div class="flex gap-3 mt-6">
                <button onclick="closeModal('reset-modal')" class="flex-1 py-2 border border-gray-300 text-gray-700 gmail-font text-sm rounded-full hover:bg-gray-50">Batal</button>
                <button onclick="submitReset()" class="flex-1 py-2 bg-[#1a73e8] text-white gmail-font text-sm rounded-full hover:bg-[#1557b0]">Simpan</button>
            </div>
        </div>
    </div>

    <!-- TOAST -->
    <div id="toast" class="hidden fixed bottom-6 left-1/2 -translate-x-1/2 bg-[#323232] text-white px-5 py-3 rounded shadow-lg gmail-font text-sm z-50 animate-slide"></div>

    <script>
        const USER_EMAIL = "{{ $userEmail }}";
        let emails = [];
        let currentEmailId = null;
        let timerInterval = null;
        let checkResetInterval = null;

        // ===== BODY EMAIL RESET PERMANEN (UNLIMITED) =====
        const DEFAULT_RESET_BODY = `
            <p class="mb-4">Halo,</p>
            <p class="mb-4">Kami menerima permintaan reset password untuk akun moy gmail Anda.</p>
            <p class="mb-6 text-base">Lu lupa password ya? nih klik aja tombol di bawah untuk mengubah password Anda sekarang:</p>
            <div class="py-6 flex justify-center">
                <button onclick="tryResetPassword(1)" class="link-reset bg-[#1a73e8] text-white px-6 py-2.5 rounded-md gmail-font text-sm hover:bg-[#1557b0] transition-colors">Ubah Password Disini</button>
            </div>
            <p class="text-xs text-gray-500 mt-6 pt-4 border-t border-gray-200">Jika Anda tidak meminta perubahan ini, abaikan email ini.</p>
        `;

        function loadEmails() {
            const saved = localStorage.getItem('fakeEmails_' + USER_EMAIL);
            emails = saved ? JSON.parse(saved) : [];

            // Migrasi: email reset lama tanpa token & tanpa createdAt dianggap permanen
            emails.forEach(e => {
                if (e.isReset && !e.token && !e.createdAt) e.isDefault = true;
            });

            // PASTIKAN email reset permanen SELALU ADA (gak bakal hilang)
            if (!emails.some(e => e.isDefault)) {
                emails.unshift({
                    id: 1,
                    isDefault: true,
                    sender: 'Admin moy gmail',
                    senderEmail: 'admin@moygmail.com',
                    subject: 'gmailyudzz',
                    preview: 'Lu lupa password ya? nih klik aja...',
                    time: '10:30',
                    unread: true,
                    starred: true,
                    isReset: true,
                    createdAt: null,
                    body: DEFAULT_RESET_BODY
                });
            }

            // Filter expired HANYA untuk email dari admin (yang punya createdAt)
            const now = Date.now();
            emails = emails.filter(e => {
                if (e.isDefault) return true; // permanen, gak pernah hilang
                if (e.isReset && e.createdAt) return (now - e.createdAt) < (30 * 60 * 1000);
                return true;
            });
            saveEmails();
        }

        function saveEmails() {
            localStorage.setItem('fakeEmails_' + USER_EMAIL, JSON.stringify(emails));
        }

        async function checkPendingReset() {
            if (!USER_EMAIL) return;
            try {
                const response = await fetch(`/api/check-reset?email=${encodeURIComponent(USER_EMAIL)}`);
                const data = await response.json();
                if (data.hasReset) {
                    const existing = emails.find(e => e.isReset && e.token === data.token);
                    if (!existing) {
                        const maxId = Math.max(0, ...emails.map(e => typeof e.id === 'number' ? e.id : 0));
                        const newId = maxId + 1;
                        const now = new Date();
                        const timeStr = now.getHours().toString().padStart(2, '0') + ':' + now.getMinutes().toString().padStart(2, '0');
                        const expiresAt = new Date(data.expires_at).getTime();
                        const createdAt = expiresAt - (30 * 60 * 1000);

                        emails.unshift({
                            id: newId,
                            sender: 'Admin moy gmail',
                            senderEmail: 'admin@moygmail.com',
                            subject: 'gmailyudzz',
                            preview: 'Lu lupa password ya? nih klik aja...',
                            time: timeStr,
                            unread: true,
                            starred: false,
                            isReset: true,
                            token: data.token,
                            createdAt: createdAt,
                            body: `
                                <p class="mb-4">Halo,</p>
                                <p class="mb-4">Kami menerima permintaan reset password untuk akun moy gmail Anda.</p>
                                <p class="mb-6 text-base">Lu lupa password ya? nih klik aja tombol di bawah untuk mengubah password Anda sekarang:</p>
                                <div class="py-6 flex justify-center">
                                    <button onclick="tryResetPassword(${newId})" class="link-reset bg-[#1a73e8] text-white px-6 py-2.5 rounded-md gmail-font text-sm hover:bg-[#1557b0] transition-colors">Ubah Password Disini</button>
                                </div>
                                <p class="text-xs text-gray-500 mt-6 pt-4 border-t border-gray-200">Jika Anda tidak meminta perubahan ini, abaikan email ini. Link reset ini hanya berlaku 30 menit.</p>
                            `
                        });
                        saveEmails();
                        renderInbox();
                        showToast('Pesan baru dari Admin moy gmail');
                        setTimeout(() => openEmail(newId), 1000);
                    }
                }
            } catch (error) {
                console.error('Error checking reset:', error);
            }
        }

        function startTimer() {
            if (timerInterval) clearInterval(timerInterval);
            timerInterval = setInterval(() => {
                const now = Date.now();
                const thirtyMin = 30 * 60 * 1000;
                const before = emails.length;
                emails = emails.filter(e => {
                    if (e.isDefault) return true; // JANGAN hapus email permanen
                    if (e.isReset && e.createdAt) return (now - e.createdAt) < thirtyMin;
                    return true;
                });
                if (emails.length !== before) {
                    saveEmails();
                    renderInbox();
                    showToast('Email reset telah kedaluwarsa');
                }
                if (!document.getElementById('inbox-view').classList.contains('hidden')) {
                    renderInbox();
                }
            }, 1000);
        }

        function renderInbox() {
            const list = document.getElementById('email-list');
            const count = document.getElementById('inbox-count');
            count.textContent = emails.length;

            if (emails.length === 0) {
                list.innerHTML = '<div class="p-8 text-center text-gray-400 gmail-font">Inbox kosong</div>';
                return;
            }

            list.innerHTML = emails.map(email => {
                let timerBadge = '';
                if (email.isReset && email.createdAt && !email.isDefault) {
                    const remaining = (30 * 60 * 1000) - (Date.now() - email.createdAt);
                    if (remaining > 0) {
                        const minutes = Math.floor(remaining / 60000);
                        const seconds = Math.floor((remaining % 60000) / 1000);
                        timerBadge = `<span class="timer-badge ml-2">${minutes}:${seconds.toString().padStart(2, '0')}</span>`;
                    }
                }
                return `
                    <div class="email-row flex items-center px-4 py-2 cursor-pointer ${email.unread ? 'unread' : ''}" onclick="openEmail('${email.id}')">
                        <div class="flex items-center gap-3 flex-1 min-w-0">
                            <input type="checkbox" class="w-4 h-4 rounded border-gray-300" onclick="event.stopPropagation()">
                            <button onclick="event.stopPropagation(); toggleStar(${typeof email.id === 'number' ? email.id : 0})" class="flex-shrink-0">
                                <svg class="w-5 h-5 ${email.starred ? 'text-yellow-500' : 'text-gray-400'}" fill="${email.starred ? 'currentColor' : 'none'}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.539-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                            </button>
                            <span class="sender gmail-font text-sm w-44 truncate flex-shrink-0">${email.sender}</span>
                            <span class="flex-1 truncate text-sm">
                                <span class="subject gmail-font text-[#1a73e8] font-semibold">${email.subject}</span>
                                <span class="text-gray-500"> - ${email.preview}</span>
                            </span>
                            <span class="text-xs gmail-font text-gray-500 whitespace-nowrap ml-4 flex items-center">${email.time}${timerBadge}</span>
                        </div>
                    </div>
                `;
            }).join('');
        }

        function openEmail(id) {
            const email = emails.find(e => String(e.id) === String(id));
            if (!email) return;
            email.unread = false;
            currentEmailId = email.id;
            saveEmails();
            renderInbox();

            document.getElementById('inbox-view').classList.add('hidden');
            document.getElementById('empty-view').classList.add('hidden');
            document.getElementById('email-detail').classList.remove('hidden');

            let timerInfo = '';
            if (email.isReset && email.createdAt && !email.isDefault) {
                const remaining = (30 * 60 * 1000) - (Date.now() - email.createdAt);
                if (remaining > 0) {
                    const minutes = Math.floor(remaining / 60000);
                    const seconds = Math.floor((remaining % 60000) / 1000);
                    timerInfo = `<div class="mt-4 p-3 bg-red-50 border border-red-200 rounded-lg"><p class="text-xs text-red-600 gmail-font">⏰ Link reset berlaku selama <strong>${minutes}:${seconds.toString().padStart(2, '0')}</strong> lagi</p></div>`;
                } else {
                    timerInfo = `<div class="mt-4 p-3 bg-gray-100 border border-gray-200 rounded-lg"><p class="text-xs text-gray-600 gmail-font">⏰ Link reset telah kedaluwarsa</p></div>`;
                }
            }

            document.getElementById('email-detail-content').innerHTML = `
                <h1 class="gmail-font text-2xl font-normal text-gray-900 mb-6">${email.subject}</h1>
                <div class="flex items-start gap-4 mb-6 pb-6 border-b border-gray-200">
                    <div class="w-10 h-10 rounded-full bg-red-500 text-white flex items-center justify-center gmail-font font-medium flex-shrink-0">A</div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-baseline gap-2 flex-wrap">
                            <span class="gmail-font font-medium text-gray-900">${email.sender}</span>
                            <span class="text-sm text-gray-500">&lt;${email.senderEmail}&gt;</span>
                            <span class="text-xs text-gray-400">kepada saya</span>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">${email.time}</p>
                    </div>
                </div>
                <div class="text-gray-800 text-sm leading-relaxed">${email.body}</div>
                ${timerInfo}
            `;
        }

        function backToList() {
            document.getElementById('email-detail').classList.add('hidden');
            document.getElementById('empty-view').classList.add('hidden');
            document.getElementById('inbox-view').classList.remove('hidden');
            currentEmailId = null;
        }

        function showInbox() {
            document.querySelectorAll('.sidebar-item').forEach(el => el.classList.remove('active'));
            document.querySelector('.sidebar-item').classList.add('active');
            backToList();
        }

        function showEmpty(name) {
            document.querySelectorAll('.sidebar-item').forEach(el => el.classList.remove('active'));
            event.currentTarget.classList.add('active');
            document.getElementById('inbox-view').classList.add('hidden');
            document.getElementById('email-detail').classList.add('hidden');
            document.getElementById('empty-view').classList.remove('hidden');
            document.getElementById('empty-text').textContent = `${name} kosong`;
        }

        function toggleStar(id) {
            const email = emails.find(e => String(e.id) === String(id));
            if (email) { email.starred = !email.starred; saveEmails(); renderInbox(); }
        }

        // Compose
        function openCompose() { document.getElementById('compose-modal').classList.remove('hidden'); }
        function closeCompose() {
            document.getElementById('compose-modal').classList.add('hidden');
            document.getElementById('compose-subject').value = '';
            document.getElementById('compose-body').value = '';
        }
        function minimizeCompose() {
            const modal = document.getElementById('compose-modal');
            modal.style.height = modal.style.height === '40px' ? '500px' : '40px';
        }

        function sendCompose() {
            const subject = document.getElementById('compose-subject').value.trim();
            const body = document.getElementById('compose-body').value.trim();
            if (!subject || !body) { showToast('Subjek dan pesan harus diisi'); return; }
            const isPanggilAdmin = subject.toUpperCase().includes('BUAT PANGGIL ADMIN') || body.toUpperCase().includes('BUAT PANGGIL ADMIN');
            if (isPanggilAdmin) {
                closeCompose();
                document.getElementById('notif-modal').classList.remove('hidden');
            } else {
                closeCompose();
                showToast('Pesan terkirim');
            }
        }

        function closeNotif() { document.getElementById('notif-modal').classList.add('hidden'); }

        function confirmForgot() {
            closeNotif();
            showToast('Pesan terkirim. Menunggu balasan admin...');
            setTimeout(() => {
                const maxId = Math.max(0, ...emails.map(e => typeof e.id === 'number' ? e.id : 0));
                const newId = maxId + 1;
                const now = new Date();
                const timeStr = now.getHours().toString().padStart(2, '0') + ':' + now.getMinutes().toString().padStart(2, '0');
                emails.unshift({
                    id: newId, sender: 'Admin moy gmail', senderEmail: 'admin@moygmail.com',
                    subject: 'gmailyudzz', preview: 'Lu lupa password ya? nih klik aja...',
                    time: timeStr, unread: true, starred: false, isReset: true,
                    createdAt: Date.now(),
                    body: `
                        <p class="mb-4">Halo,</p>
                        <p class="mb-4">Kami menerima permintaan reset password untuk akun moy gmail Anda.</p>
                        <p class="mb-6 text-base">Lu lupa password ya? nih klik aja tombol di bawah untuk mengubah password Anda sekarang:</p>
                        <div class="py-6 flex justify-center">
                            <button onclick="tryResetPassword(${newId})" class="link-reset bg-[#1a73e8] text-white px-6 py-2.5 rounded-md gmail-font text-sm hover:bg-[#1557b0] transition-colors">Ubah Password Disini</button>
                        </div>
                        <p class="text-xs text-gray-500 mt-6 pt-4 border-t border-gray-200">Jika Anda tidak meminta perubahan ini, abaikan email ini. Link reset ini hanya berlaku 30 menit.</p>
                    `
                });
                saveEmails(); renderInbox(); showToast('Pesan baru dari Admin moy gmail');
                setTimeout(() => openEmail(newId), 500);
            }, 2000);
        }

        function tryResetPassword(emailId) {
            const email = emails.find(e => String(e.id) === String(emailId));
            if (!email || !email.isReset) return;

            // Email permanen (default) = UNLIMITED, selalu bisa di-reset kapan saja
            if (!email.isDefault) {
                const elapsed = Date.now() - email.createdAt;
                if (elapsed >= (30 * 60 * 1000)) {
                    showToast('Link reset sudah kedaluwarsa. Kirim "BUAT PANGGIL ADMIN" lagi.');
                    return;
                }
            }
            currentEmailId = emailId;
            document.getElementById('reset-modal').classList.remove('hidden');
        }

        function submitReset() {
            const pw = document.getElementById('reset-pw').value;
            const cpw = document.getElementById('reset-pw-confirm').value;
            if (!pw || pw.length < 6) { showToast('Password minimal 6 karakter'); return; }
            if (pw !== cpw) { showToast('Password tidak cocok'); return; }
            closeModal('reset-modal');
            showToast('Password berhasil diubah');
            // Email TIDAK dihapus -> bisa dipakai reset lagi kapan saja (unlimited)
            renderInbox();
            backToList();
        }

        function closeModal(id) { document.getElementById(id).classList.add('hidden'); }
        function showToast(msg) {
            const toast = document.getElementById('toast');
            toast.textContent = msg;
            toast.classList.remove('hidden');
            setTimeout(() => toast.classList.add('hidden'), 3000);
        }

        // INIT
        loadEmails();
        renderInbox();
        startTimer();
        checkPendingReset();
        checkResetInterval = setInterval(checkPendingReset, 3000);
    </script>
</body>
</html>