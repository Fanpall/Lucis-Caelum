<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Quest Manager</title>
    <!-- Font Awesome & Bootstrap 4 (Standar AdminLTE 3) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        body {
            font-family: 'Source Sans Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: #f4f6f9;
            color: #1f2d3d;
        }

        /* Top Navbar AdminLTE */
        .main-header {
            background-color: #ffffff;
            border-bottom: 1px solid #dee2e6;
            padding: 0.75rem 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
        }

        .brand-title {
            font-weight: 700;
            font-size: 1.25rem;
            color: #1f2d3d;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand-title:hover {
            color: #007bff;
            text-decoration: none;
        }

        /* AdminLTE Card Style */
        .card-adminlte {
            background-color: #ffffff;
            border: 0;
            border-top: 3px solid #007bff;
            border-radius: 0.375rem;
            box-shadow: 0 0 1px rgba(0, 0, 0, 0.125), 0 1px 3px rgba(0, 0, 0, 0.1);
            margin-bottom: 1.5rem;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card-adminlte-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 123, 255, 0.12);
        }

        /* Small Box / Info Box Stats */
        .info-box-custom {
            background: #ffffff;
            border-radius: 0.375rem;
            padding: 1.25rem;
            display: flex;
            align-items: center;
            box-shadow: 0 0 1px rgba(0, 0, 0, 0.125), 0 1px 3px rgba(0, 0, 0, 0.1);
            border-left: 4px solid #007bff;
            margin-bottom: 1.5rem;
        }

        .info-box-icon {
            width: 54px;
            height: 54px;
            border-radius: 0.375rem;
            background-color: rgba(0, 123, 255, 0.1);
            color: #007bff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-right: 1rem;
            flex-shrink: 0;
        }

        .info-box-text {
            font-size: 0.85rem;
            color: #6c757d;
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .info-box-number {
            font-size: 1.75rem;
            font-weight: 700;
            color: #1f2d3d;
            line-height: 1.2;
        }

        /* Progress Quest Card */
        .progress-card-link {
            text-decoration: none !important;
            color: inherit !important;
            display: block;
            height: 100%;
        }

        .reward-box {
            background-color: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 0.25rem;
            padding: 0.5rem 0.75rem;
            font-size: 0.875rem;
            color: #495057;
        }

        /* Table Styling */
        .table thead th {
            background-color: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
            color: #495057;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.4px;
        }

        .table td {
            vertical-align: middle;
        }

        .badge-status-active {
            background-color: #e6f4ea;
            color: #1e7e34;
            border: 1px solid #c3e6cb;
            padding: 0.35em 0.75em;
            border-radius: 50rem;
            font-weight: 600;
            font-size: 0.8rem;
        }

        .badge-status-inactive {
            background-color: #fce8e6;
            color: #bd2130;
            border: 1px solid #f5c6cb;
            padding: 0.35em 0.75em;
            border-radius: 50rem;
            font-weight: 600;
            font-size: 0.8rem;
        }
    </style>
</head>
<body>

    <!-- Top Navbar -->
    <nav class="main-header mb-4">
        <div class="container d-flex justify-content-between align-items-center flex-wrap" style="gap: 12px;">
            <a href="{{ route('quests.index') }}" class="brand-title">
                <i class="fas fa-shield-halved text-primary"></i>
                <span>Quest Manager</span>
                <span class="badge badge-primary ml-1" style="font-size: 0.7rem;">ADMIN</span>
            </a>

            <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
                <a href="{{ route('quests.index') }}" class="btn btn-outline-primary btn-sm font-weight-bold">
                    <i class="fas fa-users mr-1"></i> Lihat Public
                </a>
                <a href="{{ route('admin.create.quest') }}" class="btn btn-primary btn-sm font-weight-bold">
                    <i class="fas fa-plus mr-1"></i> Buat Quest Baru
                </a>
                <form action="{{ route('admin.logout') }}" method="POST" class="d-inline m-0">
                    @csrf
                    <button type="submit" class="btn btn-light border btn-sm font-weight-bold text-secondary">
                        <i class="fas fa-sign-out-alt mr-1"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        <!-- Content Header & Breadcrumb -->
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
            <div>
                <h1 class="h4 font-weight-bold mb-1 text-dark">Admin Dashboard</h1>
                <p class="text-muted small mb-0">Kelola quest dan pantau progres pemain</p>
            </div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0 m-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('quests.index') }}" class="text-primary">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Admin Dashboard</li>
                </ol>
            </nav>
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
        <div class="row">
            <div class="col-md-4">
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
            <div class="col-md-4">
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
            <div class="col-md-4">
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

        <!-- Section: Lihat Progress (Gaya Quest Card AdminLTE) -->
        <div class="mb-4">
            <div class="d-flex align-items-center mb-3">
                <h2 class="h6 font-weight-bold text-uppercase text-secondary mb-0">
                    <i class="fas fa-tasks text-primary mr-2"></i>Lihat Progress per Quest
                </h2>
            </div>

            <div class="row">
                @forelse ($quests as $quest)
                    <div class="col-lg-4 col-md-6 mb-3">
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
                                <th class="pl-4">Title</th>
                                <th>Deskripsi</th>
                                <th>Status</th>
                                <th>Reward</th>
                                <th class="text-right pr-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($quests as $quest)
                                <tr>
                                    <td class="pl-4 font-weight-bold text-dark">{{ $quest->title }}</td>
                                    <td class="text-muted">{{ Str::limit($quest->description, 50) }}</td>
                                    <td>
                                        <span class="badge-status-{{ $quest->status }}">
                                            {{ ucfirst($quest->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="reward-box d-inline-block py-1 px-2">
                                            <i class="fas fa-gift text-primary mr-1"></i> {{ $quest->reward ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="text-right pr-4">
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
                                <th class="pl-4">IGN</th>
                                <th>Role</th>
                                <th>Terdaftar Pada</th>
                                <th class="text-right pr-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($members as $member)
                                <tr>
                                    <td class="pl-4 font-weight-bold text-dark">
                                        <i class="fas fa-user-circle text-primary mr-1"></i> {{ $member->ign }}
                                    </td>
                                    <td>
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
                                    <td class="text-muted small">
                                        {{ $member->created_at ? $member->created_at->format('d/m/Y H:i') : '-' }}
                                    </td>
                                    <td class="text-right pr-4">
                                        <div class="d-inline-flex align-items-center" style="gap: 6px;">
                                            <form action="{{ route('admin.member.toggle_role', $member->id) }}" method="POST" class="d-inline m-0">
                                                @csrf
                                                @method('PATCH')
                                                @if ($member->role === 'admin')
                                                    <button type="submit" class="btn btn-outline-secondary btn-sm font-weight-bold" onclick="return confirm('Turunkan {{ $member->ign }} menjadi Member biasa?')">
                                                        <i class="fas fa-user mr-1"></i> Turunkan ke Member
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

    </div>

    <!-- Bootstrap JS untuk menutup alert -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
