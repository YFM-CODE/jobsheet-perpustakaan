<?php

namespace app\Repositories;

use App\Models\Book;
use App\Interfaces\BookInterface;

class BookRepository implements BookInterface
{
    public function __construct(private Book $model) {}

    // public function store($data)
    // {
    //     $this->model->create($data);
    // }

    // public function index()
    // {
    //     return $this->model->all();
    // }

    // public function update()
    // {
    //     return $this->model->all();
    // }

    // public function delete()
    // {
    //     return $this->model->all();
    // }

    /**
     * Ambil semua data buku
     */
    public function index()
    {
        return $this->model->all();
    }

    /**
     * Simpan buku baru
     */
    public function store(array $data): Book
    {
        return $this->model->create($data);
    }

    /**
     * Update data buku
     */
    public function update(Book $book, array $data): bool
    {
        return $book->update($data);
    }

    /**
     * Hapus buku
     */
    public function delete(Book $book): bool
    {
        return $book->delete();
    }
}
