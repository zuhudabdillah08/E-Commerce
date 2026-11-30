
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Kategori - Laravel</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background: #f3f4f6;
        }
        .container {
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 24px;
            border-radius: 10px;
        }
        input, button {
            padding: 10px;
            margin: 5px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th { background: #e5e7eb; }
    </style>
</head>
<body>
<div class="container">
    <h1>Daftar Kategori</h1>

    @if(session('success'))
        <p style="color:green">
            {{ session('success') }}
        </p>
    @endif

    <h3>Tambah Kategori</h3>

    <form action="{{ route('categories.store') }}" method="POST">
        @csrf
        <input type="text" name="name"
               placeholder="Nama kategori" required>
        <button type="submit">Simpan Kategori</button>
    </form>

    @error('name')
        <p style="color:red">{{ $message }}</p>
    @enderror

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Kategori</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $category)
                <tr>
                    <td>{{ $category->id }}</td>
                    <td>{{ $category->name }}</td>
                    
                        <td>
                            <!-- Tombol Edit -->
                            <a href="{{ route('categories.edit', $category->id) }}"
                            style="display:inline-block; padding:10px;
                                    background:#2563eb; color:white;
                                    text-decoration:none; border-radius:5px;">
                                Edit
                            </a>

                            <!-- Tombol Hapus -->
                            <form action="{{ route('categories.destroy', $category->id) }}"
                                method="POST"
                                style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        onclick="return confirm('Hapus kategori ini?')">
                                    Hapus
                                </button>
                            </form>
                        </td>

                </tr>
            @empty
                <tr>
                    <td colspan="3">Belum ada kategori.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
</body>
</html>
