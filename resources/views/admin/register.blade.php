<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Register</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            min-height: 100vh;
            margin: 0;
            background: linear-gradient(135deg, #11998e, #38ef7d);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .box {
            width: 400px;
            background: rgba(255, 255, 255, 0.96);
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
            border-color: #00b894;
            box-shadow: 0 0 0 2px rgba(0,184,148,0.15);
        }

        button {
            width: 100%;
            margin-top: 22px;
            padding: 10px;
            border-radius: 6px;
            border: none;
            background: linear-gradient(135deg, #00b894, #55efc4);
            color: white;
            font-size: 15px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(0,184,148,0.4);
        }

        .error {
            background: #ffecec;
            color: #c0392b;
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
            color: #00b894;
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
    <h2>Create Account</h2>

    @if($errors->any())
        @foreach($errors->all() as $error)
            <div class="error">{{ $error }}</div>
        @endforeach
    @endif

    <form method="POST" action="{{ route('admin.register') }}">
        @csrf

        <label>Full Name</label>
        <input type="text" name="name" value="{{ old('name') }}" placeholder="John Doe">

        <label>Email Address</label>
        <input type="email" name="email" value="{{ old('email') }}" placeholder="admin@example.com">

        <label>Password</label>
        <input type="password" name="password" placeholder="Create a strong password">

        <button type="submit">Register</button>
    </form>

    <div class="footer">
        Already registered?
        <a href="{{ route('admin.login') }}">Login</a>
    </div>
</div>

</body>
</html>
