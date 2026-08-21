<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=1200">
    <title>Login Admin - Ponpes Zaenul Huda Zen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #198754 0%, #0b4b2c 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .card-login {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            overflow: hidden;
            background: #ffffff;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4 px-4">
            
            <div class="card card-login p-4">
                <div class="text-center mb-4">
                    <i class="bi bi-shield-lock-fill text-success" style="font-size: 3.5rem;"></i>
                    <h4 class="fw-bold text-success mt-2 mb-1">PORTAL ADMIN</h4>
                    <p class="text-muted small">Ponpes Zaenul Huda Zen</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger rounded-3 small py-2">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('gagal'))
                    <div class="alert alert-danger rounded-3 small py-2 text-center">
                        {{ session('gagal') }}
                    </div>
                @endif

                @if (session('sukses'))
                    <div class="alert alert-success rounded-3 small py-2 text-center">
                        {{ session('sukses') }}
                    </div>
                @endif

                <form action="/login-admin-proses" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-success">Username Admin</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-success border-end-0"><i class="bi bi-person-fill"></i></span>
                            <input type="text" name="username" class="form-control bg-light border-start-0 text-dark" placeholder="Masukkan username admin" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small text-success">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-success border-end-0"><i class="bi bi-key-fill"></i></span>
                            <input type="password" id="passwordAdmin" name="password" class="form-control bg-light border-start-0 border-end-0 text-dark" placeholder="******" required>
                            <button class="btn btn-light border-start-0 text-muted" type="button" id="togglePasswordAdmin">
                                <i class="bi bi-eye" id="toggleIconAdmin"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success w-100 rounded-pill fw-bold py-2 shadow">
                        MASUK PANEL ADMIN
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Script Intip Password Admin
    const togglePasswordAdmin = document.querySelector('#togglePasswordAdmin');
    const passwordAdmin = document.querySelector('#passwordAdmin');
    const toggleIconAdmin = document.querySelector('#toggleIconAdmin');

    togglePasswordAdmin.addEventListener('click', function () {
        const type = passwordAdmin.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordAdmin.setAttribute('type', type);
        
        if (type === 'text') {
            toggleIconAdmin.classList.remove('bi-eye');
            toggleIconAdmin.classList.add('bi-eye-slash');
        } else {
            toggleIconAdmin.classList.remove('bi-eye-slash');
            toggleIconAdmin.classList.add('bi-eye');
        }
    });
</script>
</body>
</html>