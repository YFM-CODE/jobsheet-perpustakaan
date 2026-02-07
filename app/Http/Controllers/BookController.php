<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
// use Illuminate\Http\Response;
use App\Http\Requests\BookRequest;
use App\Repositories\BookRepository;
use Symfony\Component\HttpFoundation\Response;

class BookController extends Controller
{
    public function __construct(
        private BookRepository $repository
    ) {}
    /**
     * Display a listing of the resource.
     */
    // public function index()
    // {
    //     return view('books.index', [$this->repository->index()]);
    // }

    // /**
    //  * Show the form for creating a new resource.
    //  */
    // public function create() {}

    // /**
    //  * Store a newly created resource in storage.
    //  */
    // public function store(BookRequest $request)
    // {
    //     try {
    //         $data = $request->validated();
    //         $this->repository->store($data);
    //         return view('books.store', compact('data'));
    //         // return response()->json([
    //         //     'message' => 'Book created successfully'
    //         // ], Response::HTTP_OK);
    //     } catch (\Throwable $th) {
    //         // throw $th;
    //         return response()->json([
    //             'message' => 'Failed to create book'
    //         ], Response::HTTP_INTERNAL_SERVER_ERROR);
    //     }
    // }

    // /**
    //  * Display the specified resource.
    //  */
    // public function show(string $id)
    // {
    //     //
    // }

    // /**
    //  * Show the form for editing the specified resource.
    //  */
    // public function edit(string $id)
    // {
    //     //
    // }

    // /**
    //  * Update the specified resource in storage.
    //  */
    // public function update(Request $request, string $id) {}

    // /**
    //  * Remove the specified resource from storage.
    //  */
    // public function destroy(string $id)
    // {
    //     //
    // }

    public function index()
    {
        $books = $this->repository->index();
        return view('books.index', compact('books'));
    }

    public function create()
    {
        return view('books.create');
    }

    public function store(BookRequest $request)
    {
        $this->repository->store($request->validated());

        return redirect()
            ->route('books.index')
            ->with('success', 'Book berhasil ditambahkan');
    }

    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    public function update(BookRequest $request, Book $book)
    {
        $this->repository->update($book, $request->validated());

        return redirect()
            ->route('books.index')
            ->with('success', 'Book berhasil diperbarui');
    }

    public function destroy(Book $book)
    {
        $this->repository->delete($book);

        return redirect()
            ->route('books.index')
            ->with('success', 'Book berhasil dihapus');
    }
}
