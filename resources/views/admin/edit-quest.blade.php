<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Quest - Quest Manager</title>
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

        /* AdminLTE Form Card */
        .card-adminlte {
            background-color: #ffffff;
            border: 0;
            border-top: 3px solid #007bff;
            border-radius: 0.375rem;
            box-shadow: 0 0 1px rgba(0, 0, 0, 0.125), 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .form-label-custom {
            font-weight: 600;
            color: #343a40;
            font-size: 0.925rem;
            margin-bottom: 0.4rem;
        }

        .form-control {
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            font-size: 0.95rem;
            color: #1f2d3d;
            background-color: #ffffff;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }

        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.15);
        }

        textarea.form-control {
            min-height: 130px;
            resize: vertical;
        }

        .card-footer-custom {
            background-color: #f8f9fa;
            border-top: 1px solid #e9ecef;
            padding: 1rem 1.5rem;
            border-bottom-left-radius: 0.375rem;
            border-bottom-right-radius: 0.375rem;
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
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                <!-- Breadcrumb & Title -->
                <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                    <div>
                        <h1 class="h4 font-weight-bold mb-1 text-dark">Edit Quest</h1>
                        <p class="text-muted small mb-0">Ubah detail quest yang sudah ada</p>
                    </div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb bg-transparent p-0 m-0 small">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-primary">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Edit Quest</li>
                        </ol>
                    </nav>
                </div>

                <!-- Alert Validasi Error -->
                @if ($errors->any())
                    <div class="alert alert-danger shadow-sm border-0 mb-4" role="alert">
                        <div class="font-weight-bold mb-1">
                            <i class="fas fa-exclamation-triangle mr-1"></i> Terdapat kesalahan pada input:
                        </div>
                        <ul class="mb-0 pl-3 small">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Form Card AdminLTE -->
                <div class="card card-adminlte">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h3 class="card-title h6 font-weight-bold mb-0 text-dark">
                            <i class="fas fa-edit text-primary mr-2"></i>Form Edit Quest
                        </h3>
                        <span class="badge badge-light border text-secondary">ID #{{ $quest->id }}</span>
                    </div>

                    <form action="{{ route('admin.update.quest', $quest->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="card-body p-4">
                            <!-- Judul Quest -->
                            <div class="form-group mb-4">
                                <label for="title" class="form-label-custom">
                                    Judul Quest <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-light text-primary">
                                            <i class="fas fa-scroll"></i>
                                        </span>
                                    </div>
                                    <input 
                                        type="text" 
                                        class="form-control" 
                                        id="title" 
                                        name="title" 
                                        value="{{ old('title', $quest->title) }}"
                                        placeholder="Contoh: Kalahkan Goblin Hijau"
                                        required
                                        maxlength="100"
                                    >
                                </div>
                                <small class="form-text text-muted mt-1">
                                    Judul harus unik dan menarik (5–100 karakter).
                                </small>
                            </div>

                            <!-- Deskripsi Quest -->
                            <div class="form-group mb-4">
                                <label for="description" class="form-label-custom">
                                    Deskripsi Quest <span class="text-danger">*</span>
                                </label>
                                <textarea 
                                    class="form-control" 
                                    id="description" 
                                    name="description" 
                                    placeholder="Deskripsikan detail quest ini secara jelas..."
                                    required
                                    maxlength="1000"
                                >{{ old('description', $quest->description) }}</textarea>
                                <small class="form-text text-muted mt-1">
                                    Jelaskan apa yang harus dilakukan pemain (10–1000 karakter).
                                </small>
                            </div>

                            <div class="row">
                                <!-- Reward -->
                                <div class="col-md-7">
                                    <div class="form-group mb-4 mb-md-0">
                                        <label for="reward" class="form-label-custom">Reward</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-light text-primary">
                                                    <i class="fas fa-gem"></i>
                                                </span>
                                            </div>
                                            <input 
                                                type="text" 
                                                class="form-control" 
                                                id="reward" 
                                                name="reward" 
                                                value="{{ old('reward', $quest->reward) }}"
                                                placeholder="Contoh: 500 Gold + 100 Exp"
                                                maxlength="200"
                                            >
                                        </div>
                                        <small class="form-text text-muted mt-1">
                                            Opsional – Sebutkan reward yang akan didapat pemain.
                                        </small>
                                    </div>
                                </div>

                                <!-- Max Players -->
                                <div class="form-group">
                                    <label for="max_players" class="font-weight-bold text-dark">Kuota Maksimal Pemain <span class="text-danger">*</span></label>
                                    <select name="max_players" id="max_players" class="form-control" required>
                                        <option value="1" {{ old('max_players', $quest->max_players ?? 1) == 1 ? 'selected' : '' }}>1 Pemain (Solo)</option>
                                        <option value="2" {{ old('max_players', $quest->max_players ?? 1) == 2 ? 'selected' : '' }}>2 Pemain (Duo)</option>
                                        <option value="3" {{ old('max_players', $quest->max_players ?? 1) == 3 ? 'selected' : '' }}>3 Pemain (Trio)</option>
                                        <option value="4" {{ old('max_players', $quest->max_players ?? 1) == 4 ? 'selected' : '' }}>4 Pemain (Full Party)</option>
                                    </select>
                                </div>


                                <!-- Status -->
                                <div class="col-md-5">
                                    <div class="form-group mb-0">
                                        <label for="status" class="form-label-custom">
                                            Status <span class="text-danger">*</span>
                                        </label>
                                        <select class="form-control" id="status" name="status" required>
                                            <option value="active" {{ old('status', $quest->status) == 'active' ? 'selected' : '' }}>Aktif</option>
                                            <option value="inactive" {{ old('status', $quest->status) == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                                        </select>
                                        <small class="form-text text-muted mt-1">
                                            Pilih apakah quest ini akan tersedia atau tidak.
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card Footer Actions -->
                        <div class="card-footer-custom d-flex justify-content-between align-items-center flex-wrap" style="gap: 10px;">
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-light border font-weight-bold text-secondary px-4">
                                <i class="fas fa-arrow-left mr-1"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary font-weight-bold px-4">
                                <i class="fas fa-save mr-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
