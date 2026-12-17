<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Quest Manager</title>
    <!-- Font Awesome & Bootstrap 4 (Standar AdminLTE 3) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <!-- Custom CSS Terpisah (Sama seperti halaman index) -->
    <link rel="stylesheet" href="{{ asset('css/quest-board.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
</head>
<body>
    @include('partials.page-transition')
    <div class="app-wrapper">
        <!-- Backdrop untuk Mobile -->
        <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

        <!-- LEFT SIDEBAR (Sama seperti halaman index) -->
        <aside class="main-sidebar">
            <!-- Brand Logo -->
            <a href="{{ route('quests.index') }}" class="brand-link">
                <span>⚔️ Quest Manager</span>
            </a>

            <!-- User Profile Panel -->
            <div class="user-panel">
                <div class="user-avatar">
                    <i class="fas fa-crown"></i>
                </div>
                <div>
                    <div class="user-info-name">
                        {{ session('member_ign') ?? 'Super Admin' }}
                    </div>
                    <div class="user-info-role">
                        <span class="text-primary font-weight-bold">Administrator</span>
                    </div>
                </div>
            </div>

            <!-- Menu Navigasi Kiri -->
            <nav class="sidebar-menu">
                <div class="nav-header-label">Menu Utama</div>
                <a href="{{ route('quests.index') }}" class="sidebar-nav-link">
                    <span class="sidebar-nav-left">
                        <i class="fas fa-th-large text-primary"></i>
                        <span>Lihat Quest Board</span>
                    </span>
                </a>

                <div class="nav-header-label mt-3">Panel Admin</div>
                <a href="{{ route('admin.dashboard') }}" class="sidebar-nav-link active">
                    <span class="sidebar-nav-left">
                        <i class="fas fa-tachometer-alt text-primary"></i>
                        <span>Dashboard Admin</span>
                    </span>
                </a>
                <a href="{{ route('admin.create.quest') }}" class="sidebar-nav-link">
                    <span class="sidebar-nav-left">
                        <i class="fas fa-plus-circle text-primary"></i>
                        <span>Buat Quest Baru</span>
                    </span>
                </a>
            </nav>

            <!-- Sidebar Footer (Logout) -->
            <div class="sidebar-footer">
                <form action="{{ route('admin.logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm btn-block font-weight-bold">
                        <i class="fas fa-sign-out-alt mr-1"></i> Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- CONTENT WRAPPER (KANAN) -->
        <div class="content-wrapper">
            <!-- Top Mini Bar (Sama seperti halaman index) -->
            <header class="top-bar mb-4">
                <div class="d-flex align-items-center" style="gap: 12px;">
                    <button type="button" class="sidebar-toggle-btn" id="sidebarToggleBtn" title="Buka/Tutup Menu">
                        <i class="fas fa-bars"></i>
                    </button>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb bg-transparent p-0 m-0 small">
                            <li class="breadcrumb-item"><a href="{{ route('quests.index') }}" class="text-primary font-weight-bold">Home</a></li>
                            <li class="breadcrumb-item active text-muted" aria-current="page">Admin Dashboard</li>
                        </ol>
                    </nav>
                </div>

                <div class="d-flex align-items-center" style="gap: 8px;">
                    <a href="{{ route('admin.create.quest') }}" class="btn btn-primary btn-sm font-weight-bold">
                        <i class="fas fa-plus mr-1"></i> <span class="d-none d-sm-inline">Buat Quest Baru</span>
                    </a>
                </div>
            </header>

            <!-- Main Content Container -->
            <main class="container-fluid px-3 px-md-4 pb-5">
                <!-- Heading -->
                <div class="mb-3">
                    <h1 class="h4 font-weight-bold mb-1 text-dark">Admin Dashboard</h1>
                    <p class="text-muted small mb-0">Kelola quest dan pantau progres pemain</p>
                </div>

                <!-- Alert Message -->
                @if ($message = session('success'))
                    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
                        <i class="fas fa-check-circle mr-2"></i> {{ $message }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                <!-- Stats Row -->
                <div class="row mb-2">
                    <div class="col-12 col-md-4">
                        <div class="info-box-custom">
                            <div class="info-box-icon">
                                <i class="fas fa-scroll"></i>
                            </div>
                            <div>
                                <div class="info-box-text">Total Quest</div>
                                <div class="info-box-number">{{ $quests->count() }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="info-box-custom">
                            <div class="info-box-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <div>
                                <div class="info-box-text">Total Pemain Aktif</div>
                                <div class="info-box-number">{{ $totalPlayers }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="info-box-custom">
                            <div class="info-box-icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <div>
                                <div class="info-box-text">Total Progress Quest</div>
                                <div class="info-box-number">{{ $totalProgress }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section: Lihat Progress per Quest -->
                <div class="mb-4">
                    <div class="d-flex align-items-center mb-3">
                        <h2 class="h6 font-weight-bold text-uppercase text-secondary mb-0">
                            <i class="fas fa-tasks text-primary mr-2"></i>Lihat Progress per Quest
                        </h2>
                    </div>

                    <div class="row">
                        @forelse ($quests as $quest)
                            <div class="col-12 col-md-6 col-lg-4 mb-3">
                                <a href="{{ route('admin.progress.quest', $quest->id) }}" class="progress-card-link">
                                    <div class="card card-adminlte card-adminlte-hover h-100 mb-0">
                                        <div class="card-header bg-white border-bottom-0 pt-3 pb-1 d-flex justify-content-between align-items-center">
                                            <span class="small font-weight-bold text-primary">
                                                <i class="fas fa-flag mr-1"></i> Quest Board
                                            </span>
                                            <span class="badge badge-light border text-secondary">
                                                {{ $quest->progress_count }} record
                                            </span>
                                        </div>
                                        <div class="card-body pt-2 pb-3 d-flex flex-column justify-content-between">
                                            <div>
                                                <h5 class="card-title font-weight-bold text-dark mb-2">{{ $quest->title }}</h5>
                                                <p class="card-text text-muted small mb-3">
                                                    {{ Str::limit($quest->description, 75) }}
                                                </p>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                                <span class="small text-muted">Status: <strong class="text-dark">{{ ucfirst($quest->status) }}</strong></span>
                                                <span class="btn btn-primary btn-xs px-2 py-1 font-weight-bold" style="font-size: 0.78rem;">
                                                    Lihat Detail <i class="fas fa-arrow-right ml-1"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="card card-adminlte">
                                    <div class="card-body text-center text-muted py-4">
                                        <i class="fas fa-inbox fa-2x mb-2 text-primary"></i>
                                        <p class="mb-0">Belum ada quest tersedia untuk progress.</p>
                                    </div>
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Section: Daftar Quest Table -->
                <div class="card card-adminlte">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                        <h3 class="card-title h6 font-weight-bold mb-0 text-dark">
                            <i class="fas fa-list-ul text-primary mr-2"></i>Daftar Quest
                        </h3>
                        <span class="badge badge-primary">{{ $quests->count() }} Quest</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th class="pl-3 pl-md-4">Title</th>
                                        <th>Deskripsi</th>
                                        <th>Status</th>
                                        <th>Reward</th>
                                        <th class="text-right pr-3 pr-md-4">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($quests as $quest)
                                        <tr>
                                            <td class="pl-3 pl-md-4 font-weight-bold text-dark text-nowrap">{{ $quest->title }}</td>
                                            <td class="text-muted" style="min-width: 180px;">{{ Str::limit($quest->description, 50) }}</td>
                                            <td>
                                                <span class="badge-status-{{ $quest->status }}">
                                                    {{ ucfirst($quest->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="reward-box d-inline-block">
                                                    <i class="fas fa-gift text-primary mr-1"></i> {{ $quest->reward ?? '-' }}
                                                </span>
                                            </td>
                                            <td class="text-right pr-3 pr-md-4 text-nowrap">
                                                <div class="d-inline-flex" style="gap: 6px;">
                                                    <a href="{{ route('admin.edit.quest', $quest->id) }}" class="btn btn-outline-primary btn-sm font-weight-bold">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </a>
                                                    <form action="{{ route('admin.delete.quest', $quest->id) }}" method="POST" class="d-inline m-0">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-outline-danger btn-sm font-weight-bold" onclick="return confirm('Hapus quest ini?')">
                                                            <i class="fas fa-trash"></i> Hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-5 text-muted">
                                                Belum ada quest. <a href="{{ route('admin.create.quest') }}" class="text-primary font-weight-bold">Buat sekarang</a>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Section: Kelola Member & Role Admin -->
                <div class="card card-adminlte mt-4">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                        <h3 class="card-title h6 font-weight-bold mb-0 text-dark">
                            <i class="fas fa-user-shield text-primary mr-2"></i>Kelola Member Guild
                        </h3>
                        <span class="badge badge-primary">{{ $members->count() }} Akun</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th class="pl-3 pl-md-4">IGN</th>
                                        <th>Role</th>
                                        <th>Terdaftar Pada</th>
                                        <th class="text-right pr-3 pr-md-4">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($members as $member)
                                        <tr>
                                            <td class="pl-3 pl-md-4 font-weight-bold text-dark text-nowrap">
                                                <i class="fas fa-user-circle text-primary mr-1"></i> {{ $member->ign }}
                                            </td>
                                            <td class="text-nowrap">
                                                @if ($member->role === 'admin')
                                                    <span class="badge badge-primary px-2 py-1">
                                                        <i class="fas fa-crown mr-1"></i> Admin
                                                    </span>
                                                @else
                                                    <span class="badge badge-light border text-secondary px-2 py-1">
                                                        Member
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="text-muted small text-nowrap">
                                                {{ $member->created_at ? $member->created_at->format('d/m/Y H:i') : '-' }}
                                            </td>
                                            <td class="text-right pr-3 pr-md-4 text-nowrap">
                                                <div class="d-inline-flex align-items-center" style="gap: 6px;">
                                                    <form action="{{ route('admin.member.toggle_role', $member->id) }}" method="POST" class="d-inline m-0">
                                                        @csrf
                                                        @method('PATCH')
                                                        @if ($member->role === 'admin')
                                                            <button type="submit" class="btn btn-outline-secondary btn-sm font-weight-bold" onclick="return confirm('Turunkan {{ $member->ign }} menjadi Member biasa?')">
                                                                <i class="fas fa-user mr-1"></i> Turunkan
                                                            </button>
                                                        @else
                                                            <button type="submit" class="btn btn-outline-primary btn-sm font-weight-bold" onclick="return confirm('Angkat {{ $member->ign }} menjadi Admin?')">
                                                                <i class="fas fa-user-shield mr-1"></i> Jadikan Admin
                                                            </button>
                                                        @endif
                                                    </form>

                                                    @if (!session()->has('member_id'))
                                                        <form action="{{ route('admin.member.delete', $member->id) }}" method="POST" class="d-inline m-0">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-outline-danger btn-sm font-weight-bold" onclick="return confirm('Yakin ingin menghapus akun {{ $member->ign }} secara permanen?')">
                                                                <i class="fas fa-trash-alt mr-1"></i> Hapus
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-4 text-muted">
                                                Belum ada member yang mendaftar.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Script Toggle Sidebar (Sama seperti halaman index) -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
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
        });
    </script>
</body>
</html>
