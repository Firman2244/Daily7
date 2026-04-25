<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Wallet Pro - Firman Maulana Bhagaskara</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; }
        input[type=number]::-webkit-inner-spin-button, input[type=number]::-webkit-outer-spin-button { -webkit-appearance: none; margin: 0; }
        .fade-in { animation: fadeIn 0.2s ease-in-out; }
        .slide-up { animation: slideUp 0.3s cubic-bezier(0.16, 1, 0.3, 1); }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(5px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes slideUp { from { transform: translateY(100%); } to { transform: translateY(0); } }
    </style>
</head>
<body class="flex justify-center items-center min-h-screen">

    <div class="w-full max-w-[400px] h-[850px] max-h-screen bg-white relative shadow-2xl sm:rounded-[40px] overflow-hidden flex flex-col border-[6px] border-gray-900">

        <div id="login-screen" class="flex-1 flex flex-col justify-center px-10 fade-in bg-white">
            <div class="text-center mb-10">
                <div class="text-5xl mb-4">🛡️</div>
                <h1 class="text-2xl font-extrabold text-gray-900 leading-tight">E-Wallet Pro</h1>
                <p class="text-xs text-gray-400 mt-2 font-medium">Masuk dengan Nomor HP Terdaftar</p>
            </div>
            <form id="login-form" class="space-y-4">
                <div class="relative">
                    <span class="absolute left-4 top-4 text-gray-400 font-bold">+62</span>
                    <input type="tel" id="login-phone" placeholder="81234567890" class="w-full border border-gray-200 rounded-2xl p-4 pl-14 text-sm font-bold focus:ring-2 focus:ring-blue-600 outline-none" required>
                </div>
                <button type="submit" class="w-full bg-blue-600 text-white font-bold py-4 rounded-2xl shadow-lg hover:bg-blue-700 transition active:scale-95">Masuk Sekarang</button>
            </form>
            <p class="text-[10px] text-gray-300 text-center mt-8 uppercase tracking-widest font-bold">New Sistem E-Wallet v2.0 (Real DB)</p>
        </div>

        <div id="main-app" class="hidden flex-1 flex flex-col overflow-hidden relative">

            {{-- FIX 1: Hapus 'flex-col' dari class statis. 'flex' dan 'flex-col' ditambahkan via JS saat toggle --}}
            <div id="notif-modal" class="hidden absolute inset-0 bg-gray-900/40 z-50 justify-end backdrop-blur-sm transition-all">
                {{-- FIX 2: rounded-t-[32px] → rounded-t-4xl --}}
                <div class="bg-white w-full rounded-t-4xl p-6 pb-10 slide-up shadow-[0_-10px_40px_rgba(0,0,0,0.1)]">
                    <div class="flex justify-between items-center mb-5 border-b pb-3">
                        <h3 class="font-extrabold text-gray-800">Notifikasi 🔔</h3>
                        <button onclick="toggleNotifications()" class="text-gray-400 hover:text-red-500 font-bold text-2xl leading-none">&times;</button>
                    </div>
                    <div id="notif-list" class="space-y-3 max-h-[300px] overflow-y-auto">
                        </div>
                </div>
            </div>

            <div class="bg-blue-600 px-6 pt-12 pb-6 text-white shadow-md z-20">
                <div class="flex justify-between items-center mb-6">
                    <div class="flex items-center gap-3">
                        <div id="user-initial" class="w-10 h-10 bg-white/20 rounded-full flex justify-center items-center font-bold text-sm">?</div>
                        <div>
                            <p class="text-blue-100 text-[10px] uppercase font-bold tracking-tighter">Verified Account</p>
                            <p id="display-name" class="font-bold text-sm tracking-wide">Memuat...</p>
                        </div>
                    </div>
                    <div class="flex gap-4 text-xl">
                        <span>🛡️</span>
                        <span class="relative cursor-pointer hover:scale-110 transition" onclick="toggleNotifications()">
                            🔔
                            <span id="notif-badge" class="hidden absolute top-0 right-0 w-2.5 h-2.5 bg-red-500 rounded-full border-2 border-blue-600"></span>
                        </span>
                    </div>
                </div>
                <div class="bg-blue-700/50 rounded-2xl p-4 border border-blue-400 shadow-inner">
                    <p class="text-blue-100 text-[10px] font-medium mb-1 uppercase tracking-widest">Saldo Utama</p>
                    <div class="flex justify-between items-center">
                        <h1 class="text-3xl font-extrabold tracking-tighter">Rp <span id="wallet-balance">0</span></h1>
                        <button onclick="showTab('topup')" class="bg-white text-blue-600 px-3 py-1.5 rounded-lg text-xs font-bold shadow-sm hover:scale-105 transition">+ Top Up</button>
                    </div>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto pb-24 bg-gray-50">

                <div id="tab-home" class="block fade-in px-6 pt-6">
                    <h3 class="font-bold text-gray-800 mb-4 text-xs uppercase tracking-widest">Layanan Utama</h3>
                    <div class="grid grid-cols-3 gap-4 mb-8">
                        <button onclick="showTab('transfer')" class="flex flex-col items-center gap-2">
                            <div class="w-14 h-14 bg-white rounded-2xl shadow-sm flex justify-center items-center text-2xl border border-gray-100">💸</div>
                            <span class="text-[10px] font-bold text-gray-600">Transfer</span>
                        </button>
                        <button onclick="showTab('subscription')" class="flex flex-col items-center gap-2">
                            <div class="w-14 h-14 bg-white rounded-2xl shadow-sm flex justify-center items-center text-2xl border border-gray-100">📅</div>
                            <span class="text-[10px] font-bold text-gray-600">Langganan</span>
                        </button>
                        <button onclick="showTab('guardian')" class="flex flex-col items-center gap-2">
                            <div class="w-14 h-14 bg-white rounded-2xl shadow-sm flex justify-center items-center text-2xl border border-gray-100">🤖</div>
                            <span class="text-[10px] font-bold text-gray-600">Guardian</span>
                        </button>
                        <button onclick="showTab('shared')" class="flex flex-col items-center gap-2">
                            <div class="w-14 h-14 bg-white rounded-2xl shadow-sm flex justify-center items-center text-2xl border border-gray-100">🤝</div>
                            <span class="text-[10px] font-bold text-gray-600">Patungan</span>
                        </button>
                        <button onclick="showTab('qris')" class="flex flex-col items-center gap-2">
                            <div class="w-14 h-14 bg-blue-600 rounded-2xl flex justify-center items-center text-white text-2xl shadow-lg">📱</div>
                            <span class="text-[10px] font-bold text-blue-600 uppercase">Pay QRIS</span>
                        </button>
                    </div>

                    <div class="bg-indigo-600 rounded-2xl p-4 text-white shadow-md flex items-center gap-4 relative overflow-hidden">
                        <div class="text-3xl z-10">💡</div>
                        <div class="text-[11px] leading-tight z-10">
                            <p class="font-bold uppercase mb-1">AI Insight Assistant</p>
                            <p id="ai-insight-text">Sedang menganalisis pengeluaranmu...</p>
                        </div>
                        {{-- FIX 3: right-[-10px] → -right-2.5 | bottom-[-10px] → -bottom-2.5 --}}
                        <div class="absolute -right-2.5 -bottom-2.5 text-white opacity-10 text-6xl rotate-12">💰</div>
                    </div>
                </div>

                <div id="tab-transfer" class="hidden fade-in px-6 pt-6">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                        <h3 class="font-bold text-gray-800 mb-4 text-lg border-b pb-2">Kirim Uang</h3>

                        <div id="transfer-step-1">
                            <label class="block text-[10px] font-bold text-gray-400 mb-1">MASUKKAN NO. HP TUJUAN</label>
                            <div class="relative mb-4">
                                <span class="absolute left-3 top-3 text-gray-400 font-bold text-sm">+62</span>
                                <input type="tel" id="rx-phone" class="w-full bg-gray-50 border rounded-xl p-3 pl-12 font-bold outline-none" placeholder="8xxx">
                            </div>
                            <button onclick="checkReceiver()" class="w-full bg-gray-900 text-white font-bold py-3.5 rounded-xl">Lanjutkan</button>
                            <p id="tx-error" class="text-[10px] text-red-500 font-bold text-center mt-3 hidden"></p>
                        </div>

                        <div id="transfer-step-2" class="hidden fade-in">
                            <div class="bg-blue-50 p-4 rounded-xl border border-blue-100 mb-6 flex items-center gap-3">
                                <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold shadow-sm">👤</div>
                                <div>
                                    <p class="text-[10px] text-blue-500 font-bold uppercase">Nama Penerima</p>
                                    <p id="rx-name-display" class="font-extrabold text-blue-900 text-sm">...</p>
                                </div>
                            </div>
                            <label class="block text-[10px] font-bold text-gray-400 mb-1 uppercase tracking-widest">Nominal (Rp)</label>
                            <input type="number" id="tx-amount" class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3 mb-6 text-2xl font-bold outline-none focus:ring-2 focus:ring-blue-600">
                            <div class="flex gap-2">
                                <button onclick="cancelTransfer()" class="flex-1 bg-red-100 text-red-600 font-bold py-3 rounded-xl">Batal</button>
                                <button onclick="executeTransfer()" class="flex-1 bg-blue-600 text-white font-bold py-3 rounded-xl shadow-lg">Kirim Dana</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="tab-shared" class="hidden fade-in px-6 pt-6">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                        <div class="flex justify-between items-center mb-4 pb-3 border-b">
                            <div>
                                <h3 class="font-bold text-gray-800 text-sm uppercase tracking-tighter">Kas Kontrakan</h3>
                                <p class="text-[10px] text-gray-400 mt-0.5 uppercase font-bold tracking-widest bg-gray-100 px-2 rounded-full inline-block">Shared Wallet</p>
                            </div>
                            <h2 id="shared-balance-text" class="text-xl font-extrabold text-blue-600 tracking-tighter">Rp 0</h2>
                        </div>

                        <button onclick="inviteMember()" class="w-full bg-blue-50 text-blue-600 border border-blue-200 font-bold py-2.5 rounded-xl text-[10px] uppercase tracking-widest mb-4 hover:bg-blue-100 transition">+ Tambah Anggota (Real HP)</button>

                        <div id="shared-requests-container" class="space-y-3">
                            <p class="text-center text-[10px] text-gray-400 py-4 italic">Memeriksa database...</p>
                        </div>
                    </div>
                </div>

                <div id="tab-profile" class="hidden fade-in px-6 pt-6">
                    <h3 class="font-bold text-gray-800 mb-4 text-xs uppercase tracking-widest text-center">Pengaturan Akun</h3>
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 text-center">
                        <div class="w-24 h-24 bg-blue-100 rounded-full mx-auto flex items-center justify-center text-4xl mb-6 shadow-inner relative ring-4 ring-blue-50">
                            👤
                            <div class="absolute bottom-1 right-1 w-6 h-6 bg-green-500 border-2 border-white rounded-full flex items-center justify-center text-[8px] text-white font-bold">LIVE</div>
                        </div>
                        <form id="profile-form" class="space-y-4 mb-8">
                            <div class="text-left">
                                <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Nama Lengkap</label>
                                <input type="text" id="edit-name" class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3 text-sm font-bold text-center outline-none focus:ring-2 focus:ring-blue-600">
                            </div>
                            <div class="p-2.5 bg-blue-50 rounded-xl text-center border border-blue-100">
                                <p class="text-[10px] font-bold text-blue-400 uppercase tracking-widest mb-1">Nomor HP Terkait</p>
                                <p id="profile-phone" class="text-sm font-black text-blue-700 tracking-wider">08xxx</p>
                            </div>
                            <button type="submit" class="w-full bg-gray-900 text-white font-bold py-3.5 rounded-xl text-xs shadow-lg active:scale-95 transition-all">SIMPAN PERUBAHAN</button>
                        </form>
                        <button onclick="logout()" class="w-full bg-red-50 text-red-600 font-bold py-3.5 rounded-xl text-xs hover:bg-red-100 transition border border-red-100">KELUAR DARI AKUN (LOGOUT)</button>
                    </div>
                </div>

                <div id="tab-guardian" class="hidden fade-in px-6 pt-6">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                        <div class="flex items-center gap-2 mb-4">
                            <span class="text-2xl">🤖</span>
                            <h3 class="font-bold text-gray-800">AI Financial Guardian</h3>
                        </div>
                        <div class="mb-6">
                            <label class="block text-[10px] font-bold text-gray-400 mb-1 uppercase">Batas Pengeluaran Bulanan (Limit)</label>
                            <div class="flex gap-2">
                                <input type="number" id="budget-input" class="w-full bg-gray-50 border rounded-xl p-3 font-bold outline-none focus:ring-2 focus:ring-blue-600">
                                <button onclick="saveBudget()" class="bg-blue-600 text-white px-4 rounded-xl text-xs font-bold active:scale-90 transition">UPDATE</button>
                            </div>
                        </div>
                        <div class="space-y-4 border-t pt-4">
                            <div>
                                <div class="flex justify-between text-[10px] font-bold mb-2">
                                    <span class="text-gray-400 uppercase tracking-tighter">Status Anggaran</span>
                                    <span id="budget-label" class="text-blue-600 font-extrabold">Rp 0 / Rp 0</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2.5 overflow-hidden shadow-inner">
                                    <div id="budget-progress" class="bg-blue-600 h-2.5 transition-all duration-1000" style="width: 0%"></div>
                                </div>
                            </div>
                            <p class="text-[10px] text-gray-400 leading-relaxed italic text-center">"Guardian akan membatasi transaksi jika pengeluaran melebihi limit."</p>
                        </div>
                    </div>
                </div>

                <div id="tab-history" class="hidden fade-in px-6 pt-6"><h3 class="font-bold mb-4 text-[10px] uppercase tracking-widest text-gray-800">Riwayat Transaksi</h3><div id="history-list" class="space-y-3 pb-4"></div></div>
                <div id="tab-subscription" class="hidden fade-in px-6 pt-6"><h3 class="font-bold mb-4 text-[10px] uppercase tracking-widest text-gray-800">Langganan Aktif</h3><div id="subs-list" class="space-y-3 pb-4"></div></div>
                {{-- FIX 4: rounded-[32px] → rounded-4xl --}}
                <div id="tab-qris" class="hidden fade-in px-6 pt-6 text-center"><div class="w-48 h-48 bg-gray-200 mx-auto rounded-4xl flex items-center justify-center mb-6 border-4 border-dashed border-gray-300 relative shadow-inner"><span class="text-5xl opacity-20">📷</span></div><p class="font-bold text-gray-800">Scan QRIS Merchant</p><p class="text-[10px] text-gray-400 mt-1 uppercase font-bold tracking-widest">Arahkan kamera ke kode QR</p></div>
                <div id="tab-topup" class="hidden fade-in px-6 pt-6"><div class="bg-white rounded-2xl border p-5 shadow-sm"><h3 class="font-bold mb-4 uppercase text-gray-800">Top Up Saldo</h3><form id="topup-form"><input type="number" id="tu-amount" value="100000" class="w-full border-2 border-blue-50 p-4 mb-6 rounded-2xl font-bold text-3xl tracking-tighter text-blue-600 outline-none"><button class="w-full bg-blue-600 text-white font-bold py-4 rounded-xl shadow-lg uppercase tracking-widest text-[10px]">Isi Sekarang</button></form></div></div>

            </div>

            <div class="absolute bottom-0 w-full bg-white border-t border-gray-100 flex justify-around py-3 pb-8 z-30 shadow-[0_-10px_25px_rgba(0,0,0,0.04)]">
                <button id="nav-home" onclick="showTab('home')" class="nav-btn flex flex-col items-center gap-1 text-blue-600 transition-all duration-300">
                    <span class="text-xl">🏠</span><span class="text-[9px] font-bold uppercase tracking-tighter">Beranda</span>
                </button>
                <button id="nav-history" onclick="showTab('history')" class="nav-btn flex flex-col items-center gap-1 text-gray-400 transition-all duration-300">
                    <span class="text-xl">📊</span><span class="text-[9px] font-bold uppercase tracking-tighter">Riwayat</span>
                </button>
                <button id="nav-qris" onclick="showTab('qris')" class="nav-btn flex flex-col items-center gap-1 text-gray-400 transition-all duration-300">
                    <span class="text-xl">📱</span><span class="text-[9px] font-bold uppercase tracking-tighter">QRIS</span>
                </button>
                <button id="nav-profile" onclick="showTab('profile')" class="nav-btn flex flex-col items-center gap-1 text-gray-400 transition-all duration-300">
                    <span class="text-xl">👤</span><span class="text-[9px] font-bold uppercase tracking-tighter">Profil</span>
                </button>
            </div>
        </div>
    </div>

    <script>
        const API_URL = 'http://127.0.0.1:8000/api';
        let currentUserId = localStorage.getItem('userId');
        let currentPhone = '';

        let budgetLimit = localStorage.getItem('budgetLimit') || 3000000;
        let currentSpent = 1250000;

        // 1. SISTEM LOGIN (NOMOR HP)
        document.getElementById('login-form').onsubmit = (e) => {
            e.preventDefault();
            let phoneVal = document.getElementById('login-phone').value;
            let phone = '0' + (phoneVal.startsWith('0') ? phoneVal.substring(1) : phoneVal);

            axios.post(`${API_URL}/login`, { phone: phone })
                .then(res => {
                    localStorage.setItem('userId', res.data.id);
                    currentUserId = res.data.id;
                    startApp();
                })
                .catch(() => alert('Nomor HP tidak terdaftar di sistem! Gunakan nomor seeder (081234567890).'));
        };

        function startApp() {
            document.getElementById('login-screen').classList.add('hidden');
            document.getElementById('main-app').classList.remove('hidden');
            document.getElementById('main-app').classList.add('flex');
            refreshData();
        }

        function logout() {
            if(confirm('Logout dari akun?')) {
                localStorage.removeItem('userId');
                location.reload();
            }
        }

        // 2. DATA SINKRONISASI & NOTIFIKASI
        function refreshData() {
            if(!currentUserId) return;
            axios.get(`${API_URL}/user/${currentUserId}`).then(res => {
                const user = res.data;
                currentPhone = user.phone;

                document.getElementById('wallet-balance').innerText = new Intl.NumberFormat('id-ID').format(user.wallet_balance);
                document.getElementById('display-name').innerText = user.name;
                document.getElementById('user-initial').innerText = user.name[0].toUpperCase();
                document.getElementById('edit-name').value = user.name;
                document.getElementById('profile-phone').innerText = user.phone;

                document.getElementById('ai-insight-text').innerText = `Halo ${user.name.split(' ')[0]}, AI Guardian memantau keuanganmu hari ini.`;

                checkNotifications(user.phone);
                loadSharedData();
                updateGuardianUI();
            });
        }

        // --- SISTEM NOTIFIKASI ---
        // FIX: toggleNotifications sekarang mengelola 'flex' dan 'flex-col' secara eksplisit
        // agar tidak ada konflik class 'hidden' vs 'flex' di HTML statis
        function toggleNotifications() {
            const modal = document.getElementById('notif-modal');
            if (modal.classList.contains('hidden')) {
                modal.classList.remove('hidden');
                modal.classList.add('flex', 'flex-col');
            } else {
                modal.classList.remove('flex', 'flex-col');
                modal.classList.add('hidden');
            }
        }

        function checkNotifications(phone) {
            const inviteKey = 'invite_to_' + phone;
            const hasInvite = localStorage.getItem(inviteKey);
            const badge = document.getElementById('notif-badge');
            const list = document.getElementById('notif-list');

            if (hasInvite) {
                badge.classList.remove('hidden');
                list.innerHTML = `
                    <div class="bg-blue-50 p-4 rounded-2xl border border-blue-100 shadow-sm">
                        <p class="text-[10px] font-black text-blue-600 uppercase tracking-widest mb-1">Undangan Grup</p>
                        <p class="text-sm font-extrabold text-gray-800 mb-3">Kamu diundang ke "Kas Kontrakan". Ambil bagian sekarang?</p>
                        <div class="flex gap-2">
                            <button onclick="respondInvite(false)" class="flex-1 bg-white text-gray-400 font-bold py-2 rounded-xl text-[10px] border border-gray-200">TOLAK</button>
                            <button onclick="respondInvite(true)" class="flex-2 bg-blue-600 text-white font-bold py-2 rounded-xl text-[10px] shadow-lg shadow-blue-100 uppercase">GABUNG</button>
                        </div>
                    </div>`;
            } else {
                badge.classList.add('hidden');
                list.innerHTML = `
                    <div class="py-12 text-center opacity-40 grayscale">
                        <div class="text-5xl mb-3">📭</div>
                        <p class="text-[10px] text-gray-500 font-black uppercase tracking-widest">Tidak ada pemberitahuan</p>
                    </div>`;
            }
        }

        function respondInvite(accept) {
            localStorage.removeItem('invite_to_' + currentPhone);
            if(accept) {
                localStorage.setItem('has_accepted_shared_' + currentUserId, 'true');
                alert('✅ Selamat Bergabung di Kas Kontrakan!');
                showTab('shared');
            } else {
                alert('Undangan telah ditolak.');
            }
            toggleNotifications();
            refreshData();
        }

        // 3. SHARED WALLET
        function loadSharedData() {
            const hasAccepted = localStorage.getItem('has_accepted_shared_' + currentUserId);
            const container = document.getElementById('shared-requests-container');

            if (currentUserId != 1 && !hasAccepted) {
                document.getElementById('shared-balance-text').innerText = "Rp 0";
                container.innerHTML = '<div class="py-10 text-center opacity-30"><p class="text-[11px] text-gray-400 font-black uppercase tracking-widest leading-loose">Belum Bergabung dengan<br>patungan manapun.</p></div>';
                return;
            }

            axios.get(`${API_URL}/shared-data/${currentUserId}`).then(res => {
                const data = res.data;
                if(!data.wallet) return container.innerHTML = '<p class="text-center text-[10px] text-gray-400 py-4">Kas Tidak Ditemukan.</p>';

                document.getElementById('shared-balance-text').innerText = "Rp " + new Intl.NumberFormat('id-ID').format(data.wallet.shared_balance);

                if(data.requests.length === 0) {
                    container.innerHTML = '<div class="bg-gray-50 rounded-2xl p-6 text-center border-2 border-dashed border-gray-200"><p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Semua Tagihan Lunas</p></div>';
                    return;
                }

                container.innerHTML = data.requests.map(req => `
                    <div class="bg-gradient-to-br from-orange-50 to-white border border-orange-100 p-4 rounded-2xl shadow-sm relative overflow-hidden">
                        <div class="flex justify-between items-start mb-2">
                            <p class="text-[9px] font-black text-orange-400 uppercase tracking-widest">Menunggu ACC</p>
                            <span class="bg-orange-500 text-white text-[8px] font-black px-2 py-0.5 rounded-full uppercase">${req.current_approvals}/${req.required_approvals} Anggota</span>
                        </div>
                        <p class="text-[11px] font-extrabold text-gray-700 leading-tight">${req.requester_name} meminta pencairan dana Kas</p>
                        <p class="text-xl font-black text-orange-600 mt-2 mb-4 tracking-tighter">Rp ${new Intl.NumberFormat('id-ID').format(req.amount)}</p>
                        <div class="flex gap-2">
                            <button onclick="rejectShared(${req.id})" class="flex-1 bg-white text-red-500 border border-red-100 font-bold py-2 rounded-xl text-[9px] uppercase tracking-widest">TOLAK</button>
                            <button onclick="approveShared(${req.id})" class="flex-2 bg-green-600 text-white font-bold py-2 rounded-xl text-[9px] uppercase shadow-md active:scale-95 transition">SETUJUI & CAIRKAN</button>
                        </div>
                    </div>
                `).join('');
            });
        }

        function inviteMember() {
            let phoneInput = prompt("Masukkan No HP Anggota Baru (Contoh: 08xxx):");
            if(phoneInput) {
                let phone = '0' + (phoneInput.startsWith('0') ? phoneInput.substring(1) : phoneInput);
                axios.post(`${API_URL}/shared/invite`, { phone: phone }).then(res => {
                    localStorage.setItem('invite_to_' + phone, 'true');
                    alert('✅ ' + res.data.message + '. Undangan akan muncul di Notifikasi target.');
                }).catch(err => alert('❌ Gagal: ' + err.response.data.message));
            }
        }

        function approveShared(id) {
            if(!confirm('Setujui pencairan dana ini ke Saldo Utama pemohon?')) return;
            axios.post(`${API_URL}/shared/approve/${id}`).then(res => {
                alert('🚀 Sukses! ' + res.data.message);
                refreshData();
            }).catch(err => alert('❌ Gagal: ' + err.response.data.message));
        }

        function rejectShared(id) {
            if(!confirm('Tolak permintaan dana ini?')) return;
            axios.post(`${API_URL}/shared/reject/${id}`).then(() => {
                alert('Permintaan telah ditolak.');
                refreshData();
            });
        }

        // 4. CORE TRANSACTIONS (2-STEP TRANSFER)
        function checkReceiver() {
            let rawPhone = document.getElementById('rx-phone').value;
            let phone = '0' + rawPhone.replace(/^0+/, '');

            axios.post(`${API_URL}/check-user`, { phone: phone }).then(res => {
                document.getElementById('rx-name-display').innerText = res.data.name;
                document.getElementById('transfer-step-1').classList.add('hidden');
                document.getElementById('transfer-step-2').classList.remove('hidden');
            }).catch(() => {
                const err = document.getElementById('tx-error');
                err.innerText = "Nomor HP tidak ditemukan di sistem.";
                err.classList.remove('hidden');
            });
        }

        function executeTransfer() {
            const amount = document.getElementById('tx-amount').value;
            let rawPhone = document.getElementById('rx-phone').value;
            let phone = '0' + rawPhone.replace(/^0+/, '');

            axios.post(`${API_URL}/transfer-phone`, { sender_id: currentUserId, receiver_phone: phone, amount: amount })
                .then(res => {
                    alert('✅ Mantap! ' + res.data.message);
                    currentSpent += parseInt(amount);
                    cancelTransfer();
                    refreshData();
                    showTab('home');
                }).catch(err => alert("Gagal: " + err.response.data.message));
        }

        function cancelTransfer() {
            document.getElementById('transfer-step-2').classList.add('hidden');
            document.getElementById('transfer-step-1').classList.remove('hidden');
            document.getElementById('rx-phone').value = '';
            document.getElementById('tx-amount').value = '';
            document.getElementById('tx-error').classList.add('hidden');
        }

        // 5. AI GUARDIAN & TOPUP
        function updateGuardianUI() {
            document.getElementById('budget-input').value = budgetLimit;
            const perc = Math.min((currentSpent / budgetLimit) * 100, 100);
            document.getElementById('budget-label').innerText = `Rp ${new Intl.NumberFormat('id-ID').format(currentSpent)} / Rp ${new Intl.NumberFormat('id-ID').format(budgetLimit)}`;
            document.getElementById('budget-progress').style.width = perc + '%';

            const pb = document.getElementById('budget-progress');
            if(perc > 90) { pb.classList.add('bg-red-500'); pb.classList.remove('bg-blue-600'); }
            else { pb.classList.remove('bg-red-500'); pb.classList.add('bg-blue-600'); }
        }

        function saveBudget() {
            budgetLimit = document.getElementById('budget-input').value;
            localStorage.setItem('budgetLimit', budgetLimit);
            updateGuardianUI();
            alert('✅ Limit AI Guardian Diperbarui!');
        }

        document.getElementById('topup-form').onsubmit = (e) => {
            e.preventDefault();
            const amount = document.getElementById('tu-amount').value;
            axios.post(`${API_URL}/topup`, { user_id: currentUserId, amount: amount }).then(() => {
                alert('✅ Top Up Berhasil!');
                refreshData();
                showTab('home');
            });
        }

        // 6. RIWAYAT & NAVIGASI TAB
        function showTab(name) {
            document.querySelectorAll('#main-app > div.flex-1 > div').forEach(el => el.classList.add('hidden'));
            const target = document.getElementById('tab-' + name);
            if(target) target.classList.remove('hidden');

            document.querySelectorAll('.nav-btn').forEach(btn => btn.classList.replace('text-blue-600', 'text-gray-400'));
            const navId = ['history','qris','profile'].includes(name) ? 'nav-'+name : 'nav-home';
            document.getElementById(navId).classList.replace('text-gray-400', 'text-blue-600');

            if(name === 'history') loadHistory();
            if(name === 'subscription') loadSubscriptions();
            if(['home', 'shared', 'profile', 'guardian'].includes(name)) refreshData();
        }

        function loadHistory() {
            axios.get(`${API_URL}/transactions/${currentUserId}`).then(res => {
                const list = document.getElementById('history-list');
                if(res.data.length === 0) return list.innerHTML = '<p class="text-center text-xs font-black text-gray-300 py-10 uppercase">Belum ada transaksi</p>';
                list.innerHTML = res.data.map(tx => {
                    const isInc = tx.description.includes('Terima') || tx.type === 'top_up' || tx.type === 'shared_wallet';
                    return `
                    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center mb-1">
                        <div>
                            <p class="text-[11px] font-bold text-gray-800 leading-tight">${tx.description}</p>
                            <p class="text-[9px] text-gray-400 font-bold mt-1 uppercase">${new Date(tx.created_at).toLocaleDateString('id-ID')}</p>
                        </div>
                        <p class="font-black text-[12px] tracking-tight ${isInc ? 'text-green-600' : 'text-red-600'}">
                            ${isInc ? '+' : '-'} Rp ${new Intl.NumberFormat('id-ID').format(tx.amount)}
                        </p>
                    </div>`;
                }).join('');
            });
        }

        function loadSubscriptions() {
            axios.get(`${API_URL}/subscriptions/${currentUserId}`).then(res => {
                const data = res.data.data;
                const list = document.getElementById('subs-list');
                list.innerHTML = data.map(sub => `
                    <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm flex justify-between items-center relative overflow-hidden">
                        <div class="absolute left-0 top-0 h-full w-1.5 bg-blue-600"></div>
                        <div class="pl-2">
                            <p class="text-xs font-black text-gray-800 uppercase tracking-tighter">${sub.service_name}</p>
                            <p class="text-[10px] text-gray-400 font-bold mt-0.5 tracking-tight">Biaya: Rp ${new Intl.NumberFormat('id-ID').format(sub.billing_amount)}</p>
                        </div>
                        <span class="text-[8px] font-black text-blue-600 bg-blue-50 px-2 py-1 rounded-lg border border-blue-100 uppercase tracking-widest">Active</span>
                    </div>
                `).join('');
            });
        }

        document.getElementById('profile-form').onsubmit = (e) => {
            e.preventDefault();
            axios.put(`${API_URL}/user/${currentUserId}`, { name: document.getElementById('edit-name').value }).then(() => {
                alert('✅ Profil diperbarui!');
                refreshData();
            });
        };

        // INITIALIZATION
        if(currentUserId) startApp();
    </script>
</body>
</html>
