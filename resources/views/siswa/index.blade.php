<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7ff 0%, #eef4ff 100%);
            color: #1f2937;
            margin: 0;
            padding: 0;
        }

        .page-shell {
            max-width: 1100px;
            margin: 40px auto;
            padding: 28px;
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 12px 35px rgba(15, 23, 42, 0.08);
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            padding-bottom: 16px;
            border-bottom: 1px solid #e5e7eb;
        }

        .page-title {
            margin: 0;
            font-weight: 700;
            color: #1d4ed8;
        }

        .page-subtitle {
            margin: 4px 0 0;
            color: #6b7280;
            font-size: 0.95rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, #2563eb, #3b82f6);
            border: none;
            border-radius: 10px;
            padding: 10px 16px;
            font-weight: 600;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #1d4ed8, #2563eb);
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .table {
            border-collapse: separate;
            border-spacing: 0;
            margin-bottom: 0;
        }

        .table thead th {
            background: #2563eb;
            color: white;
            border: none;
            padding: 14px 12px;
        }

        .table tbody td {
            padding: 12px;
            vertical-align: middle;
        }

        .table tbody tr:hover {
            background-color: #f8fbff;
        }

        .action-group {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .btn-warning,
        .btn-danger {
            border-radius: 8px;
            padding: 6px 10px;
            font-size: 0.9rem;
        }

        .alert-success {
            border: none;
            border-radius: 12px;
            background-color: #ecfdf3;
            color: #047857;
            padding: 12px 14px;
            margin-bottom: 16px;
        }
    </style>
</head>
<body>
    <div class="page-shell">
        <div class="page-header">
            <div>
                <h2 class="page-title">Daftar Siswa</h2>
                <p class="page-subtitle">Kelola data siswa dengan tampilan yang lebih rapi dan nyaman dilihat.</p>
            </div>
            <a href="{{ route('siswa.create') }}" class="btn btn-primary">Tambah Siswa</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('siswa.index') }}" method="GET" class="row g-2 align-items-center mb-3">
            <div class="col-md-8">
                <input type="text" name="search" class="form-control" placeholder="Cari nama atau kelas..." value="{{ $search ?? '' }}">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100">Cari</button>
            </div>
        </form>

        <div class="table-wrapper">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($siswa as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->kelas }}</td>
                            <td>
                                <div class="action-group">
                                    <a href="{{ route('siswa.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('siswa.destroy', $item->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4">Belum ada data siswa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>