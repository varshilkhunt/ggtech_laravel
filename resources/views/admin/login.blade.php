<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            min-height: 100vh;
            margin: 0;
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            display: flex;
            align-items: center;    
            justify-content: center;
        }

        .box {
            width: 380px;
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.25);
        }

        .box h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #2c3e50;
        }

        label {
            font-size: 14px;
            color: #555;
            margin-top: 12px;
            display: block;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border-radius: 6px;
            border: 1px solid #ccc;
            outline: none;
            transition: 0.3s;
        }

        input:focus {
            border-color: #0984e3;
            box-shadow: 0 0 0 2px rgba(9,132,227,0.15);
        }

        button {
            width: 100%;
            margin-top: 20px;
            padding: 10px;
            border-radius: 6px;
            border: none;
            background: linear-gradient(135deg, #0984e3, #74b9ff);
            color: white;
            font-size: 15px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(9,132,227,0.4);
        }

        .error {
            background: #ffe6e6;
            color: #c0392b;
            padding: 8px;
            border-radius: 6px;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .success {
            background: #e6fffa;
            color: #0984e3;
            padding: 8px;
            border-radius: 6px;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .footer {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
        }

        .footer a {
            color: #0984e3;
            text-decoration: none;
            font-weight: 500;
        }

        .footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Admin Login</h2>

    @if(session('error'))
        <div class="error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        @foreach($errors->all() as $error)
            <div class="error">{{ $error }}</div>
        @endforeach
    @endif

    <form method="POST" action="{{ route('admin.login') }}">
        @csrf

        <label>Email Address</label>
        <input type="email" name="email" value="{{ old('email') }}" placeholder="admin@example.com">

        <label>Password</label>
        <input type="password" name="password" placeholder="••••••••">

        <button type="submit">Login</button>
    </form>

    <div class="footer">
        Not registered?
        <a href="{{ route('admin.register') }}">Create account</a>
    </div>
</div>

</body>
</html>
