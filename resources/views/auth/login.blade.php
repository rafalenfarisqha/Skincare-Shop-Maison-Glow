<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login | Maison Glow</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            margin: 0;
            background: #f4f6f9;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 430px;
            border: none;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.09);
        }

        .login-header {
            background: #212529;
            color: white;
            text-align: center;
            padding: 35px 25px;
        }

        .login-header h2 {
            font-weight: 700;
            letter-spacing: 1.5px;
        }

        .login-body {
            padding: 35px;
        }

        .form-control {
            padding: 11px 13px;
            border-radius: 8px;
        }

        .btn-login {
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
        }
    </style>
</head>

<body>

<div class="card login-card">

    {{-- HEADER LOGIN --}}
    <div class="login-header">
        <h2 class="mb-2">MAISON GLOW</h2>
        <p class="mb-0">
            Sistem Manajemen Penjualan Skincare
        </p>
    </div>

    {{-- FORM LOGIN --}}
    <div class="login-body">

        <h4 class="fw-bold mb-2">Selamat Datang</h4>

        <p class="text-muted mb-4">
            Silakan masuk menggunakan akun Anda.
        </p>

        {{-- NOTIFIKASI BERHASIL --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- NOTIFIKASI ERROR --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login.process') }}"
              method="POST">

            @csrf

            {{-- USERNAME --}}
            <div class="mb-3">
                <label for="username"
                       class="form-label fw-semibold">
                    Username
                </label>

                <input
                    type="text"
                    name="username"
                    id="username"
                    class="form-control"
                    value="{{ old('username') }}"
                    placeholder="Masukkan username"
                    autocomplete="username"
                    required>
            </div>

            {{-- PASSWORD --}}
            <div class="mb-4">
                <label for="password"
                       class="form-label fw-semibold">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    id="password"
                    class="form-control"
                    placeholder="Masukkan password"
                    autocomplete="current-password"
                    required>
            </div>

            {{-- TOMBOL LOGIN --}}
            <button type="submit"
                    class="btn btn-primary btn-login w-100">
                Masuk
            </button>

        </form>

        <p class="text-center text-muted small mt-4 mb-0">
            © {{ date('Y') }} Maison Glow
        </p>

    </div>
</div>

</body>
</html>