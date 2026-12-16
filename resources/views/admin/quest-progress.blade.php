<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Progress Quest - Quest Manager</title>
    <!-- Font Awesome & Bootstrap 4 (Standar AdminLTE 3) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        body {
            font-family: 'Source Sans Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: #f4f6f9;
            color: #1f2d3d;
            min-height: 100vh;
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
        }

        .reward-box {
            background-color: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 0.25rem;
            padding: 0.5rem 0.85rem;
            font-size: 0.875rem;
            font-weight: 600;
            color: #1f2d3d;
            display: inline-block;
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

        .badge-status-completed {
            background-color: #e6f4ea;
            color: #1e7e34;
            border: 1px solid #c3e6cb;
            padding: 0.35em 0.75em;
            border-radius: 50rem;
            font-weight: 600;
            font-size: 0.8rem;
        }

        .badge-status-pending {
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeeba;
            padding: 0.35em 0.75em;
            border-radius: 50rem;
            font-weight: 600;
            font-size: 0.8rem;
        }

        .badge-status-ongoing {
            background-color: #e7f3ff;
            color: #0062cc;
            border: 1px solid #b8daff;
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
            <a href="{{ route('admin.dashboard') }}" class="brand-title">
                <i class="fas fa-shield-halved text-primary"></i>
                <span>Quest Manager</span>
                <span class="badge badge-primary ml-1" style="font-size: 0.7rem;">ADMIN</span>
            </a>

            <div>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary btn-sm font-weight-bold">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali ke Dashboard
                </a>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        <!-- Header & Breadcrumb -->
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
            <div>
                <h1 class="h4 font-weight-bold mb-1 text-dark">Progress Quest</h1>
                <p class="text-muted small mb-0">Setujui pengajuan member (cek QS Mingguan) atau selesaikan misi</p>
            </div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0 m-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-primary">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Progress Quest</li>
                </ol>
            </nav>
        </div>

        <!-- Card Detail Quest -->
        <div class="card card-adminlte">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <span class="small font-weight-bold text-primary">
                    <i class="fas fa-scroll mr-1"></i> Informasi Quest
                </span>
                <span class="badge badge-primary">{{ ucfirst($quest->status ?? 'Active') }}</span>
            </div>
            <div class="card-body">
                <h2 class="h5 font-weight-bold text-dark mb-2">{{ $quest->title }}</h2>
                <p class="text-muted mb-3">{{ $quest->description }}</p>

                @if ($quest->reward)
                    <div class="reward-box">
                        <i class="fas fa-gem text-primary mr-1"></i> Reward: {{ $quest->reward }}
                    </div>
                @endif
            </div>
        </div>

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

        <!-- Tabel Progress Pemain -->
        @if ($progress->count() > 0)
            <div class="card card-adminlte">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h3 class="card-title h6 font-weight-bold mb-0 text-dark">
                        <i class="fas fa-users text-primary mr-2"></i>Daftar Pemain
                    </h3>
                    <span class="badge badge-light border text-secondary">
                        {{ $progress->count() }} Pemain mengajukan/mengerjakan
                    </span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th class="pl-4">No.</th>
                                    <th>IGN (In-Game Name)</th>
                                    <th>Status</th>
                                    <th>Diajukan / Mulai</th>
                                    <th>Selesai Pada</th>
                                    <th class="text-right pr-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($progress as $index => $p)
                                    <tr>
                                        <td class="pl-4 text-muted">{{ $index + 1 }}</td>
                                        <td class="font-weight-bold text-dark">
                                            <i class="fas fa-user-circle text-primary mr-1"></i> {{ $p->ign }}
                                        </td>
                                        <td>
                                            @if ($p->completed_at)
                                                <span class="badge-status-completed">
                                                    <i class="fas fa-check-circle mr-1"></i> Selesai
                                                </span>
                                            @elseif ($p->status === 'pending')
                                                <span class="badge-status-pending">
                                                    <i class="fas fa-hourglass-half mr-1"></i> Menunggu Approval
                                                </span>
                                            @else
                                                <span class="badge-status-ongoing">
                                                    <i class="fas fa-spinner mr-1"></i> Sedang Dikerjakan
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-muted">
                                            {{ $p->started_at ? $p->started_at->format('d/m/Y H:i') : '-' }}
                                        </td>
                                        <td>
                                            @if ($p->completed_at)
                                                <span class="font-weight-bold text-dark">
                                                    {{ $p->completed_at->format('d/m/Y H:i') }}
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="text-right pr-4">
                                            @if ($p->status === 'pending' && ! $p->completed_at)
                                                <div class="d-inline-flex" style="gap: 6px;">
                                                    <form action="{{ route('admin.progress.approve', [$quest->id, $p->id]) }}" method="POST" class="d-inline m-0">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="btn btn-primary btn-sm font-weight-bold" onclick="return confirm('Setujui {{ $p->ign }} untuk mengambil quest ini?')">
                                                            <i class="fas fa-check mr-1"></i> Setujui
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('admin.progress.reject', [$quest->id, $p->id]) }}" method="POST" class="d-inline m-0">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-outline-danger btn-sm font-weight-bold" onclick="return confirm('Tolak pengajuan {{ $p->ign }}?')">
                                                            <i class="fas fa-times mr-1"></i> Tolak
                                                        </button>
                                                    </form>
                                                </div>
                                            @else
                                                <form action="{{ route('admin.progress.complete', [$quest->id, $p->id]) }}" method="POST" class="d-inline m-0">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger btn-sm font-weight-bold" onclick="return confirm('Tandai misi selesai dan hapus record ini?')">
                                                        <i class="fas fa-check mr-1"></i> Misi Selesai
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @else
            <div class="card card-adminlte">
                <div class="card-body text-center py-5 text-muted">
                    <i class="fas fa-inbox fa-3x text-primary mb-3"></i>
                    <h5 class="font-weight-bold text-dark">Belum Ada Progres</h5>
                    <p class="mb-0">Belum ada pemain yang mengajukan atau mengerjakan quest ini.</p>
                </div>
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
