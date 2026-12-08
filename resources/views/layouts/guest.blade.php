<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Manajemen Data Siswa') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --primary-blue: #0d6efd;
            --primary-blue-dark: #0b5ed7;
            --page-background: #f8f9fa;
        }

        .login-background {
            background:
                radial-gradient(circle at 10% 0%, rgba(13, 110, 253, .14), transparent 34%),
                radial-gradient(circle at 90% 100%, rgba(13, 110, 253, .10), transparent 35%),
                var(--page-background);
            min-height: 100vh;
        }

        .login-wrapper {
            width: min(960px, 92%);
            border-radius: 1rem;
            box-shadow: 0 1rem 3rem rgba(13, 110, 253, .14);
        }

        .login-brand-panel {
            background: linear-gradient(145deg, #0d6efd, #084298);
            color: #fff;
            min-height: 510px;
            position: relative;
            overflow: hidden;
        }

        .login-brand-panel::after {
            background: rgba(255, 255, 255, .10);
            border-radius: 50%;
            content: '';
            height: 260px;
            position: absolute;
            right: -100px;
            top: -80px;
            width: 260px;
        }

        .login-logo {
            color: #fff;
            height: 4.5rem;
            width: 4.5rem;
        }

        .login-brand-content {
            position: relative;
            z-index: 1;
        }

        .login-feature {
            background: rgba(255, 255, 255, .12);
            border: 1px solid rgba(255, 255, 255, .18);
            border-radius: .6rem;
        }

        .login-form-panel {
            background: #fff;
            min-height: 510px;
        }

        .login-form-panel .form-control {
            border-color: #dee2e6;
            border-radius: .375rem;
            padding: .65rem .75rem;
        }

        .login-form-panel .form-control:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 .2rem rgba(13, 110, 253, .15);
        }

        .login-button {
            background-color: var(--primary-blue);
            border: 0;
            border-radius: .375rem;
            color: #fff;
            font-weight: 600;
            padding: .65rem 1.25rem;
        }

        .login-button:hover {
            background-color: var(--primary-blue-dark);
        }

        @media (max-width: 767.98px) {
            .login-brand-panel,
            .login-form-panel {
                min-height: auto;
            }

            .login-brand-panel {
                padding: 2rem !important;
            }
        }
    </style>
</head>

<body class="font-sans text-gray-900 antialiased">
    <div class="login-background d-flex align-items-center justify-content-center p-3 p-md-4">
        <div class="login-wrapper row g-0 overflow-hidden">
            <div class="login-brand-panel col-md-5 p-4 p-lg-5 d-flex align-items-center">
                <div class="login-brand-content">
                    <a href="/" class="text-decoration-none">
                        <x-application-logo class="login-logo fill-current" />
                    </a>
                    <h1 class="h3 fw-bold mt-4 mb-2">Manajemen Data Siswa</h1>
                    <p class="mb-4 opacity-75">Kelola informasi siswa dan kelas dengan lebih mudah, cepat, dan teratur.</p>

                    <div class="login-feature p-3 mb-2">
                        <strong class="d-block">Dashboard terpusat</strong>
                        <small class="opacity-75">Pantau ringkasan data siswa dalam satu tempat.</small>
                    </div>
                    <div class="login-feature p-3">
                        <strong class="d-block">Data lebih teratur</strong>
                        <small class="opacity-75">Tambah, lihat, edit, dan kelola data siswa.</small>
                    </div>
                </div>
            </div>

            <div class="login-form-panel col-md-7 p-4 p-lg-5 d-flex align-items-center">
                <div class="w-100">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>
</body>

</html>
