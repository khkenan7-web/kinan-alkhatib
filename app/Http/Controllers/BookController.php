<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Http\Requests\StoreBookRequest;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::all();
        return response()->json($books);
    }

    public function show(string $id)
    {
        $book = Book::where('id', $id)->get();
        return response()->json($book);
    }

    public function store(StoreBookRequest $request)
    {
        $data = $request->validated();
        $book = Book::create($data);
        return response()->json($book, 201);
    }

    public function update(Request $request, string $id)
    {
        $book = Book::findOrFail($id);

        $data = $request->validate([
            'title' => ['sometimes', 'required', 'string'],
            'author' => ['sometimes', 'required', 'string'],
            'description' => ['nullable', 'string'],
        ]);

        $book->update($data);

        return response()->json($book);
    }

    public function destroy(string $id)
    {
        $book = Book::findOrFail($id);
        $book->delete();

        return response()->json([
            'message' => 'Book deleted successfully'
        ]);
    }
    // 3. جلب مؤلف كتاب محدد
    public function author(Book $book)
    {
        return response()->json($book->author);
    }

    // 4. تغيير مؤلف كتاب موجود
    public function updateAuthor(Request $request, Book $book)
    {
        $data = $request->validate([
            'author_id' => ['required', 'exists:authors,id'],
        ]);

        $book->author()->associate($data['author_id']);
        $book->save();

        return response()->json($book->load('author'));
    }

    // 5. فك ارتباط الكتاب بالمؤلف دون حذف الكتاب
    public function removeAuthor(Book $book)
    {
        $book->author()->dissociate();
        $book->save();

        return response()->json([
            'message' => 'Author relationship removed successfully',
            'book' => $book
        ]);
    }
}