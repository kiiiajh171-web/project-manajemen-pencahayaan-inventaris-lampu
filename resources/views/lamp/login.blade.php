
<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>
</head>
<body>

    <h2>Login Admin</h2>

    @if(session('error'))
        <p style="color:red">
            {{ session('error') }}
        </p>
    @endif

    <form action="{{ route('admin.authenticate') }}" method="POST">
        @csrf

        <div>
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required>
        </div>

        <div>
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit">Login</button>
    </form>

</body>
</html>
