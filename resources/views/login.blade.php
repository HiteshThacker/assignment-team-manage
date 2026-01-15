<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container">
    <h2 class="mt-5">Login</h2>

    <form method="POST" action="/login" class="mt-3">
        @csrf

        <div class="form-group">
            <input type="email" name="email" class="form-control" placeholder="Email" required>
        </div>
        
        <div class="form-group">
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>
        @error('email')
            <small style="color:red;">{{ $message }}</small>
        @enderror

        <button type="submit" class="btn btn-primary">Login</button>
    </form>

    <div class="mt-3">
        <a href="/register">Create new account</a>
    </div>
</div>

</body>
</html>
