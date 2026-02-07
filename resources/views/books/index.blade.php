<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite('resources/css/app.css')
    <title>Document</title>
</head>

<body>
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Data Buku</h1>
        <a href="{{ route('books.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            + Tambah Buku
        </a>
    </div>

    <div class="bg-white rounded shadow overflow-x-auto">
        <table class="w-full border-collapse">
            <thead class="bg-gray-100 text-left">
                <tr>
                    <th class="p-3">No</th>
                    <th class="p-3">Judul</th>
                    <th class="p-3">Penulis</th>
                    <th class="p-3">Tahun</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($books as $item)
                    <tr class="border-t">
                        <td class="p-3">{{ $loop->iteration }}</td>
                        <td class="p-3">{{ $item->title }}</td>
                        <td class="p-3">{{ $item->author }}</td>
                        <td class="p-3">{{ $item->year }}</td>
                        <td class="p-3 flex gap-2">
                            <a href="{{ route('books.edit', $item->id) }}"
                                class="px-3 py-1 bg-yellow-500 text-white rounded">
                                Edit
                            </a>
                            <form action="{{ route('books.destroy', $item->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button onclick="return confirm('Hapus buku?')"
                                    class="px-3 py-1 bg-red-600 text-white rounded">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody> 
        </table>
    </div>

</body>

</html>
