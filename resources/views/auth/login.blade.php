<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Login</title>
</head>
<body>
    <h1>Login</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <p>
            <label for="email">Email</label><br>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
        </p>

        <p>
            <label for="password">Password</label><br>
            <input id="password" type="password" name="password" required>
        </p>

        <p>
            <label>
                <input type="checkbox" name="remember" value="1"> Ingat saya
            </label>
        </p>

        <p>
            <button type="submit">Masuk</button>
        </p>
    </form>
</body>
</html>
