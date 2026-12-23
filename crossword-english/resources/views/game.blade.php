<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>BRAVO — English Learning Game</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #17243b;
            background: #f5f7fb;
        }
        body.lq-body {
            min-height: 100vh;
            background:
                radial-gradient(circle at 8% 12%, rgba(108, 104, 232, .08), transparent 25rem),
                radial-gradient(circle at 96% 55%, rgba(47, 189, 157, .07), transparent 22rem),
                #f5f7fb;
            color: #17243b;
        }
        .lq-nav {
            position: sticky;
            top: 0;
            z-index: 10;
            border-color: #e8ebf3;
            background: rgba(255,255,255,.92);
            box-shadow: 0 5px 24px rgba(34, 48, 80, .05);
            backdrop-filter: blur(14px);
        }
        .lq-nav-inner { max-width: 1120px; }
        .lq-brand-mark {
            display: grid;
            width: 42px;
            height: 42px;
            place-items: center;
            border-radius: 14px;
            background: linear-gradient(145deg, #5d5fd9, #8179f0);
            box-shadow: 0 6px 14px rgba(98,95,224,.22);
            color: #fff;
            font-size: 13px;
            font-weight: 900;
            letter-spacing: -1px;
        }
        .lq-brand-title { color: #202b42; }
        .lq-brand-title span { color: #7771ed; }
        .lq-nav-button {
            border: 1px solid transparent;
            transition: background .15s, color .15s, border-color .15s, transform .15s;
        }
        .lq-nav-button:hover { transform: translateY(-1px); }
        .lq-shell { max-width: 1120px; }
        .lq-hero {
            position: relative;
            display: flex;
            min-height: 210px;
            align-items: center;
            justify-content: space-between;
            overflow: hidden;
            margin-bottom: 26px;
            border-radius: 24px;
            padding: 32px 38px;
            background: linear-gradient(118deg, #4f54c9 0%, #6968df 55%, #8077e9 100%);
            color: #fff;
            box-shadow: 0 20px 44px rgba(80, 81, 190, .19);
        }
        .lq-hero::before, .lq-hero::after {
            position: absolute;
            content: "";
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 50%;
            pointer-events: none;
        }
        .lq-hero::before { width: 300px; height: 300px; right: 7%; top: -90px; }
        .lq-hero::after { width: 220px; height: 220px; right: 11%; top: -48px; }
        .lq-hero-copy { position: relative; z-index: 1; max-width: 600px; }
        .lq-hero-kicker { color: #dfdeff; font-size: 11px; font-weight: 800; letter-spacing: 1.8px; text-transform: uppercase; }
        .lq-hero h2 { margin: 8px 0 7px; color: #fff; font-size: clamp(29px, 5vw, 42px); font-weight: 850; letter-spacing: -1.5px; line-height: 1.08; }
        .lq-hero p { margin: 0; color: rgba(255,255,255,.82); font-size: 14px; }
        .lq-hero-art { position: relative; z-index: 1; margin: 0 28px 0 0; font-size: 86px; filter: drop-shadow(0 12px 10px rgba(27,30,91,.18)); }
        .lq-card {
            border-color: #e7eaf2 !important;
            background: rgba(255,255,255,.94) !important;
            box-shadow: 0 12px 32px rgba(34, 48, 80, .07);
            color: #26334b;
        }
        .lq-level-card {
            border: 1px solid #e6e9f1;
            background: #fff !important;
            color: #26334b !important;
            box-shadow: 0 7px 18px rgba(34,48,80,.045);
            transition: transform .18s, box-shadow .18s, border-color .18s;
        }
        .lq-level-card:hover { transform: translateY(-3px); border-color: #cfcef9 !important; box-shadow: 0 13px 24px rgba(60,63,137,.11); }
        .lq-input {
            border-color: #dfe4ee !important;
            background: #fbfcfe !important;
            color: #24314a !important;
        }
        .lq-input:focus { border-color: #7771ed !important; box-shadow: 0 0 0 3px rgba(119,113,237,.13); }
        .lq-muted { color: #778198 !important; }
        .lq-subtle { color: #929aae !important; }
        .lq-dark-panel { border-color: #e6e9f1 !important; background: #f8f9fc !important; color: #35415a; }
        .lq-answer-option { border-color: #e1e5ef !important; background: #fff !important; color: #34415b !important; }
        .lq-answer-option:hover { border-color: #aaa7f3 !important; background: #f6f5ff !important; }
        .lq-word-bank { border-color: #e0e5ef !important; background: #f7f8fc !important; color: #3a4760 !important; }
        .lq-label { color: #59657b !important; }
        .lq-modal { background: rgba(23,36,59,.55); backdrop-filter: blur(4px); }
        @media (max-width: 640px) {
            .lq-hero { min-height: 180px; padding: 24px; }
            .lq-hero-art { margin-right: 0; font-size: 58px; }
            .lq-hero::before { right: -120px; }
            .lq-hero::after { right: -80px; }
        }
    </style>
</head>
<body class="lq-body min-h-screen font-sans">

    <!-- Navbar -->
    <nav class="lq-nav border-b px-5 py-3">
        <div class="lq-nav-inner mx-auto flex flex-wrap justify-between items-center gap-4">
            <div class="flex items-center gap-2">
                <span class="lq-brand-mark">BR</span>
                <h1 class="lq-brand-title text-lg font-extrabold tracking-tight">BRAVO <span class="text-xs font-semibold">English game</span></h1>
            </div>
            <div class="flex gap-2">
                @if (auth()->check() && auth()->user()->is_teacher)
                    <button onclick="switchTab('admin')" id="tab-admin" class="lq-nav-button px-4 py-2 rounded-xl text-sm font-bold bg-indigo-600 text-white">Kelola Soal</button>
                    <button onclick="switchTab('leaderboard')" id="tab-leaderboard" class="lq-nav-button px-4 py-2 rounded-xl text-sm font-bold bg-slate-100 text-slate-600 hover:bg-slate-200">Leaderboard</button>
                    <button onclick="switchTab('student-reports')" id="tab-student-reports" class="lq-nav-button px-4 py-2 rounded-xl text-sm font-bold bg-slate-100 text-slate-600 hover:bg-slate-200">Data Siswa</button>
                    <form method="POST" action="{{ route('teacher.logout') }}" class="inline-flex items-center">
                        @csrf
                        <button type="submit" class="lq-nav-button px-3 py-2 rounded-xl text-sm font-bold text-slate-500 hover:bg-rose-50 hover:text-rose-600" title="Keluar dari akun guru">
                            {{ auth()->user()->name }} · Keluar
                        </button>
                    </form>
                @elseif (auth()->check())
                    <button onclick="switchTab('play')" id="tab-play" class="lq-nav-button px-4 py-2 rounded-xl text-sm font-bold bg-indigo-600 text-white">Main Game</button>
                    <button onclick="switchTab('leaderboard')" id="tab-leaderboard" class="lq-nav-button px-4 py-2 rounded-xl text-sm font-bold bg-slate-100 text-slate-600 hover:bg-slate-200">Leaderboard</button>
                    <span class="inline-flex items-center px-3 py-2 text-sm font-bold text-slate-600">
                        {{ auth()->user()->name }} · Siswa
                    </span>
                    <form method="POST" action="{{ route('student.logout') }}" class="inline-flex items-center">
                        @csrf
                        <button type="submit" class="lq-nav-button px-3 py-2 rounded-xl text-sm font-bold text-slate-500 hover:bg-rose-50 hover:text-rose-600" title="Keluar dari akun siswa">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('student.login') }}" class="lq-nav-button inline-flex items-center px-4 py-2 rounded-xl border border-slate-200 bg-white text-sm font-bold text-slate-600 hover:border-indigo-200 hover:text-indigo-600">
                        Login Siswa
                    </a>
                    <a href="{{ route('login') }}" class="lq-nav-button inline-flex items-center px-4 py-2 rounded-xl border border-slate-200 bg-white text-sm font-bold text-slate-600 hover:border-indigo-200 hover:text-indigo-600">
                        Login Guru
                    </a>
                @endif
            </div>
        </div>
    </nav>

    <main class="lq-shell mx-auto px-5 py-7">
        <header class="lq-hero">
            <div class="lq-hero-copy">
                @if (auth()->user()->is_teacher)
                    <span class="lq-hero-kicker">Teacher workspace</span>
                    <h2>Dashboard Guru</h2>
                    <p>Kelola soal, lihat leaderboard, dan pantau hasil belajar siswa.</p>
                @else
                    <span class="lq-hero-kicker">Learn · Play · Grow</span>
                    <h2>English can be an adventure.</h2>
                    <p>Asah kosakata dan susun kalimat sambil mengumpulkan skor.</p>
                @endif
            </div>
            <div class="lq-hero-art" aria-hidden="true">📚</div>
        </header>

        <!-- ================= TAB 1: MAIN GAME ================= -->
        <section id="view-play" class="space-y-6 {{ auth()->user()->is_teacher ? 'hidden' : '' }}">
            <!-- Setup Awal -->
            <div id="game-lobby" class="lq-card border rounded-2xl p-6 sm:p-8 space-y-6">
                <div>
                    <span class="text-xs font-extrabold uppercase tracking-widest text-indigo-500">Pilih petualanganmu</span>
                    <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-800">Pilih tingkat kesulitan</h2>
                    <p class="lq-muted text-sm mt-1">Pilih Easy, Medium, atau Hard untuk melihat permainan yang tersedia.</p>
                </div>

                <div>
                    <label class="lq-label block text-sm font-bold mb-2" for="player-name">Nama pemain</label>
                    <input type="text" id="player-name" placeholder="Masukkan nama kamu..." maxlength="100"
                        value="{{ auth()->check() && !auth()->user()->is_teacher ? auth()->user()->name : '' }}"
                        {{ auth()->check() && !auth()->user()->is_teacher ? 'readonly' : '' }}
                        class="lq-input w-full max-w-sm border rounded-xl px-4 py-3 focus:outline-none">
                    @if (auth()->check() && !auth()->user()->is_teacher)
                        <p class="lq-muted mt-2 text-xs">Skor permainan akan tersimpan pada akun siswa ini.</p>
                    @endif
                </div>

                <div id="levels-list" class="grid grid-cols-1 md:grid-cols-2 gap-4" aria-live="polite">
                    <p class="lq-muted text-sm">Memuat daftar level...</p>
                </div>
            </div>

            <!-- Arena Permainan -->
            <div id="game-arena" class="lq-card hidden border rounded-2xl p-6 sm:p-8 space-y-6">
                <div class="flex flex-wrap justify-between items-center gap-4 border-b border-slate-200 pb-4">
                    <div class="flex items-center gap-4 text-sm">
                        <span id="hud-level" class="bg-indigo-50 text-indigo-700 px-3 py-1 rounded-full font-bold"></span>
                        <span id="hud-progress" class="lq-muted"></span>
                    </div>
                    <div class="flex items-center gap-4 font-bold">
                        <span class="text-rose-500">Nyawa: <span id="hud-lives">3</span> ❤️</span>
                        <span class="text-amber-600">Streak: <span id="hud-streak">0</span> 🔥</span>
                        <span class="text-emerald-600">Skor: <span id="hud-score">0</span></span>
                        <span class="text-sky-600">Waktu: <span id="hud-timer">30</span>s</span>
                    </div>
                </div>

                <div class="space-y-4">
                    <span id="question-type" class="inline-block text-xs uppercase tracking-wider bg-slate-800 text-slate-300 px-2.5 py-1 rounded"></span>
                    <h3 id="question-prompt" class="text-xl font-bold text-slate-800"></h3>

                    <!-- Area Jawaban Scramble -->
                    <div id="scramble-area" class="hidden space-y-4">
                        <div class="lq-dark-panel min-h-[56px] border rounded-xl p-3 flex flex-wrap gap-2 items-center" id="selected-words">
                            <span class="lq-muted text-sm">Klik kata di bawah untuk menyusun kalimat...</span>
                        </div>
                        <div id="word-bank" class="flex flex-wrap gap-2"></div>
                        <div class="flex gap-3 pt-2">
                            <button onclick="submitAnswer(selectedWords.join(' '))" class="bg-indigo-600 hover:bg-indigo-500 px-6 py-2.5 rounded-xl font-bold text-white shadow-sm">Cek Jawaban</button>
                            <button onclick="resetScramble()" class="lq-word-bank border rounded-xl px-4 py-2.5 text-sm font-bold">Ulangi</button>
                        </div>
                    </div>

                    <!-- Area Jawaban Vocab -->
                    <div id="vocab-area" class="hidden grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2"></div>
                </div>

                <!-- Feedback -->
                <div id="game-feedback" class="hidden p-4 rounded-xl text-sm font-medium"></div>
            </div>

            <!-- Hasil Akhir -->
            <div id="game-result" class="lq-card hidden border rounded-2xl p-8 text-center space-y-4">
                <h2 id="result-title" class="text-3xl font-extrabold text-slate-800"></h2>
                <p id="result-subtitle" class="lq-muted"></p>
                <div class="flex justify-center gap-8 py-4">
                    <div>
                        <p class="text-xs text-slate-400 uppercase">Skor Akhir</p>
                        <p id="result-score" class="text-3xl font-extrabold text-emerald-600">0</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 uppercase">Jawaban Benar</p>
                        <p id="result-correct" class="text-3xl font-extrabold text-indigo-600">0</p>
                    </div>
                </div>
                <div class="flex justify-center gap-3">
                    <button onclick="backToLobby()" class="bg-indigo-600 hover:bg-indigo-500 px-6 py-2.5 rounded-xl font-bold text-white">Main Lagi</button>
                    <button onclick="switchTab('leaderboard')" class="lq-word-bank border rounded-xl px-5 py-2.5 font-bold">Lihat Leaderboard</button>
                </div>
            </div>
        </section>

        <!-- ================= TAB 2: LEADERBOARD ================= -->
        <section id="view-leaderboard" class="lq-card hidden border rounded-2xl p-6 sm:p-8 space-y-4">
            <div>
                <span class="text-xs font-extrabold uppercase tracking-widest text-indigo-500">Hall of fame</span>
                <h2 class="mt-1 text-2xl font-extrabold text-slate-800">Top 10 leaderboard</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-500 text-sm">
                            <th class="py-3 px-4">#</th>
                            <th class="py-3 px-4">Pemain</th>
                            <th class="py-3 px-4">Level</th>
                            <th class="py-3 px-4">Skor</th>
                            <th class="py-3 px-4">Benar</th>
                            <th class="py-3 px-4">Status</th>
                        </tr>
                    </thead>
                    <tbody id="leaderboard-body" class="divide-y divide-slate-100 text-sm"></tbody>
                </table>
            </div>
        </section>

        @if (auth()->user()->is_teacher)
        <section id="view-student-reports" class="lq-card hidden border rounded-2xl p-6 sm:p-8 space-y-4">
            <div>
                <span class="text-xs font-extrabold uppercase tracking-widest text-indigo-500">Student progress</span>
                <h2 class="mt-1 text-2xl font-extrabold text-slate-800">Data hasil permainan siswa</h2>
                <p class="lq-muted mt-1 text-sm">Lihat ringkasan benar/salah dan rincian jawaban setiap soal.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-500 text-sm">
                            <th class="py-3 px-3">Siswa</th>
                            <th class="py-3 px-3">Level</th>
                            <th class="py-3 px-3">Waktu</th>
                            <th class="py-3 px-3">Skor</th>
                            <th class="py-3 px-3">Hasil</th>
                            <th class="py-3 px-3">Rincian jawaban</th>
                        </tr>
                    </thead>
                    <tbody id="student-reports-body" class="divide-y divide-slate-100 text-sm">
                        <tr><td colspan="6" class="py-6 text-center lq-muted">Memuat data siswa...</td></tr>
                    </tbody>
                </table>
            </div>
            <div class="flex items-center justify-between gap-3 text-sm">
                <button id="reports-previous" type="button" onclick="loadStudentReports(currentReportsPage - 1)"
                    class="lq-word-bank border rounded-lg px-3 py-2 font-bold disabled:opacity-40" disabled>Sebelumnya</button>
                <span id="reports-page" class="lq-muted"></span>
                <button id="reports-next" type="button" onclick="loadStudentReports(currentReportsPage + 1)"
                    class="lq-word-bank border rounded-lg px-3 py-2 font-bold disabled:opacity-40" disabled>Berikutnya</button>
            </div>
        </section>
        @endif

        <!-- ================= TAB 3: CRUD BANK SOAL ================= -->
        @if (auth()->check() && auth()->user()->is_teacher)
        <section id="view-admin" class="hidden space-y-6">
            <div class="lq-card border rounded-2xl p-6 sm:p-8 space-y-4">
                <div>
                    <span class="text-xs font-extrabold uppercase tracking-widest text-indigo-500">Teacher workspace</span>
                    <h2 id="form-title" class="mt-1 text-xl font-extrabold text-slate-800">Tambah soal baru</h2>
                </div>
                <form id="question-form" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <input type="hidden" id="q-id">
                    <div>
                        <label class="lq-label block text-xs font-bold mb-1">Level</label>
                        <select id="q-level" required class="lq-input w-full border rounded-xl px-3 py-2.5 text-sm"></select>
                    </div>
                    <div>
                        <label class="lq-label block text-xs font-bold mb-1">Tipe Soal</label>
                        <select id="q-type" required class="lq-input w-full border rounded-xl px-3 py-2.5 text-sm">
                            <option value="vocab">Vocab (Pilihan Ganda)</option>
                            <option value="scramble">Scramble (Susun Kalimat)</option>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="lq-label block text-xs font-bold mb-1">Pertanyaan / Petunjuk</label>
                        <input type="text" id="q-prompt" required placeholder="Contoh: What is the meaning of 'Schedule'?"
                            class="lq-input w-full border rounded-xl px-3 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="lq-label block text-xs font-bold mb-1">Kunci Jawaban</label>
                        <input type="text" id="q-answer" required placeholder="Contoh: Jadwal"
                            class="lq-input w-full border rounded-xl px-3 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="lq-label block text-xs font-bold mb-1">Poin Dasar</label>
                        <input type="number" id="q-points" value="{{ \App\Services\GameEngineService::POINTS_PER_CORRECT_ANSWER }}" readonly
                            class="lq-input w-full border rounded-xl px-3 py-2.5 text-sm">
                    </div>
                    <div class="md:col-span-2">
                        <label class="lq-label block text-xs font-bold mb-1">Opsi / Potongan Kata (pisahkan dengan koma)</label>
                        <input type="text" id="q-options" placeholder="Contoh: Jadwal, Tugas, Ruangan, Dosen"
                            class="lq-input w-full border rounded-xl px-3 py-2.5 text-sm">
                    </div>
                    <div class="md:col-span-2 flex gap-2">
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 px-5 py-2.5 rounded-xl text-sm font-bold text-white">Simpan Soal</button>
                        <button type="button" onclick="resetQuestionForm()" class="lq-word-bank border rounded-xl px-4 py-2.5 text-sm font-bold">Batal</button>
                    </div>
                </form>
            </div>

            <div class="lq-card border rounded-2xl p-6 sm:p-8 space-y-4">
                <h2 class="text-xl font-extrabold text-slate-800">Daftar bank soal</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="border-b border-slate-200 text-slate-500">
                                <th class="py-3 px-3">Tipe</th>
                                <th class="py-3 px-3">Pertanyaan</th>
                                <th class="py-3 px-3">Jawaban</th>
                                <th class="py-3 px-3">Poin</th>
                                <th class="py-3 px-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="questions-table-body" class="divide-y divide-slate-100"></tbody>
                    </table>
                </div>
            </div>
        </section>
        @endif

    </main>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const isTeacher = @json(auth()->check() && auth()->user()->is_teacher);

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, character => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            })[character]);
        }

        // Game State
        let currentLevel = null;
        let questions = [];
        let currentIndex = 0;
        let score = 0;
        let lives = 3;
        let streak = 0;
        let correctCount = 0;
        let timeLeft = 30;
        let timerInterval = null;
        let selectedWords = [];
        let currentOptions = [];
        let availableLevels = [];
        let selectedDifficulty = null;
        let questionAttempts = [];
        let isSubmittingAnswer = false;
        let currentReportsPage = 1;

        function switchTab(tab) {
            const tabs = isTeacher
                ? ['admin', 'leaderboard', 'student-reports']
                : ['play', 'leaderboard'];
            if (!tabs.includes(tab)) return;
            tabs.forEach(t => {
                document.getElementById(`view-${t}`).classList.toggle('hidden', t !== tab);
                const btn = document.getElementById(`tab-${t}`);
                btn.className = t === tab
                    ? 'lq-nav-button px-4 py-2 rounded-xl text-sm font-bold bg-indigo-600 text-white'
                    : 'lq-nav-button px-4 py-2 rounded-xl text-sm font-bold bg-slate-100 text-slate-600 hover:bg-slate-200';
            });
            if (tab === 'leaderboard') loadLeaderboard();
            if (tab === 'admin' && isTeacher) { loadLevels(); loadAdminQuestions(); }
            if (tab === 'play') loadLevels();
            if (tab === 'student-reports' && isTeacher) loadStudentReports();
        }

        async function loadLevels() {
            const res = await fetch('/game/levels');
            const levels = await res.json();
            const listEl = document.getElementById('levels-list');
            const selectEl = document.getElementById('q-level');
            availableLevels = levels;

            if (selectedDifficulty) {
                showLevelsByDifficulty(selectedDifficulty);
            } else {
                renderDifficultyChoices();
            }

            if (selectEl) {
                selectEl.innerHTML = levels.map(l => `<option value="${Number(l.id)}">${escapeHtml(l.title)}</option>`).join('');
            }
        }

        function renderDifficultyChoices() {
            const difficulties = [
                { value: 'easy', label: 'Easy', description: 'Mulai dari permainan dasar.' },
                { value: 'medium', label: 'Medium', description: 'Tantang kemampuanmu lebih jauh.' },
                { value: 'hard', label: 'Hard', description: 'Coba tantangan paling sulit.' }
            ];

            document.getElementById('levels-list').innerHTML = difficulties.map(difficulty => {
                const count = availableLevels.filter(level =>
                    String(level.difficulty).toLowerCase() === difficulty.value
                ).length;

                return `
                    <button type="button" onclick="showLevelsByDifficulty('${difficulty.value}')"
                        class="lq-level-card rounded-2xl p-5 text-left hover:border-indigo-300 focus:outline-none focus:ring-4 focus:ring-indigo-100">
                        <span class="flex items-center justify-between gap-3">
                            <span class="font-extrabold text-lg text-slate-800">${difficulty.label}</span>
                            <span class="text-xs uppercase px-2 py-1 rounded-full bg-indigo-50 text-indigo-600 font-bold">${count} permainan</span>
                        </span>
                        <span class="lq-muted block mt-2 text-sm">${difficulty.description}</span>
                    </button>
                `;
            }).join('');
        }

        function showLevelsByDifficulty(difficulty) {
            selectedDifficulty = difficulty;
            const label = difficulty.charAt(0).toUpperCase() + difficulty.slice(1);
            const levels = availableLevels.filter(level =>
                String(level.difficulty).toLowerCase() === difficulty
            );
            const listEl = document.getElementById('levels-list');

            listEl.innerHTML = `
                <div class="col-span-full">
                    <button type="button" onclick="backToDifficultyChoices()"
                        class="mb-2 text-sm font-bold text-indigo-600 hover:text-indigo-500">
                        ← Kembali pilih tingkat kesulitan
                    </button>
                    <h3 class="mb-4 text-xl font-extrabold text-slate-800">${label}</h3>
                </div>
                ${levels.length ? levels.map(level => `
                    <div class="lq-level-card rounded-2xl p-5 flex flex-col justify-between gap-4">
                        <div>
                            <h3 class="font-extrabold text-lg text-slate-800">${escapeHtml(level.title)}</h3>
                            <p class="lq-muted text-sm mt-1">${escapeHtml(level.description)}</p>
                            <p class="lq-subtle text-xs mt-2">${Number(level.questions_count) >= 5 ? '5 soal per sesi' : `Belum cukup soal (${escapeHtml(level.questions_count)}/5)`} · ${escapeHtml(level.time_limit)} detik/soal</p>
                        </div>
                        <button onclick="startGame(${Number(level.id)})" ${Number(level.questions_count) < 5 ? 'disabled' : ''} class="w-full bg-indigo-600 hover:bg-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed py-2.5 rounded-xl text-sm font-bold text-white">${Number(level.questions_count) >= 5 ? 'Mulai Level' : 'Tambahkan soal dulu'} <span aria-hidden="true">→</span></button>
                    </div>
                `).join('') : '<p class="lq-muted col-span-full text-sm">Belum ada permainan untuk tingkat kesulitan ini.</p>'}
            `;
        }

        function backToDifficultyChoices() {
            selectedDifficulty = null;
            renderDifficultyChoices();
        }

        async function startGame(levelId) {
            const name = document.getElementById('player-name').value.trim();
            if (!name) return alert('Masukkan nama pemain dulu!');

            const res = await fetch(`/game/levels/${levelId}/questions`);
            const data = await res.json();
            if (!res.ok) return alert(data.message || 'Level ini membutuhkan minimal 5 soal.');

            currentLevel = data.level;
            questions = data.questions;
            currentIndex = 0; score = 0; lives = 3; streak = 0; correctCount = 0;
            questionAttempts = [];

            document.getElementById('game-lobby').classList.add('hidden');
            document.getElementById('game-result').classList.add('hidden');
            document.getElementById('game-arena').classList.remove('hidden');
            showQuestion();
        }

        function showQuestion() {
            clearInterval(timerInterval);
            isSubmittingAnswer = false;
            document.getElementById('game-feedback').classList.add('hidden');

            const q = questions[currentIndex];
            timeLeft = currentLevel.time_limit;

            document.getElementById('hud-level').textContent = currentLevel.title;
            document.getElementById('hud-progress').textContent = `Soal ${currentIndex + 1} / ${questions.length}`;
            document.getElementById('hud-lives').textContent = lives;
            document.getElementById('hud-streak').textContent = streak;
            document.getElementById('hud-score').textContent = score;
            document.getElementById('hud-timer').textContent = timeLeft;

            document.getElementById('question-type').textContent = q.type === 'scramble' ? 'Susun Kalimat' : 'Pilihan Ganda Kosakata';
            document.getElementById('question-prompt').textContent = q.prompt_text;

            const scrambleArea = document.getElementById('scramble-area');
            const vocabArea = document.getElementById('vocab-area');

            if (q.type === 'scramble') {
                scrambleArea.classList.remove('hidden');
                vocabArea.classList.add('hidden');
                currentOptions = [...(q.options_json || [])];
                selectedWords = [];
                renderScramble();
            } else {
                scrambleArea.classList.add('hidden');
                vocabArea.classList.remove('hidden');
                vocabArea.replaceChildren();
                (q.options_json || []).forEach(option => {
                    const button = document.createElement('button');
                    button.type = 'button';
                    button.className = 'lq-answer-option border rounded-xl p-4 text-left font-bold transition';
                    button.textContent = option;
                    button.addEventListener('click', () => submitAnswer(option));
                    vocabArea.appendChild(button);
                });
            }

            timerInterval = setInterval(() => {
                timeLeft--;
                document.getElementById('hud-timer').textContent = timeLeft;
                if (timeLeft <= 0) {
                    clearInterval(timerInterval);
                    submitAnswer('');
                }
            }, 1000);
        }

        function renderScramble() {
            const selectedEl = document.getElementById('selected-words');
            const bankEl = document.getElementById('word-bank');

            selectedEl.innerHTML = selectedWords.length
                ? selectedWords.map(w => `<span class="bg-indigo-600 text-white px-3 py-1.5 rounded-lg text-sm font-bold">${escapeHtml(w)}</span>`).join('')
                : `<span class="lq-muted text-sm">Klik kata di bawah untuk menyusun kalimat...</span>`;

            bankEl.innerHTML = currentOptions.map((w, idx) => `
                <button onclick="pickWord(${idx})" class="lq-word-bank border rounded-lg px-3 py-1.5 text-sm font-bold">${escapeHtml(w)}</button>
            `).join('');
        }

        function pickWord(idx) {
            selectedWords.push(currentOptions[idx]);
            currentOptions.splice(idx, 1);
            renderScramble();
        }

        function resetScramble() {
            const q = questions[currentIndex];
            currentOptions = [...(q.options_json || [])];
            selectedWords = [];
            renderScramble();
        }

        async function submitAnswer(answer) {
            if (isSubmittingAnswer) return;
            isSubmittingAnswer = true;
            clearInterval(timerInterval);
            const q = questions[currentIndex];
            const remainingTime = Math.max(0, timeLeft);

            const res = await fetch('/game/check-answer', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify({
                    question_id: q.id,
                    answer,
                    remaining_time: remainingTime,
                    current_lives: lives,
                    current_streak: streak
                })
            });

            if (!res.ok) {
                isSubmittingAnswer = false;
                alert('Jawaban gagal diperiksa. Silakan coba lagi.');
                return;
            }

            const data = await res.json();
            questionAttempts.push({
                question_id: Number(q.id),
                question_number: currentIndex + 1,
                answer: answer ?? '',
                remaining_time: remainingTime
            });
            score += data.points_earned;
            lives = data.lives;
            streak = data.streak;
            if (data.is_correct) correctCount++;

            const fb = document.getElementById('game-feedback');
            fb.classList.remove('hidden');
            fb.className = data.is_correct
                ? 'p-4 rounded-xl text-sm font-medium bg-emerald-900/50 border border-emerald-700 text-emerald-300'
                : 'p-4 rounded-xl text-sm font-medium bg-rose-900/50 border border-rose-700 text-rose-300';
            fb.textContent = data.is_correct
                ? `Benar! +${data.points_earned} poin`
                : `Kurang tepat! Jawaban benar: "${data.correct_answer}"`;

            document.getElementById('hud-lives').textContent = lives;
            document.getElementById('hud-streak').textContent = streak;
            document.getElementById('hud-score').textContent = score;

            setTimeout(() => {
                if (data.status === 'game_over') {
                    finishGame('game_over');
                } else if (currentIndex + 1 >= questions.length) {
                    finishGame('completed');
                } else {
                    currentIndex++;
                    showQuestion();
                }
            }, 1200);
        }

        async function finishGame(status) {
            const playerName = document.getElementById('player-name').value.trim();
            const res = await fetch('/game/finish', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify({
                    player_name: playerName,
                    level_id: currentLevel.id,
                    score,
                    correct_count: correctCount,
                    status,
                    answers: questionAttempts
                })
            });

            if (!res.ok) alert('Hasil permainan gagal disimpan. Periksa koneksi sebelum bermain kembali.');

            document.getElementById('game-arena').classList.add('hidden');
            document.getElementById('game-result').classList.remove('hidden');
            document.getElementById('result-title').textContent = status === 'completed' ? 'Stage Clear! 🎉' : 'Game Over 😢';
            document.getElementById('result-subtitle').textContent = !res.ok
                ? 'Hasil permainan tidak tersimpan. Silakan hubungi guru sebelum bermain kembali.'
                : status === 'completed'
                    ? 'Hebat! Semua soal berhasil diselesaikan dan skor sudah tersimpan.'
                    : 'Nyawa habis. Jangan menyerah, coba lagi untuk pecahkan rekor!';
            document.getElementById('result-score').textContent = score;
            document.getElementById('result-correct').textContent = `${correctCount} / ${questions.length}`;
        }

        function backToLobby() {
            document.getElementById('game-result').classList.add('hidden');
            document.getElementById('game-lobby').classList.remove('hidden');
            loadLevels();
        }

        async function loadLeaderboard() {
            const res = await fetch('/game/leaderboard');
            const rows = await res.json();
            document.getElementById('leaderboard-body').innerHTML = rows.length ? rows.map((r, i) => `
                <tr>
                    <td class="py-3 px-4 font-bold text-indigo-400">#${i + 1}</td>
                    <td class="py-3 px-4 font-bold">${escapeHtml(r.player_name)}</td>
                    <td class="py-3 px-4 text-slate-500">${escapeHtml(r.level ? r.level.title : '-')}</td>
                    <td class="py-3 px-4 font-extrabold text-emerald-600">${escapeHtml(r.score)}</td>
                    <td class="py-3 px-4">${escapeHtml(r.correct_count)}</td>
                    <td class="py-3 px-4"><span class="text-xs px-2 py-1 rounded-full ${r.status === 'completed' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700'}">${escapeHtml(r.status)}</span></td>
                </tr>
            `).join('') : `<tr><td colspan="6" class="py-6 text-center text-slate-500">Belum ada riwayat skor.</td></tr>`;
        }

        async function loadStudentReports(page = 1) {
            if (!isTeacher) return;

            const body = document.getElementById('student-reports-body');
            body.innerHTML = '<tr><td colspan="6" class="py-6 text-center lq-muted">Memuat data siswa...</td></tr>';

            const res = await fetch(`/game/student-reports?page=${Number(page)}`);
            if (!res.ok) {
                body.innerHTML = '<tr><td colspan="6" class="py-6 text-center text-rose-600">Data siswa gagal dimuat.</td></tr>';
                return;
            }

            const result = await res.json();
            currentReportsPage = result.current_page;
            body.innerHTML = result.data.length ? result.data.map(session => {
                const attempts = session.question_attempts || [];
                const correctCount = attempts.filter(attempt => attempt.is_correct).length;
                const wrongCount = attempts.length - correctCount;
                const answerDetails = attempts.length
                    ? `<details class="min-w-[280px]">
                        <summary class="cursor-pointer font-bold text-indigo-600">${correctCount} benar · ${wrongCount} salah</summary>
                        <div class="mt-3 space-y-3">
                            ${attempts.map(attempt => `
                                <div class="rounded-lg border border-slate-200 p-3">
                                    <p class="font-bold ${attempt.is_correct ? 'text-emerald-700' : 'text-rose-700'}">
                                        Soal ${escapeHtml(attempt.question_number)} · ${attempt.is_correct ? 'Benar' : 'Salah'}
                                    </p>
                                    <p class="mt-1 text-slate-700">${escapeHtml(attempt.question_text)}</p>
                                    <p class="mt-1 text-slate-500">Jawaban siswa: ${escapeHtml(attempt.submitted_answer || 'Tidak menjawab')}</p>
                                    ${attempt.is_correct ? '' : `<p class="text-emerald-700">Jawaban benar: ${escapeHtml(attempt.correct_answer)}</p>`}
                                    <p class="mt-1 text-xs text-slate-400">Waktu menjawab: ${escapeHtml(attempt.time_spent_seconds)} detik</p>
                                </div>
                            `).join('')}
                        </div>
                    </details>`
                    : `<span class="text-xs text-slate-400">${escapeHtml(session.correct_count)} benar · rincian tidak tersedia untuk sesi lama</span>`;

                return `
                    <tr class="align-top">
                        <td class="py-3 px-3 font-bold">${escapeHtml(session.user?.name || session.player_name)}</td>
                        <td class="py-3 px-3">
                            <span class="font-bold">${escapeHtml(session.level?.title || '-')}</span>
                            <span class="block text-xs uppercase text-indigo-500">${escapeHtml(session.level?.difficulty || '')}</span>
                        </td>
                        <td class="py-3 px-3 text-slate-500">${escapeHtml(new Date(session.played_at).toLocaleString('id-ID'))}</td>
                        <td class="py-3 px-3 font-extrabold text-emerald-700">${escapeHtml(session.score)}</td>
                        <td class="py-3 px-3">${attempts.length ? `${correctCount} benar · ${wrongCount} salah` : escapeHtml(session.correct_count)}</td>
                        <td class="py-3 px-3">${answerDetails}</td>
                    </tr>
                `;
            }).join('') : '<tr><td colspan="6" class="py-6 text-center lq-muted">Belum ada riwayat permainan siswa.</td></tr>';

            document.getElementById('reports-page').textContent =
                `Halaman ${result.current_page} dari ${result.last_page}`;
            document.getElementById('reports-previous').disabled = result.current_page <= 1;
            document.getElementById('reports-next').disabled = result.current_page >= result.last_page;
        }

        // CRUD Admin
        async function loadAdminQuestions() {
            if (!isTeacher) return;
            const res = await fetch('/questions');
            const rows = await res.json();
            document.getElementById('questions-table-body').innerHTML = rows.map(q => `
                <tr>
                    <td class="py-3 px-3"><span class="text-xs uppercase px-2 py-1 rounded-full bg-indigo-50 text-indigo-700 font-bold">${escapeHtml(q.type)}</span></td>
                    <td class="py-3 px-3">${escapeHtml(q.prompt_text)}</td>
                    <td class="py-3 px-3 text-emerald-700">${escapeHtml(q.correct_answer)}</td>
                    <td class="py-3 px-3">{{ \App\Services\GameEngineService::POINTS_PER_CORRECT_ANSWER }}</td>
                    <td class="py-3 px-3 flex gap-2">
                        <button data-edit-question="${Number(q.id)}" class="text-xs bg-amber-50 hover:bg-amber-100 text-amber-700 px-3 py-1.5 rounded-lg font-bold">Edit</button>
                        <button data-delete-question="${Number(q.id)}" class="text-xs bg-rose-50 hover:bg-rose-100 text-rose-700 px-3 py-1.5 rounded-lg font-bold">Hapus</button>
                    </td>
                </tr>
            `).join('');

            document.querySelectorAll('[data-edit-question]').forEach(button => {
                button.addEventListener('click', () => {
                    const question = rows.find(row => row.id === Number(button.dataset.editQuestion));
                    if (question) editQuestion(question);
                });
            });
            document.querySelectorAll('[data-delete-question]').forEach(button => {
                button.addEventListener('click', () => deleteQuestion(Number(button.dataset.deleteQuestion)));
            });
        }

        const questionForm = document.getElementById('question-form');
        if (questionForm) {
            questionForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const id = document.getElementById('q-id').value;
                const rawOptions = document.getElementById('q-options').value;
                const payload = {
                    level_id: document.getElementById('q-level').value,
                    type: document.getElementById('q-type').value,
                    prompt_text: document.getElementById('q-prompt').value,
                    correct_answer: document.getElementById('q-answer').value,
                    base_points: parseInt(document.getElementById('q-points').value, 10),
                    options_json: rawOptions ? rawOptions.split(',').map(s => s.trim()).filter(Boolean) : []
                };

                const url = id ? `/questions/${id}` : '/questions';
                const method = id ? 'PUT' : 'POST';

                const res = await fetch(url, {
                    method,
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                    body: JSON.stringify(payload)
                });

                if (res.ok) {
                    resetQuestionForm();
                    loadAdminQuestions();
                } else {
                    alert('Gagal menyimpan soal. Periksa kembali isian form.');
                }
            });
        }

        function editQuestion(q) {
            document.getElementById('form-title').textContent = 'Edit Soal';
            document.getElementById('q-id').value = q.id;
            document.getElementById('q-level').value = q.level_id;
            document.getElementById('q-type').value = q.type;
            document.getElementById('q-prompt').value = q.prompt_text;
            document.getElementById('q-answer').value = q.correct_answer;
            document.getElementById('q-points').value = {{ \App\Services\GameEngineService::POINTS_PER_CORRECT_ANSWER }};
            document.getElementById('q-options').value = (q.options_json || []).join(', ');
        }

        function resetQuestionForm() {
            document.getElementById('form-title').textContent = 'Tambah Soal Baru';
            document.getElementById('q-id').value = '';
            document.getElementById('question-form').reset();
        }

        async function deleteQuestion(id) {
            if (!confirm('Hapus soal ini?')) return;
            await fetch(`/questions/${id}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': csrfToken }
            });
            loadAdminQuestions();
        }

        // Init
        switchTab(isTeacher ? 'admin' : 'play');
    </script>
</body>
</html>