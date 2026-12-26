<!DOCTYPE html>
<html>
<head><title>Register</title></head>
<body>
    @include('components.navbar')
    <h1>Register</h1>
    @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <label>Name <input type="text" name="name" value="{{ old('name') }}" required></label><br><br>
        <label>Email <input type="email" name="email" value="{{ old('email') }}" required></label><br><br>
        <label>Password <input type="password" name="password" required></label><br><br>
        <label>Confirm Password <input type="password" name="password_confirmation" required></label><br><br>
        <button type="submit">Register</button>
    </form>
</body>
</html>
