<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <style>
        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #f8f9fa;
        }
    </style>
</head>
<body style="text-align:center">
    <div class="row" style="width:350px;">
        <div class="title m-b-md" class="h1">
            <h1>Login</h1> <br>
        </div>
        <form method="POST" action="{{ route('login') }}"> {{-- UBAH INI --}}
            @csrf {{-- TAMBAHKAN INI --}}
            <div class="col">
                <input type="text" class="form-control" placeholder="Username" aria-label="Username" name="username" value="{{ old('username') }}"> <br> {{-- TAMBAHKAN name dan value --}}
                @error('username')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
            <div class="col">
                <input type="password" class="form-control" placeholder="Password" aria-label="Password" name="password"> <br> {{-- TAMBAHKAN name --}}
                @error('password')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%">Login</button>
            <p class="mt-3">Don't have an account? <a href="{{ route('register') }}">Register here</a></p>
        </div>
</body>
</html>