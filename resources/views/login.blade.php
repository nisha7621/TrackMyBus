
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TrackMyBus - Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef2f7;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .login-box {
            background: white;
            padding: 30px;
            width: 340px;
            border-radius: 12px;
            box-shadow: 0 4px 18px #0002;
        }
        h2 { text-align: center; color: #173b70; }
        input, button {
            box-sizing: border-box;
            width: 100%;
            padding: 12px;
            margin-top: 14px;
            border-radius: 6px;
        }
        input { border: 1px solid #ccc; }
        button {
            background: #173b70;
            color: white;
            border: none;
            cursor: pointer;
        }
        .error { color: #c00; font-size: 14px; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>TrackMyBus</h2>
        <p style="text-align:center">Sign in to your account</p>

        @if ($errors->any())
            <p class="error">{{ $errors->first() }}</p>
        @endif

        <form method="POST" action="{{ url('/login') }}">
            @csrf

            <input type="email" name="email"
                   placeholder="Email address"
                   value="{{ old('email') }}" required>

            <input type="password" name="password"
                   placeholder="Password" required>

            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>
