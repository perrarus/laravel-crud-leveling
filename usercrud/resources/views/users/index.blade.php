<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management</title>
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
            max-width: 1200px;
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
        .btn-primary {
            display: inline-block;
            background: #ba6a36;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            text-decoration: none;
            font-weight: 600;
            margin-bottom: 1.5rem;
            border: none;
            cursor: pointer;
        }
        .btn-primary:hover {
            opacity: 0.9;
        }
        .success-message {
            background: #e6f7e6;
            border-left: 4px solid #1c3934;
            color: #1c3934;
            padding: 1rem;
            margin-bottom: 1rem;
            border-radius: 0.25rem;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            border: 2px solid #e6c8b7;
            background: white;
        }
        th {
            background-color: #1c3934;
            color: white;
            padding: 1rem;
            text-align: left;
            border: 1px solid #e6c8b7;
            font-weight: bold;
        }
        td {
            padding: 1rem;
            border: 1px solid #e6c8b7;
            color: #261311;
        }
        tr:hover {
            background-color: #f9edf0;
        }
        .badge {
            padding: 0.4rem 0.8rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            color: white;
            display: inline-block;
        }
        .badge-admin {
            background-color: #ba6a36;
        }
        .badge-user {
            background-color: #1c3934;
        }
        .action-link {
            color: #ba6a36;
            font-weight: 600;
            text-decoration: none;
        }
        .action-link:hover {
            text-decoration: underline;
        }
        .btn-delete {
            color: #261311;
            font-weight: 600;
            background: none;
            border: none;
            cursor: pointer;
            padding: 0;
        }
        .btn-delete:hover {
            text-decoration: underline;
        }
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #c3955b;
        }
        .empty-state-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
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
            <h1 class="page-title">
                {{ Auth::user()->level == 'admin' ? 'Kelola Users' : 'Profil Saya' }}
            </h1>

            <!-- Success Message -->
            @if (session('success'))
                <div class="success-message">
                    <strong>✓</strong> {{ session('success') }}
                </div>
            @endif

            <!-- Tombol Tambah User (Admin Only) -->
            @if(Auth::user()->level == 'admin')
                <a href="{{ route('users.create') }}" class="btn-primary">+ Tambah User</a>
            @endif

            <!-- Table -->
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>NPM</th>
                            <th>Jenis Kelamin</th>
                            <th>Email</th>
                            <th>Level</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($users && $users->count() > 0)
                            @foreach($users as $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td style="font-weight: 600;">{{ $user->name }}</td>
                                <td>{{ $user->npm }}</td>
                                <td>
                                    @if($user->jenis_kelamin == 'L' || $user->jenis_kelamin == 'Laki-laki')
                                        Laki-laki
                                    @elseif($user->jenis_kelamin == 'P' || $user->jenis_kelamin == 'Perempuan')
                                        Perempuan
                                    @else
                                        {{ $user->jenis_kelamin }}
                                    @endif
                                </td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <span class="badge {{ $user->level == 'admin' ? 'badge-admin' : 'badge-user' }}">
                                        {{ ucfirst($user->level) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('users.edit', $user->id) }}" class="action-link">Edit</a>
                                    
                                    @if(Auth::user()->level == 'admin')
                                        <span style="color: #c3955b;"> | </span>
                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-delete" onclick="return confirm('Yakin ingin menghapus user ini?')">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="7" class="empty-state">
                                    <div class="empty-state-icon">📋</div>
                                    <p style="font-size: 1.125rem; font-weight: 600; margin-bottom: 0.5rem;">Tidak ada data user</p>
                                    @if(Auth::user()->level == 'admin')
                                    <p style="font-size: 0.875rem;">Klik tombol "Tambah User" untuk menambahkan user baru.</p>
                                    @endif
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>