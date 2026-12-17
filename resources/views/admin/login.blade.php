<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Quest Manager</title>
    <!-- Font Awesome & Bootstrap 4 (Standar AdminLTE 3) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        body {
            font-family: 'Source Sans Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: #f4f6f9;
            color: #1f2d3d;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }

        .login-box {
            width: 100%;
            max-width: 430px;
        }

        .login-logo {
            text-align: center;
            margin-bottom: 1.25rem;
        }

        .login-logo span {
            font-size: 1.75rem;
            font-weight: 700;
            color: #1f2d3d;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        /* AdminLTE Login Card */
        .card-adminlte {
            background-color: #ffffff;
            border: 0;
            border-top: 3px solid #007bff;
            border-radius: 0.375rem;
            box-shadow: 0 0 1px rgba(0, 0, 0, 0.125), 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        /* Nav Tabs Custom */
        .nav-tabs-custom .nav-link {
            border: 0;
            border-bottom: 2px solid transparent;
            color: #6c757d;
            font-weight: 600;
            padding: 0.85rem 1rem;
            transition: all 0.2s;
        }

        .nav-tabs-custom .nav-link.active {
            color: #007bff;
            border-bottom: 2px solid #007bff;
            background-color: transparent;
        }

        .form-control {
            border: 1px solid #ced4da;
            font-size: 0.95rem;
            height: calc(2.4rem + 2px);
        }

        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.15);
        }

        .input-group-text {
            background-color: #f8f9fa;
            border-color: #ced4da;
            color: #6c757d;
        }

        .card-footer-custom {
            background-color: #f8f9fa;
            border-top: 1px solid #e9ecef;
            padding: 1rem 1.25rem;
            border-bottom-left-radius: 0.375rem;
            border-bottom-right-radius: 0.375rem;
        }

        /* Loading Overlay */
        .loading-overlay {
            position: fixed;
            inset: 0;
            background: #F3F4F6;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .loading-inner {
            width: min(100%, 360px);
            padding: 1rem;
            text-align: center;
        }

        .loading-logo-frame {
            position: relative;
            width: 260px;
            height: 260px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .loading-tori,
        .loading-naga {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            opacity: 0;
            display: block;
            max-width: 100%;
        }

        .loading-tori {
            width: 180px;
            animation: toriFadeIn 0.9s ease-out 0.2s forwards;
            filter: drop-shadow(0 18px 30px rgba(15, 23, 42, 0.15));
        }

        .loading-naga {
            width: 220px;
            top: 45%;
            transform: translateX(-50%) translateY(-160px);
            animation: nagaDrop 1s ease-out 0.9s forwards;
            filter: drop-shadow(0 18px 30px rgba(14, 60, 110, 0.28));
        }

        .loading-text-wrap {
            margin-top: 1.5rem;
            width: 100%;
            overflow: hidden;
        }

        .loading-text {
            width: 100%;
            display: block;
            opacity: 0;
            transform: translateX(-24px);
            animation: textFadeIn 1s ease-out 1.8s forwards;
            filter: drop-shadow(0 0 18px rgba(255, 255, 255, 0.8));
        }

        @keyframes toriFadeIn {
            from { opacity: 0; transform: translateX(-50%) scale(0.84); }
            to { opacity: 1; transform: translateX(-50%) scale(1); }
        }

        @keyframes nagaDrop {
            from { opacity: 0; transform: translateX(-50%) translateY(-140px); }
            to { opacity: 1; transform: translateX(-50%) translateY(-55%); }
        }

        @keyframes textFadeIn {
            from { opacity: 0; transform: translateX(-24px); }
            to { opacity: 1; transform: translateX(0); }
        }
    </style>
</head>
<body>

    @include('partials.page-transition')
    <div class="login-box">
        <!-- Brand Logo -->
        <div class="login-logo">
            <span>
                <i class="fas fa-shield-halved text-primary"></i>
                <span>Quest Manager</span>
            </span>
        </div>

        <!-- Card Utama -->
        <div class="card card-adminlte">
            <!-- Tab Navigasi Login / Buat Akun -->
            <div class="card-header bg-white p-0 border-bottom">
                <ul class="nav nav-tabs nav-tabs-custom nav-fill" id="authTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link {{ $errors->has('ign') || $errors->has('password_confirmation') ? '' : 'active' }}" id="login-tab" data-toggle="tab" href="#loginPane" role="tab">
                            <i class="fas fa-sign-in-alt mr-1"></i> Masuk
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $errors->has('ign') || $errors->has('password_confirmation') ? 'active' : '' }}" id="register-tab" data-toggle="tab" href="#registerPane" role="tab">
                            <i class="fas fa-user-plus mr-1"></i> Buat Akun
                        </a>
                    </li>
                </ul>
            </div>

            <div class="card-body p-4">
                <!-- Alerts -->
                @if ($message = session('error'))
                    <div class="alert alert-danger py-2 px-3 small border-0 shadow-sm">
                        <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                    </div>
                @endif

                @if ($message = session('success'))
                    <div class="alert alert-success py-2 px-3 small border-0 shadow-sm">
                        <i class="fas fa-check-circle mr-1"></i> {{ $message }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger py-2 px-3 small border-0 shadow-sm">
                        <ul class="mb-0 pl-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="tab-content" id="authTabsContent">
                    <!-- TAB 1: LOGIN (ADMIN & MEMBER) -->
                    <div class="tab-pane fade {{ $errors->has('ign') || $errors->has('password_confirmation') ? '' : 'show active' }}" id="loginPane" role="tabpanel">
                        <p class="text-muted text-center small mb-3">
                            Masuk menggunakan akun <strong>Member Guild</strong> atau <strong>Admin</strong>.
                        </p>

                        <form action="{{ route('login.submit') }}" method="POST">
                            @csrf
                            <div class="form-group mb-3">
                                <label for="username" class="small font-weight-bold text-secondary mb-1">IGN / Username</label>
                                <div class="input-group">
                                    <input id="username" type="text" name="username" class="form-control border-right-0" placeholder="Masukkan IGN atau Username" value="{{ old('username') }}" required autofocus>
                                    <div class="input-group-append">
                                        <span class="input-group-text border-left-0"><i class="fas fa-user text-primary"></i></span>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mb-4">
                                <label for="password" class="small font-weight-bold text-secondary mb-1">Password</label>
                                <div class="input-group">
                                    <input id="password" type="password" name="password" class="form-control border-right-0" placeholder="Masukkan password" required>
                                    <div class="input-group-append">
                                        <span class="input-group-text border-left-0"><i class="fas fa-lock text-primary"></i></span>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary btn-block font-weight-bold py-2">
                                <i class="fas fa-sign-in-alt mr-1"></i> Masuk Sekarang
                            </button>
                        </form>
                    </div>

                    <!-- TAB 2: BUAT AKUN MEMBER GUILD -->
                    <div class="tab-pane fade {{ $errors->has('ign') || $errors->has('password_confirmation') ? 'show active' : '' }}" id="registerPane" role="tabpanel">
                        <p class="text-muted text-center small mb-3">
                            Daftar akun khusus member guild untuk mengambil dan menyelesaikan quest.
                        </p>

                        <form action="{{ route('member.register') }}" method="POST">
                            @csrf
                            <div class="form-group mb-3">
                                <label for="reg_ign" class="small font-weight-bold text-secondary mb-1">IGN (In-Game Name)</label>
                                <div class="input-group">
                                    <input id="reg_ign" type="text" name="ign" class="form-control border-right-0" placeholder="Contoh: Momonga" value="{{ old('ign') }}" required maxlength="50">
                                    <div class="input-group-append">
                                        <span class="input-group-text border-left-0"><i class="fas fa-id-badge text-primary"></i></span>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mb-3">
                                <label for="reg_password" class="small font-weight-bold text-secondary mb-1">Password</label>
                                <div class="input-group">
                                    <input id="reg_password" type="password" name="password" class="form-control border-right-0" placeholder="Minimal 4 karakter" required>
                                    <div class="input-group-append">
                                        <span class="input-group-text border-left-0"><i class="fas fa-lock text-primary"></i></span>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mb-4">
                                <label for="reg_password_confirmation" class="small font-weight-bold text-secondary mb-1">Ulangi Password</label>
                                <div class="input-group">
                                    <input id="reg_password_confirmation" type="password" name="password_confirmation" class="form-control border-right-0" placeholder="Ketik ulang password" required>
                                    <div class="input-group-append">
                                        <span class="input-group-text border-left-0"><i class="fas fa-check-double text-primary"></i></span>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary btn-block font-weight-bold py-2">
                                <i class="fas fa-user-plus mr-1"></i> Daftar & Masuk
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Footer: Tombol Masuk sebagai Guest -->
            <div class="card-footer-custom text-center">
                <div class="small text-muted mb-2">Hanya ingin melihat daftar misi?</div>
                <a href="{{ route('guest.enter') }}" class="btn btn-outline-secondary btn-sm btn-block font-weight-bold">
                    <i class="fas fa-eye mr-1"></i> Masuk sebagai Guest
                </a>
            </div>
        </div>
    </div>
        <!-- Wajib agar tab Masuk / Buat Akun bisa diklik -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
