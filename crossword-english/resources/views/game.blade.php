<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>LexiQuest — English Learning Game</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen font-sans">

    <!-- Navbar -->
    <nav class="bg-slate-900 border-b border-slate-800 px-6 py-4">
        <div class="max-w-5xl mx-auto flex flex-wrap justify-between items-center gap-4">
            <div class="flex items-center gap-2">
                <span class="bg-indigo-600 text-white font-bold px-3 py-1 rounded-lg">LQ</span>
                <h1 class="text-xl font-bold tracking-tight">LexiQuest <span class="text-indigo-400 text-sm font-normal">Proyek 2</span></h1>
            </div>
            <div class="flex gap-2">
                <button onclick="switchTab('play')" id="tab-play" class="px-4 py-2 rounded-lg text-sm font-medium bg-indigo-600 text-white">Main Game</button>
                <button onclick="switchTab('leaderboard')" id="tab-leaderboard" class="px-4 py-2 rounded-lg text-sm font-medium bg-slate-800 text-slate-300 hover:bg-slate-700">Leaderboard</button>
                <button onclick="switchTab('admin')" id="tab-admin" class="px-4 py-2 rounded-lg text-sm font-medium bg-slate-800 text-slate-300 hover:bg-slate-700">CRUD Soal</button>
            </div>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-6 py-8">

        <!-- ================= TAB 1: MAIN GAME ================= -->
        <section id="view-play" class="space-y-6">
            <!-- Setup Awal -->
            <div id="game-lobby" class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-6">
                <div>
                    <h2 class="text-2xl font-bold">Pilih Level & Mulai Bermain</h2>
                    <p class="text-slate-400 text-sm mt-1">Uji kemampuan kosakata dan susun kalimat bahasa Inggris kamu!</p>
                </div>

                <div>
                    <label class="block text-sm text-slate-300 mb-2">Nama Pemain</label>
                    <input type="text" id="player-name" placeholder="Masukkan nama kamu..." value="Zahran"
                        class="w-full max-w-sm bg-slate-950 border border-slate-700 rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-indigo-500">
                </div>

                <div id="levels-list" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <p class="text-slate-400 text-sm">Memuat daftar level...</p>
                </div>
            </div>

            <!-- Arena Permainan -->
            <div id="game-arena" class="hidden bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-6">
                <div class="flex flex-wrap justify-between items-center gap-4 border-b border-slate-800 pb-4">
                    <div class="flex items-center gap-4 text-sm">
                        <span id="hud-level" class="bg-indigo-900/60 text-indigo-300 px-3 py-1 rounded-full font-medium"></span>
                        <span id="hud-progress" class="text-slate-400"></span>
                    </div>
                    <div class="flex items-center gap-4 font-bold">
                        <span class="text-rose-400">Nyawa: <span id="hud-lives">3</span> ❤️</span>
                        <span class="text-amber-400">Streak: <span id="hud-streak">0</span> 🔥</span>
                        <span class="text-emerald-400">Skor: <span id="hud-score">0</span></span>
                        <span class="text-sky-400">Waktu: <span id="hud-timer">30</span>s</span>
                    </div>
                </div>

                <div class="space-y-4">
                    <span id="question-type" class="inline-block text-xs uppercase tracking-wider bg-slate-800 text-slate-300 px-2.5 py-1 rounded"></span>
                    <h3 id="question-prompt" class="text-xl font-semibold"></h3>

                    <!-- Area Jawaban Scramble -->
                    <div id="scramble-area" class="hidden space-y-4">
                        <div class="min-h-[56px] bg-slate-950 border border-slate-700 rounded-xl p-3 flex flex-wrap gap-2 items-center" id="selected-words">
                            <span class="text-slate-500 text-sm">Klik kata di bawah untuk menyusun kalimat...</span>
                        </div>
                        <div id="word-bank" class="flex flex-wrap gap-2"></div>
                        <div class="flex gap-3 pt-2">
                            <button onclick="submitAnswer(selectedWords.join(' '))" class="bg-indigo-600 hover:bg-indigo-500 px-6 py-2.5 rounded-lg font-medium">Cek Jawaban</button>
                            <button onclick="resetScramble()" class="bg-slate-800 hover:bg-slate-700 px-4 py-2.5 rounded-lg text-sm">Ulangi</button>
                        </div>
                    </div>

                    <!-- Area Jawaban Vocab -->
                    <div id="vocab-area" class="hidden grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2"></div>
                </div>

                <!-- Feedback -->
                <div id="game-feedback" class="hidden p-4 rounded-xl text-sm font-medium"></div>
            </div>

            <!-- Hasil Akhir -->
            <div id="game-result" class="hidden bg-slate-900 border border-slate-800 rounded-2xl p-8 text-center space-y-4">
                <h2 id="result-title" class="text-3xl font-bold"></h2>
                <p id="result-subtitle" class="text-slate-400"></p>
                <div class="flex justify-center gap-8 py-4">
                    <div>
                        <p class="text-xs text-slate-400 uppercase">Skor Akhir</p>
                        <p id="result-score" class="text-3xl font-bold text-emerald-400">0</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 uppercase">Jawaban Benar</p>
                        <p id="result-correct" class="text-3xl font-bold text-indigo-400">0</p>
                    </div>
                </div>
                <div class="flex justify-center gap-3">
                    <button onclick="backToLobby()" class="bg-indigo-600 hover:bg-indigo-500 px-6 py-2.5 rounded-lg font-medium">Main Lagi</button>
                    <button onclick="switchTab('leaderboard')" class="bg-slate-800 hover:bg-slate-700 px-6 py-2.5 rounded-lg font-medium">Lihat Leaderboard</button>
                </div>
            </div>
        </section>

        <!-- ================= TAB 2: LEADERBOARD ================= -->
        <section id="view-leaderboard" class="hidden bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-4">
            <h2 class="text-2xl font-bold">Top 10 Leaderboard</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-800 text-slate-400 text-sm">
                            <th class="py-3 px-4">#</th>
                            <th class="py-3 px-4">Pemain</th>
                            <th class="py-3 px-4">Level</th>
                            <th class="py-3 px-4">Skor</th>
                            <th class="py-3 px-4">Benar</th>
                            <th class="py-3 px-4">Status</th>
                        </tr>
                    </thead>
                    <tbody id="leaderboard-body" class="divide-y divide-slate-800 text-sm"></tbody>
                </table>
            </div>
        </section>

        <!-- ================= TAB 3: CRUD BANK SOAL ================= -->
        <section id="view-admin" class="hidden space-y-6">
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-4">
                <h2 id="form-title" class="text-xl font-bold">Tambah Soal Baru</h2>
                <form id="question-form" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <input type="hidden" id="q-id">
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Level</label>
                        <select id="q-level" required class="w-full bg-slate-950 border border-slate-700 rounded-lg px-3 py-2 text-sm"></select>
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Tipe Soal</label>
                        <select id="q-type" required class="w-full bg-slate-950 border border-slate-700 rounded-lg px-3 py-2 text-sm">
                            <option value="vocab">Vocab (Pilihan Ganda)</option>
                            <option value="scramble">Scramble (Susun Kalimat)</option>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs text-slate-400 mb-1">Pertanyaan / Petunjuk</label>
                        <input type="text" id="q-prompt" required placeholder="Contoh: What is the meaning of 'Schedule'?"
                            class="w-full bg-slate-950 border border-slate-700 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Kunci Jawaban</label>
                        <input type="text" id="q-answer" required placeholder="Contoh: Jadwal"
                            class="w-full bg-slate-950 border border-slate-700 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Poin Dasar</label>
                        <input type="number" id="q-points" value="100" min="10" required
                            class="w-full bg-slate-950 border border-slate-700 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs text-slate-400 mb-1">Opsi / Potongan Kata (pisahkan dengan koma)</label>
                        <input type="text" id="q-options" placeholder="Contoh: Jadwal, Tugas, Ruangan, Dosen"
                            class="w-full bg-slate-950 border border-slate-700 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div class="md:col-span-2 flex gap-2">
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 px-5 py-2 rounded-lg text-sm font-medium">Simpan Soal</button>
                        <button type="button" onclick="resetQuestionForm()" class="bg-slate-800 hover:bg-slate-700 px-4 py-2 rounded-lg text-sm">Batal</button>
                    </div>
                </form>
            </div>

            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-4">
                <h2 class="text-xl font-bold">Daftar Bank Soal</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="border-b border-slate-800 text-slate-400">
                                <th class="py-3 px-3">Tipe</th>
                                <th class="py-3 px-3">Pertanyaan</th>
                                <th class="py-3 px-3">Jawaban</th>
                                <th class="py-3 px-3">Poin</th>
                                <th class="py-3 px-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="questions-table-body" class="divide-y divide-slate-800"></tbody>
                    </table>
                </div>
            </div>
        </section>

    </main>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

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

        function switchTab(tab) {
            ['play', 'leaderboard', 'admin'].forEach(t => {
                document.getElementById(`view-${t}`).classList.toggle('hidden', t !== tab);
                const btn = document.getElementById(`tab-${t}`);
                btn.className = t === tab
                    ? 'px-4 py-2 rounded-lg text-sm font-medium bg-indigo-600 text-white'
                    : 'px-4 py-2 rounded-lg text-sm font-medium bg-slate-800 text-slate-300 hover:bg-slate-700';
            });
            if (tab === 'leaderboard') loadLeaderboard();
            if (tab === 'admin') { loadLevels(); loadAdminQuestions(); }
            if (tab === 'play') loadLevels();
        }

        async function loadLevels() {
            const res = await fetch('/game/levels');
            const levels = await res.json();
            const listEl = document.getElementById('levels-list');
            const selectEl = document.getElementById('q-level');

            listEl.innerHTML = levels.map(l => `
                <div class="bg-slate-950 border border-slate-800 rounded-xl p-5 flex flex-col justify-between gap-4">
                    <div>
                        <div class="flex justify-between items-center mb-1">
                            <h3 class="font-bold text-lg">${l.title}</h3>
                            <span class="text-xs uppercase px-2 py-0.5 rounded bg-indigo-900/60 text-indigo-300">${l.difficulty}</span>
                        </div>
                        <p class="text-slate-400 text-sm">${l.description ?? ''}</p>
                        <p class="text-xs text-slate-500 mt-2">${l.questions_count} soal • ${l.time_limit} detik/soal</p>
                    </div>
                    <button onclick="startGame(${l.id})" class="w-full bg-indigo-600 hover:bg-indigo-500 py-2 rounded-lg text-sm font-medium">Mulai Level</button>
                </div>
            `).join('');

            selectEl.innerHTML = levels.map(l => `<option value="${l.id}">${l.title}</option>`).join('');
        }

        async function startGame(levelId) {
            const name = document.getElementById('player-name').value.trim();
            if (!name) return alert('Masukkan nama pemain dulu!');

            const res = await fetch(`/game/levels/${levelId}/questions`);
            const data = await res.json();
            if (!data.questions.length) return alert('Level ini belum memiliki soal.');

            currentLevel = data.level;
            questions = data.questions;
            currentIndex = 0; score = 0; lives = 3; streak = 0; correctCount = 0;

            document.getElementById('game-lobby').classList.add('hidden');
            document.getElementById('game-result').classList.add('hidden');
            document.getElementById('game-arena').classList.remove('hidden');
            showQuestion();
        }

        function showQuestion() {
            clearInterval(timerInterval);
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
                vocabArea.innerHTML = (q.options_json || []).map(opt => `
                    <button onclick="submitAnswer('${opt.replace(/'/g, "\\'")}')"
                        class="bg-slate-950 hover:bg-indigo-600/30 border border-slate-700 hover:border-indigo-500 rounded-xl p-4 text-left font-medium transition">
                        ${opt}
                    </button>
                `).join('');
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
                ? selectedWords.map(w => `<span class="bg-indigo-600 px-3 py-1.5 rounded-lg text-sm font-medium">${w}</span>`).join('')
                : `<span class="text-slate-500 text-sm">Klik kata di bawah untuk menyusun kalimat...</span>`;

            bankEl.innerHTML = currentOptions.map((w, idx) => `
                <button onclick="pickWord(${idx})" class="bg-slate-800 hover:bg-slate-700 px-3 py-1.5 rounded-lg text-sm font-medium">${w}</button>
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
            clearInterval(timerInterval);
            const q = questions[currentIndex];

            const res = await fetch('/game/check-answer', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify({
                    question_id: q.id,
                    answer,
                    remaining_time: Math.max(0, timeLeft),
                    current_lives: lives,
                    current_streak: streak
                })
            });

            const data = await res.json();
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
            await fetch('/game/finish', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify({
                    player_name: playerName,
                    level_id: currentLevel.id,
                    score,
                    correct_count: correctCount,
                    status
                })
            });

            document.getElementById('game-arena').classList.add('hidden');
            document.getElementById('game-result').classList.remove('hidden');
            document.getElementById('result-title').textContent = status === 'completed' ? 'Stage Clear! 🎉' : 'Game Over 😢';
            document.getElementById('result-subtitle').textContent = status === 'completed'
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
                    <td class="py-3 px-4 font-medium">${r.player_name}</td>
                    <td class="py-3 px-4 text-slate-400">${r.level ? r.level.title : '-'}</td>
                    <td class="py-3 px-4 font-bold text-emerald-400">${r.score}</td>
                    <td class="py-3 px-4">${r.correct_count}</td>
                    <td class="py-3 px-4"><span class="text-xs px-2 py-0.5 rounded ${r.status === 'completed' ? 'bg-emerald-900/50 text-emerald-300' : 'bg-rose-900/50 text-rose-300'}">${r.status}</span></td>
                </tr>
            `).join('') : `<tr><td colspan="6" class="py-6 text-center text-slate-500">Belum ada riwayat skor.</td></tr>`;
        }

        // CRUD Admin
        async function loadAdminQuestions() {
            const res = await fetch('/questions');
            const rows = await res.json();
            document.getElementById('questions-table-body').innerHTML = rows.map(q => `
                <tr>
                    <td class="py-3 px-3"><span class="text-xs uppercase px-2 py-0.5 rounded bg-slate-800">${q.type}</span></td>
                    <td class="py-3 px-3">${q.prompt_text}</td>
                    <td class="py-3 px-3 text-emerald-400">${q.correct_answer}</td>
                    <td class="py-3 px-3">${q.base_points}</td>
                    <td class="py-3 px-3 flex gap-2">
                        <button onclick='editQuestion(${JSON.stringify(q).replace(/'/g, "&#39;")})' class="text-xs bg-amber-600/80 hover:bg-amber-600 px-2.5 py-1 rounded">Edit</button>
                        <button onclick="deleteQuestion(${q.id})" class="text-xs bg-rose-600/80 hover:bg-rose-600 px-2.5 py-1 rounded">Hapus</button>
                    </td>
                </tr>
            `).join('');
        }

        document.getElementById('question-form').addEventListener('submit', async (e) => {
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

        function editQuestion(q) {
            document.getElementById('form-title').textContent = 'Edit Soal';
            document.getElementById('q-id').value = q.id;
            document.getElementById('q-level').value = q.level_id;
            document.getElementById('q-type').value = q.type;
            document.getElementById('q-prompt').value = q.prompt_text;
            document.getElementById('q-answer').value = q.correct_answer;
            document.getElementById('q-points').value = q.base_points;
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
        loadLevels();
    </script>
</body>
</html>