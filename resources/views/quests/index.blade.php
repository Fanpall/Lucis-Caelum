<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quest Manager</title>
    <!-- Font Awesome & Bootstrap 4 (Standar AdminLTE 3) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <!-- Custom CSS Terpisah -->
    <link rel="stylesheet" href="{{ asset('css/quest-board.css') }}">
</head>
<body>
    @include('partials.page-transition')
    <div class="app-wrapper">
        <!-- Backdrop untuk Mobile -->
        <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

        <!-- LEFT SIDEBAR (AdminLTE Style) -->
        <aside class="main-sidebar">
            <!-- Brand Logo -->
            <a href="{{ route('quests.index') }}" class="brand-link">
                <span>⚔️ Quest Manager</span>
            </a>

            <!-- User Profile Panel -->
            <div class="user-panel">
                <div class="user-avatar">
                    @if(session('admin_logged_in'))
                        <i class="fas fa-crown"></i>
                    @elseif(session()->has('member_ign'))
                        <i class="fas fa-user-shield"></i>
                    @else
                        <i class="fas fa-eye"></i>
                    @endif
                </div>
                <div>
                    <div class="user-info-name">
                        {{ session('member_ign') ?? (session('admin_logged_in') ? 'Super Admin' : 'Pengunjung') }}
                    </div>
                    <div class="user-info-role">
                        @if(session('admin_logged_in'))
                            <span class="text-primary font-weight-bold">Administrator</span>
                        @elseif(session()->has('member_ign'))
                            Member Guild
                        @else
                            Mode Guest
                        @endif
                    </div>
                </div>
            </div>

            <!-- Menu Navigasi Kiri -->
            <nav class="sidebar-menu">
                <div class="nav-header-label">Menu Utama</div>

                <button type="button" class="sidebar-nav-link active sidebar-filter-trigger" data-filter="all">
                    <span class="sidebar-nav-left">
                        <i class="fas fa-th-large text-primary"></i>
                        <span>Quest Board</span>
                    </span>
                    <span class="badge badge-light text-primary">{{ $quests->count() }}</span>
                </button>

                @if(session()->has('member_ign'))
                    <button type="button" class="sidebar-nav-link sidebar-filter-trigger" data-filter="active">
                        <span class="sidebar-nav-left">
                            <i class="fas fa-fire text-primary"></i>
                            <span>Sedang Dikerjakan</span>
                        </span>
                        @if(isset($activeProgress) && $activeProgress->count() > 0)
                            <span class="badge badge-primary">{{ $activeProgress->count() }}</span>
                        @endif
                    </button>

                    <!-- Tombol Pintasan Lihat Peraturan Guild -->
                    <button type="button" class="sidebar-nav-link" data-toggle="modal" data-target="#guildRulesModal">
                        <span class="sidebar-nav-left">
                            <i class="fas fa-info-circle text-primary"></i>
                            <span>Peraturan Guild</span>
                        </span>
                    </button>
                @endif

                <button type="button" class="sidebar-nav-link sidebar-filter-trigger" data-filter="available">
                    <span class="sidebar-nav-left">
                        <i class="fas fa-scroll text-primary"></i>
                        <span>Daftar Misi</span>
                    </span>
                </button>

                @if(session('admin_logged_in'))
                    <div class="nav-header-label mt-3">Panel Admin</div>
                    <a href="{{ route('admin.dashboard') }}" class="sidebar-nav-link">
                        <span class="sidebar-nav-left">
                            <i class="fas fa-tachometer-alt text-primary"></i>
                            <span>Dashboard Admin</span>
                        </span>
                        <i class="fas fa-arrow-right small text-muted"></i>
                    </a>
                    <a href="{{ route('admin.create.quest') }}" class="sidebar-nav-link">
                        <span class="sidebar-nav-left">
                            <i class="fas fa-plus-circle text-primary"></i>
                            <span>Buat Quest Baru</span>
                        </span>
                    </a>
                @endif
            </nav>

            <!-- Sidebar Footer (Tombol Logout / Login) -->
            <div class="sidebar-footer">
                @if(session('admin_logged_in'))
                    <form action="{{ route('admin.logout') }}" method="POST" class="m-0" onsubmit="sessionStorage.removeItem('guild_rules_acknowledged')">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm btn-block font-weight-bold">
                            <i class="fas fa-sign-out-alt mr-1"></i> Logout
                        </button>
                    </form>
                @elseif(session()->has('member_ign'))
                    <form action="{{ route('member.logout') }}" method="POST" class="m-0" onsubmit="sessionStorage.removeItem('guild_rules_acknowledged')">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm btn-block font-weight-bold">
                            <i class="fas fa-sign-out-alt mr-1"></i> Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm btn-block font-weight-bold">
                        <i class="fas fa-sign-in-alt mr-1"></i> Login / Buat Akun
                    </a>
                @endif
            </div>
        </aside>

        <!-- CONTENT WRAPPER (KANAN) -->
        <div class="content-wrapper">
            <!-- Top Mini Bar -->
            <header class="top-bar mb-4">
                <div class="d-flex align-items-center" style="gap: 12px;">
                    <button type="button" class="sidebar-toggle-btn" id="sidebarToggleBtn" title="Buka/Tutup Menu">
                        <i class="fas fa-bars"></i>
                    </button>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb bg-transparent p-0 m-0 small">
                            <li class="breadcrumb-item"><a href="{{ route('quests.index') }}" class="text-primary font-weight-bold">Dashboard</a></li>
                            <li class="breadcrumb-item active text-muted" aria-current="page">Quest Board</li>
                        </ol>
                    </nav>
                </div>

                <div class="small text-muted d-none d-md-inline">
                    @if(session()->has('member_ign'))
                        Halo, <strong class="text-dark">{{ session('member_ign') }}</strong>
                    @else
                        Mode Guest
                    @endif
                </div>
            </header>

            <!-- Main Content Container -->
            <main class="container-fluid px-4 pb-5">
                <!-- Alerts -->
                @if ($message = session('success'))
                    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
                        <i class="fas fa-check-circle mr-2"></i> {{ $message }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                @if ($message = session('error'))
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0" role="alert">
                        <i class="fas fa-exclamation-circle mr-2"></i> {{ $message }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                <!-- Filter & Search Bar Card -->
                <div class="filter-bar-card">
                    <div class="row align-items-center">
                        <div class="col-md-7 mb-2 mb-md-0 d-flex flex-wrap" style="gap: 8px;">
                            <button type="button" class="btn filter-pill active" data-filter="all">Semua Quest</button>
                            @if(isset($activeProgress) && $activeProgress->count() > 0)
                                <button type="button" class="btn filter-pill" data-filter="active">
                                    Sedang Dikerjakan <span class="badge badge-primary ml-1">{{ $activeProgress->count() }}</span>
                                </button>
                            @endif
                            <button type="button" class="btn filter-pill" data-filter="available">Tersedia ({{ $quests->count() }})</button>
                        </div>
                        <div class="col-md-5">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-light border-right-0 text-muted">
                                        <i class="fas fa-search"></i>
                                    </span>
                                </div>
                                <input type="text" id="questSearchInput" class="form-control border-left-0" placeholder="Cari judul atau deskripsi quest...">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section: Daftar Quest Card Grid -->
                <section id="available-quests-section" class="mb-4">
                    @if ($quests->count() > 0)
                        <div class="row" id="questsGrid">
                            @foreach ($quests as $quest)
                                @php
                                    $isAlreadyTaken = isset($activeProgress) && $activeProgress->contains('quest_id', $quest->id);
                                    $currentCount = $quest->active_players_count ?? 0;
                                    $maxPlayers = $quest->max_players ?? 1;
                                    $isFull = $currentCount >= $maxPlayers;
                                @endphp
                                <div class="col-xl-4 col-md-6 mb-4 quest-item-col" data-title="{{ strtolower($quest->title) }}" data-desc="{{ strtolower($quest->description) }}">
                                    <div class="quest-card">
                                        <!-- Card Header -->
                                        <div class="quest-card-header">
                                            <span class="quest-category-label">
                                                <i class="fas fa-scroll text-primary"></i> Quest Board
                                            </span>
                                            <div class="card-tool-icons">
                                                <i class="fas fa-minus"></i>
                                                <i class="fas fa-expand-arrows-alt"></i>
                                            </div>
                                        </div>

                                        <!-- Card Body -->
                                        <div class="card-body pb-2">
                                            <h3 class="quest-title">{{ $quest->title }}</h3>

                                            <!-- Badges Status & Kuota Pemain -->
                                            <div class="quest-badges">
                                                <span class="badge-quest-primary">Quest Aktif</span>
                                                @if($isFull)
                                                    <span class="badge badge-danger px-2 py-1">
                                                        <i class="fas fa-users-slash mr-1"></i> Penuh ({{ $currentCount }}/{{ $maxPlayers }})
                                                    </span>
                                                @else
                                                    <span class="badge-quest-info">
                                                        <i class="fas fa-users mr-1"></i> Slot: {{ $currentCount }}/{{ $maxPlayers }} Pemain
                                                    </span>
                                                @endif
                                            </div>

                                            <p class="quest-description">{{ $quest->description }}</p>

                                            @if ($quest->reward)
                                                <div class="reward-box">
                                                    <div class="reward-box-label">Hadiah:</div>
                                                    <div class="reward-box-value">
                                                        <i class="fas fa-gem text-primary mr-1"></i> {{ $quest->reward }}
                                                    </div>
                                                </div>
                                            @endif

                                            <!-- Progress Visual -->
                                            <div class="mb-2">
                                                <div class="d-flex justify-content-between small text-muted mb-1">
                                                    <span>Progress: {{ $isAlreadyTaken ? '50%' : '0%' }}</span>
                                                    <span>{{ $isAlreadyTaken ? 'Sedang Dikerjakan' : ($isFull ? 'Slot Penuh' : 'Siap Diambil') }}</span>
                                                </div>
                                                <div class="progress" style="height: 6px; background-color: #e9ecef;">
                                                    <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $isAlreadyTaken ? '50%' : '0%' }};"></div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Card Footer -->
                                        <div class="quest-card-footer">
                                            @if(session()->has('member_ign'))
                                                @php
                                                    $memberQuest = isset($activeProgress) ? $activeProgress->firstWhere('quest_id', $quest->id) : null;
                                                @endphp
                                                @if($memberQuest && $memberQuest->status === 'pending')
                                                    <button type="button" class="btn btn-warning text-dark btn-block font-weight-bold" disabled>
                                                        <i class="fas fa-hourglass-half mr-1"></i> Menunggu Approval Admin
                                                    </button>
                                                @elseif($memberQuest && $memberQuest->status === 'approved')
                                                    <button type="button" class="btn btn-outline-primary btn-block font-weight-bold" disabled>
                                                        <i class="fas fa-spinner fa-spin mr-1"></i> Sedang Kamu Kerjakan
                                                    </button>
                                                @elseif($isFull)
                                                    <button type="button" class="btn btn-secondary btn-block font-weight-bold" disabled>
                                                        <i class="fas fa-ban mr-1"></i> Kuota Penuh ({{ $currentCount }}/{{ $maxPlayers }})
                                                    </button>
                                                @else
                                                    <form action="{{ route('quest.start', $quest->id) }}" method="POST" class="m-0">
                                                        @csrf
                                                        <button type="submit" class="btn btn-primary btn-block font-weight-bold">
                                                            <i class="fas fa-paper-plane mr-1"></i> Ajukan Ambil Quest
                                                        </button>
                                                    </form>
                                                @endif
                                            @elseif(session('admin_logged_in'))
                                                <a href="{{ route('admin.edit.quest', $quest->id) }}" class="btn btn-outline-primary btn-block font-weight-bold">
                                                    <i class="fas fa-edit mr-1"></i> Edit Quest (Admin)
                                                </a>
                                            @else
                                                <button type="button" class="btn btn-light border text-muted btn-block font-weight-bold" disabled title="Login untuk mengambil quest">
                                                    <i class="fas fa-lock mr-1"></i> Login untuk Mengambil Quest
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pesan jika hasil pencarian kosong -->
                        <div id="noSearchResults" class="card border-0 shadow-sm text-center py-5 d-none" style="border-top: 3px solid #007bff !important;">
                            <div class="card-body">
                                <i class="fas fa-search fa-2x text-primary mb-2"></i>
                                <h5 class="font-weight-bold text-dark">Quest tidak ditemukan</h5>
                                <p class="text-muted mb-0">Coba kata kunci pencarian lain.</p>
                            </div>
                        </div>
                    @else
                        <div class="card border-0 shadow-sm text-center py-5" style="border-top: 3px solid #007bff !important;">
                            <div class="card-body">
                                <i class="fas fa-scroll fa-3x text-primary mb-3"></i>
                                <h5 class="font-weight-bold text-dark">Belum Ada Quest</h5>
                                <p class="text-muted mb-0">Tidak ada quest yang tersedia saat ini. Silakan kembali lagi nanti!</p>
                            </div>
                        </div>
                    @endif
                </section>

                <!-- Section: Sedang Dikerjakan (Khusus Member Login) -->
                @if(session()->has('member_ign') && isset($activeProgress) && $activeProgress->count() > 0)
                    <section id="active-quests-section" class="mt-4 pt-3 border-top">
                        <div class="d-flex align-items-center mb-3">
                            <h2 class="h6 font-weight-bold text-uppercase text-primary mb-0">
                                <i class="fas fa-fire mr-2"></i>Sedang Dikerjakan ({{ session('member_ign') }})
                            </h2>
                        </div>
                        <div class="row">
                            @foreach($activeProgress as $p)
                                <div class="col-md-6 mb-3">
                                    <div class="active-quest-card d-flex justify-content-between align-items-center flex-wrap" style="gap: 12px;">
                                        <div>
                                            <div class="d-flex align-items-center mb-1" style="gap: 8px;">
                                                @if($p->status === 'pending')
                                                    <span class="badge badge-warning text-dark">Menunggu Approval</span>
                                                @else
                                                    <span class="badge badge-primary">Disetujui / Aktif</span>
                                                @endif
                                                <span class="font-weight-bold text-dark">{{ $p->quest->title ?? '—' }}</span>
                                            </div>
                                            <div class="small text-muted">
                                                <i class="fas fa-user text-primary mr-1"></i> IGN: <strong class="text-dark">{{ $p->ign }}</strong>
                                                <span class="mx-1">•</span>
                                                <i class="far fa-clock mr-1"></i> {{ $p->status === 'pending' ? 'Diajukan:' : 'Mulai:' }} {{ $p->started_at ? $p->started_at->format('Y-m-d H:i') : '-' }}
                                            </div>
                                        </div>
                                        <div>
                                            @if($p->status === 'approved')
                                                <form method="POST" action="{{ route('quest.progress.request_complete', $p->id) }}" class="m-0">
                                                    @csrf
                                                    <button type="submit" class="btn btn-primary btn-sm font-weight-bold px-3" onclick="return confirm('Tandai quest ini sudah selesai?')">
                                                        <i class="fas fa-check mr-1"></i> Selesai
                                                    </button>
                                                </form>
                                            @else
                                                <span class="small text-muted font-italic">Menunggu acc Admin</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif
            </main>
        </div>
    </div>

    <!-- Modal Peraturan Guild (Muncul Otomatis Saat Member Masuk) -->
    @if(session()->has('member_ign'))
        <div class="modal fade" id="guildRulesModal" tabindex="-1" role="dialog" aria-labelledby="guildRulesModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content border-0 shadow-lg" style="border-top: 4px solid #007bff !important; border-radius: 0.4rem;">
                    <div class="modal-header bg-white border-bottom">
                        <h5 class="modal-title font-weight-bold text-dark" id="guildRulesModalLabel">
                            <i class="fas fa-scroll text-primary mr-2"></i>Peraturan Pengambilan Quest
                        </h5>
                    </div>
                    <div class="modal-body p-4">
                        <div class="alert alert-primary bg-light border-primary text-dark mb-3" role="alert">
                            <div class="d-flex align-items-start" style="gap: 12px;">
                                <i class="fas fa-info-circle text-primary fa-lg mt-1"></i>
                                <div>
                                    <div class="font-weight-bold mb-1">Syarat Wajib Guild:</div>
                                    <p class="mb-0" style="font-size: 0.95rem;">
                                        <strong>"Quest akan diterima ketika sudah menyelesaikan QS Mingguan."</strong>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <ul class="small text-muted pl-3 mb-0">
                            <li class="mb-1">Setiap pengambilan quest akan masuk ke daftar antrean persetujuan (<strong>Approval Admin</strong>).</li>
                            <li class="mb-1">Admin akan memverifikasi apakah kamu sudah menyelesaikan <strong>QS Mingguan</strong> sebelum menyetujui quest.</li>
                            <li>Jika belum selesai, pengajuan quest dapat ditolak oleh Admin.</li>
                        </ul>
                    </div>
                    <div class="modal-footer bg-light border-top">
                        <button type="button" class="btn btn-primary btn-block font-weight-bold" data-dismiss="modal" id="acceptRulesBtn">
                            <i class="fas fa-check-circle mr-1"></i> Saya Mengerti & Lanjutkan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Script Sidebar Toggle, Search, Filter & Modal Peraturan -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // 1. Tampilkan Modal Peraturan Guild untuk Member
            const rulesModal = $('#guildRulesModal');
            if (rulesModal.length && !sessionStorage.getItem('guild_rules_acknowledged')) {
                rulesModal.modal('show');
            }

            const acceptBtn = document.getElementById('acceptRulesBtn');
            if (acceptBtn) {
                acceptBtn.addEventListener('click', function () {
                    sessionStorage.setItem('guild_rules_acknowledged', '1');
                });
            }

            // 2. Toggle Left Sidebar
            const toggleBtn = document.getElementById('sidebarToggleBtn');
            const backdrop = document.getElementById('sidebarBackdrop');

            if (toggleBtn) {
                toggleBtn.addEventListener('click', function () {
                    if (window.innerWidth < 992) {
                        document.body.classList.toggle('sidebar-open');
                    } else {
                        document.body.classList.toggle('sidebar-collapsed');
                    }
                });
            }

            if (backdrop) {
                backdrop.addEventListener('click', function () {
                    document.body.classList.remove('sidebar-open');
                });
            }

            // 3. Live Search
            const searchInput = document.getElementById('questSearchInput');
            const questCols = document.querySelectorAll('.quest-item-col');
            const noResults = document.getElementById('noSearchResults');

            if (searchInput) {
                searchInput.addEventListener('input', function () {
                    const query = this.value.toLowerCase().trim();
                    let visibleCount = 0;

                    questCols.forEach(function (col) {
                        const title = col.getAttribute('data-title') || '';
                        const desc = col.getAttribute('data-desc') || '';
                        if (title.includes(query) || desc.includes(query)) {
                            col.style.display = '';
                            visibleCount++;
                        } else {
                            col.style.display = 'none';
                        }
                    });

                    if (noResults) {
                        noResults.classList.toggle('d-none', visibleCount > 0 || questCols.length === 0);
                    }
                });
            }

            // 4. Sinkronisasi Filter (Sidebar & Filter Bar)
            const filterButtons = document.querySelectorAll('.filter-pill');
            const sidebarTriggers = document.querySelectorAll('.sidebar-filter-trigger');
            const activeSection = document.getElementById('active-quests-section');
            const availableSection = document.getElementById('available-quests-section');

            function applyFilter(filter) {
                filterButtons.forEach(b => b.classList.toggle('active', b.getAttribute('data-filter') === filter));
                sidebarTriggers.forEach(s => s.classList.toggle('active', s.getAttribute('data-filter') === filter));

                if (filter === 'all') {
                    if (activeSection) activeSection.style.display = '';
                    if (availableSection) availableSection.style.display = '';
                } else if (filter === 'active') {
                    if (activeSection) activeSection.style.display = '';
                    if (availableSection) availableSection.style.display = 'none';
                } else if (filter === 'available') {
                    if (activeSection) activeSection.style.display = 'none';
                    if (availableSection) availableSection.style.display = '';
                }

                // Tutup sidebar otomatis di mobile setelah klik menu
                document.body.classList.remove('sidebar-open');
            }

            filterButtons.forEach(btn => btn.addEventListener('click', () => applyFilter(btn.getAttribute('data-filter'))));
            sidebarTriggers.forEach(btn => btn.addEventListener('click', () => applyFilter(btn.getAttribute('data-filter'))));
        });
    </script>
</body>
</html>
