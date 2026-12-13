
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Apotek Dewi Farma</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #F5F8F7;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 900px;
            min-height: 510px;
            display: flex;
            background: #FFFFFF;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 10px 35px rgba(23, 107, 75, 0.12);
        }

        .login-left {
            width: 42%;
            background: #176B4B;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
            text-align: center;
        }

        .logo {
            width: 95px;
            height: 95px;
            border: 3px solid white;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 45px;
            margin-bottom: 25px;
        }

        .login-left h1 {
            font-size: 27px;
            margin-bottom: 12px;
        }

        .login-left p {
            font-size: 14px;
            line-height: 1.7;
            color: #E0F1E8;
        }

        .login-right {
            width: 58%;
            display: flex;
            justify-content: center;
            flex-direction: column;
            padding: 55px;
        }

        .login-right h2 {
            color: #176B4B;
            font-size: 28px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #777;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: #333;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-group input {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #D8E3DD;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
            background: #FAFCFB;
            transition: 0.3s;
        }

        .form-group input:focus {
            border-color: #176B4B;
            box-shadow: 0 0 0 3px rgba(23, 107, 75, 0.10);
            background: white;
        }

        .error-message {
            background: #FCE8E8;
            color: #B42318;
            border: 1px solid #F5C2C0;
            padding: 12px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .login-button {
            width: 100%;
            padding: 14px;
            background: #176B4B;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .login-button:hover {
            background: #11563B;
        }

        .footer {
            text-align: center;
            color: #999;
            font-size: 12px;
            margin-top: 30px;
        }

        @media (max-width: 650px) {
            .login-container {
                flex-direction: column;
                max-width: 420px;
            }

            .login-left {
                width: 100%;
                padding: 30px 20px;
            }

            .logo {
                width: 65px;
                height: 65px;
                font-size: 30px;
                margin-bottom: 15px;
            }

            .login-left h1 {
                font-size: 22px;
            }

            .login-right {
                width: 100%;
                padding: 35px 25px;
            }

            .login-right h2 {
                font-size: 24px;
            }
        }

        .password-wrapper {
            position: relative;
            width: 100%;
        }

        .password-wrapper input {
            padding-right: 50px;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            cursor: pointer;
            font-size: 18px;
            color: #176B4B;
            padding: 5px;
        }

    </style>
</head>

<body>

    <div class="login-container">

        <div class="login-left">
            <div class="logo">✚</div>

            <h1>APOTEK DEWI FARMA</h1>

            <p>
                Sistem Informasi Manajemen Apotek
                <br>
                Melayani dengan sepenuh hati.
            </p>
        </div>

        <div class="login-right">

            <h2>Selamat Datang!</h2>

            <p class="subtitle">
                Silakan login untuk masuk ke sistem Apotek Dewi Farma.
            </p>

            @if ($errors->any())
                <div class="error-message">
                    {{ $errors->first() }}
                </div>
            @endif

           
        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="username">Username</label>

                <input
                    type="text"
                    id="username"
                    name="username"
                    value="{{ old('username') }}"
                    placeholder="Masukkan username Anda"
                    autocomplete="username"
                    required
                    autofocus
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password Anda"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword()"
                        aria-label="Tampilkan password"
                    >
                        <span id="eye-icon">👀</span>
                    </button>
                </div>
            </div>

            <button type="submit" class="login-button">
                Login
            </button>
        </form>

            <div class="footer">
                &copy; {{ date('Y') }} Apotek Dewi Farma.
                Semua Hak Dilindungi.
            </div>

        </div>

    </div>
  <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const eyeIcon = document.getElementById('eye-icon');

            if (password.type === 'password') {
                password.type = 'text';
                eyeIcon.textContent = '🙈';
            } else {
                password.type = 'password';
                eyeIcon.textContent = '👀';
            }
        }
    </script>

</body>
</html>
