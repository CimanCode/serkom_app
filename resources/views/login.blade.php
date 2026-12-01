<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Admin - Website Sekolah</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: #f5f7fb;
        }

        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            width: 100%;
            max-width: 430px;
            border: none;
            border-radius: 18px;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.08);
        }

        .login-logo {
            width: 75px;
            height: 75px;
            object-fit: contain;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

    <div class="login-wrapper">

        <div class="card login-card">

            <div class="card-body p-4 p-md-5">

                <div class="text-center mb-4">

                    {{-- Ganti dengan logo sekolah --}}
                    <img src="{{ asset('images/logo.png') }}" alt="Logo Sekolah" class="login-logo"
                        onerror="this.style.display='none'">

                    <h3 class="fw-bold mb-1">
                        Login Admin
                    </h3>

                    <p class="text-muted mb-0">
                        Website Sekolah
                    </p>

                </div>


                {{-- Pesan berhasil --}}
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif


                {{-- Error --}}
                @if ($errors->any())
                    <div class="alert alert-danger">

                        <ul class="mb-0 ps-3">

                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach

                        </ul>

                    </div>
                @endif


                <form action="{{ route('login.process') }}" method="POST">

                    @csrf


                    {{-- Email --}}
                    <div class="mb-3">

                        <label for="email" class="form-label">
                            Email
                        </label>

                        <input type="email" name="email" id="email"
                            class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}"
                            placeholder="Masukkan email" autocomplete="email" required autofocus>

                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- Password --}}
                    <div class="mb-3">

                        <label for="password" class="form-label">
                            Password
                        </label>

                        <input type="password" name="password" id="password"
                            class="form-control @error('password') is-invalid @enderror" placeholder="Masukkan password"
                            autocomplete="current-password" required>

                        @error('password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- Remember --}}
                    <div class="form-check mb-4">

                        <input class="form-check-input" type="checkbox" name="remember" value="1" id="remember">

                        <label class="form-check-label" for="remember">
                            Ingat saya
                        </label>

                    </div>


                    <button type="submit" class="btn btn-primary w-100 py-2">
                        Login
                    </button>

                </form>


                <div class="text-center mt-4">

                    <a href="{{ route('home') }}" class="text-decoration-none">
                        ← Kembali ke Website
                    </a>

                </div>

            </div>

        </div>

    </div>

</body>

</html>
