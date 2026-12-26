<!DOCTYPE html>
<html>
<head><title>Login</title></head>
<body>
    @include('components.navbar')
    <h1>Login</h1>
    @if($errors->any())
        <p>{{ $errors->first() }}</p>
    @endif
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <label>Email <input type="email" name="email" value="{{ old('email') }}" required></label><br><br>
        <label>Password <input type="password" name="password" required></label><br><br>
        <button type="submit">Login</button>
    </form>
</body>
</html>
