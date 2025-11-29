<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(to bottom, #f9edf0, #e6c8b7);
            min-height: 100vh;
            padding: 0;
            margin: 0;
        }
        .navbar {
            background-color: #1c3934;
            border-bottom: 3px solid #ba6a36;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar-brand {
            color: #f9edf0;
            font-size: 1.5rem;
            font-weight: bold;
            text-decoration: none;
        }
        .navbar-brand span {
            color: #ba6a36;
        }
        .navbar-user {
            color: #f9edf0;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .logout-btn {
            background: #ba6a36;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            cursor: pointer;
            text-decoration: none;
            font-weight: 600;
        }
        .logout-btn:hover {
            opacity: 0.9;
        }
        .container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        .card {
            background: white;
            padding: 2rem;
            border-radius: 0.5rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .page-title {
            color: #1c3934;
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
        }
        .error-box {
            background: #ffe6e6;
            border-left: 4px solid #261311;
            padding: 1rem;
            margin-bottom: 1.5rem;
            border-radius: 0.25rem;
        }
        .error-box p {
            color: #261311;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        .error-box ul {
            color: #261311;
            margin-left: 1.5rem;
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-label {
            display: block;
            color: #1c3934;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        .form-input,
        .form-select {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 2px solid #e6c8b7;
            border-radius: 0.5rem;
            font-size: 1rem;
            transition: all 0.2s;
        }
        .form-input:focus,
        .form-select:focus {
            outline: none;
            border-color: #ba6a36;
            box-shadow: 0 0 0 3px rgba(186, 106, 54, 0.1);
        }
        .form-input[readonly] {
            background-color: #f9edf0;
            cursor: not-allowed;
        }
        .help-text {
            font-size: 0.875rem;
            color: #c3955b;
            margin-top: 0.25rem;
        }
        .button-group {
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
            margin-top: 2rem;
        }
        .btn {
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: opacity 0.3s;
            font-size: 1rem;
        }
        .btn:hover {
            opacity: 0.9;
        }
        .btn-secondary {
            background: #c3955b;
            color: white;
        }
        .btn-primary {
            background: #ba6a36;
            color: white;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <a href="{{ route('users.index') }}" class="navbar-brand">
            User<span>CRUD</span>
        </a>
        <div class="navbar-user">
            <span>{{ Auth::user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit" class="logout-btn" onclick="return confirm('Yakin ingin logout?')">Logout</button>
            </form>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container">
        <div class="card">
            <h1 class="page-title">Edit User</h1>

            <!-- Error Messages -->
            @if ($errors->any())
                <div class="error-box">
                    <p>⚠ Terdapat kesalahan:</p>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form -->
            <form action="{{ route('users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" 
                           class="form-input" required>
                </div>

                @if(Auth::user()->level == 'admin')
                    <div class="form-group">
                        <label class="form-label">NPM</label>
                        <input type="text" name="npm" value="{{ old('npm', $user->npm) }}" 
                               class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-select" required>
                            <option value="L" {{ ($user->jenis_kelamin == 'L' || $user->jenis_kelamin == 'Laki-laki') ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ ($user->jenis_kelamin == 'P' || $user->jenis_kelamin == 'Perempuan') ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                @else
                    <div class="form-group">
                        <label class="form-label">NPM</label>
                        <input type="text" value="{{ $user->npm }}" 
                               class="form-input" readonly>
                        <p class="help-text">NPM tidak dapat diubah</p>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Jenis Kelamin</label>
                        <input type="text" value="{{ $user->jenis_kelamin == 'L' || $user->jenis_kelamin == 'Laki-laki' ? 'Laki-laki' : 'Perempuan' }}" 
                               class="form-input" readonly>
                        <p class="help-text">Jenis kelamin tidak dapat diubah</p>
                    </div>
                @endif

                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" 
                           class="form-input" required>
                </div>

                @if(Auth::user()->level == 'admin')
                    <div class="form-group">
                        <label class="form-label">Level User</label>
                        <select name="level" class="form-select" required>
                            <option value="user" {{ $user->level == 'user' ? 'selected' : '' }}>User</option>
                            <option value="admin" {{ $user->level == 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                    </div>
                @endif

                <div class="button-group">
                    <a href="{{ route('users.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Update Data</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>