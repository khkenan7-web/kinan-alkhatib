<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookCategoryController extends Controller
{
    public function index($id)
    {
        $book = Book::with('categories')->findOrFail($id);
        return response()->json($book->categories);
    }

    public function attach(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $data = $request->validate([
            'category_ids' => ['required', 'array'],
            'category_ids.*' => ['exists:categories,id'],
        ]);

        $book->categories()->attach($data['category_ids']);

        return response()->json($book->load('categories'));
    }

    public function detach(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $data = $request->validate([
            'category_ids' => ['required', 'array'],
            'category_ids.*' => ['exists:categories,id'],
        ]);

        $book->categories()->detach($data['category_ids']);

        return response()->json($book->load('categories'));
    }

    public function sync(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $data = $request->validate([
            'category_ids' => ['required', 'array'],
            'category_ids.*' => ['exists:categories,id'],
        ]);

        $book->categories()->sync($data['category_ids']);

        return response()->json($book->load('categories'));
    }

    public function syncWithoutDetaching(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $data = $request->validate([
            'category_ids' => ['required', 'array'],
            'category_ids.*' => ['exists:categories,id'],
        ]);

        $book->categories()->syncWithoutDetaching($data['category_ids']);

        return response()->json($book->load('categories'));
    }

    public function toggle(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $data = $request->validate([
            'category_ids' => ['required', 'array'],
            'category_ids.*' => ['exists:categories,id'],
        ]);

        $book->categories()->toggle($data['category_ids']);

        return response()->json($book->load('categories'));
    }
}