<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')
    <title>Edit Buku</title>
</head>

<body class="min-h-screen bg-gray-100 text-gray-800 flex items-center justify-center">

    <div class="w-full max-w-3xl bg-white rounded-xl shadow-md p-8">

        {{-- Header --}}
        <div class="mb-8">
            <h1 class="text-3xl font-bold tracking-wide text-gray-900">Edit Buku</h1>
            <p class="text-gray-500 mt-1">Perbarui data buku</p>
        </div>

        {{-- Error --}}
        @if ($errors->any())
            <div class="mb-6 p-4 rounded bg-red-50 border border-red-200 text-red-600">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('books.update', $book->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            {{-- Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <label class="label-gray">Title</label>
                    <input type="text" name="title" value="{{ old('title', $book->title) }}" class="input-gray">
                </div>

                <div>
                    <label class="label-gray">Author</label>
                    <input type="text" name="author" value="{{ old('author', $book->author) }}" class="input-gray">
                </div>

                <div>
                    <label class="label-gray">Publisher</label>
                    <input type="text" name="publisher" value="{{ old('publisher', $book->publisher) }}"
                        class="input-gray">
                </div>

                <div>
                    <label class="label-gray">Year</label>
                    <input type="number" name="year" value="{{ old('year', $book->year) }}" class="input-gray">
                </div>

                <div>
                    <label class="label-gray">Stock</label>
                    <input type="number" name="stock" value="{{ old('stock', $book->stock) }}" class="input-gray">
                </div>

                <div>
                    <label class="label-gray">ISBN</label>
                    <input type="text" name="isbn" value="{{ old('isbn', $book->isbn) }}" class="input-gray">
                </div>

                <div>
                    <label class="label-gray">Category</label>
                    <input type="text" name="category" value="{{ old('category', $book->category) }}"
                        class="input-gray">
                </div>

                <div>
                    <label class="label-gray">Language</label>
                    <input type="text" name="language" value="{{ old('language', $book->language) }}"
                        class="input-gray">
                </div>

                <div>
                    <label class="label-gray">Shelf Location</label>
                    <input type="text" name="shelf_location"
                        value="{{ old('shelf_location', $book->shelf_location) }}" class="input-gray">
                </div>

                <div>
                    <label class="label-gray">Cover Image</label>
                    <input type="text" name="cover_image" value="{{ old('cover_image', $book->cover_image) }}"
                        class="input-gray">
                </div>

            </div>

            <div>
                <label class="label-gray">Description</label>
                <textarea name="description" rows="3" class="input-gray resize-none">{{ old('description', $book->description) }}</textarea>
            </div>

            <div>
                <label class="label-gray">Status</label>
                <select name="status" class="input-gray">
                    <option value="">-- pilih --</option>
                    <option value="available" {{ old('status', $book->status) === 'available' ? 'selected' : '' }}>
                        Available
                    </option>
                    <option value="borrowed" {{ old('status', $book->status) === 'borrowed' ? 'selected' : '' }}>
                        Borrowed
                    </option>
                </select>
            </div>

            {{-- Action --}}
            <div class="flex justify-end gap-3 pt-6 border-t border-gray-200">
                <a href="{{ route('books.index') }}"
                    class="px-5 py-2 rounded-lg border border-gray-300 text-gray-600
                          hover:bg-gray-100 transition">
                    Batal
                </a>

                <button type="submit"
                    class="px-6 py-2 rounded-lg bg-gray-900 text-white font-semibold
                               hover:bg-gray-800 transition-all duration-200">
                    Update
                </button>
            </div>

        </form>
    </div>

</body>

</html>
