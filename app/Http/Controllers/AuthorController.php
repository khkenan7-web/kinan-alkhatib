<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Http\Requests\StoreAuthorRequest;
use App\Http\Resources\AuthorResource;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function index()
    {
    $authors = Author::all();
    return AuthorResource::collection($authors);    }

    public function store(StoreAuthorRequest $request)
    {
        $author = Author::create($request->validated());
    return new AuthorResource($author);
    }

    public function show(string $id)
    {
        $author = Author::findOrFail($id);
    return new AuthorResource($author);
    }

    public function update(Request $request, string $id)
    {
        $author = Author::findOrFail($id);

        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string'],
            'phone_number' => ['nullable', 'string'],
            'age' => ['sometimes', 'required', 'integer', 'min:1'],
            'email' => ['sometimes', 'required', 'email', 'unique:authors,email,' . $author->id],
        ]);

        $author->update($data);
    return new AuthorResource($author);
    }

    public function destroy(string $id)
    {
        $author = Author::findOrFail($id);
        $author->delete();

        return response()->json(['message' => 'Author deleted successfully']);
    }
    public function books(Author $author)
    {
        return response()->json($author->books);
    }

    public function storeBook(Request $request, Author $author)
    {
        $data = $request->validate([
            'title' => ['required', 'string'],
            'description' => ['nullable', 'string'],
        ]);

        $book = $author->books()->create($data);

        return response()->json($book, 201);
    }
}