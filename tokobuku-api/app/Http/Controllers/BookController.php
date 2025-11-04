<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Validator;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::all();

        if ($books->isEmpty()) {
            return response()->json([
                "success" => true,
                "message" => "Books not found."
            ], 200);
        }

        return response()->json([
            "success" => true,
            "message" => "Get all books successfully.",
            "data" => $books
        ], 200);

    }

public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'title' => 'required|string|max:100',
        'price' => 'required|numeric',
        'stock' => 'required|integer',
        'genre_id' => 'nullable|integer',
        'author_id' => 'nullable|integer',
        'description' => 'nullable|string',
        'cover_photo' => 'nullable|file|mimes:jpeg,jpg,png|max:2048',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => $validator->errors(),
        ], 422);
    }

    // Siapkan variabel nama file
    $coverPhotoName = null;

    // Cek apakah ada file yang diupload
    if ($request->hasFile('cover_photo')) {
        try {
            $image = $request->file('cover_photo');
            $image->store('books', 'public');
            $coverPhotoName = $image->hashName();
        } catch (\Exception $e) {
            // Kalau gagal upload, tetap lanjut simpan data lainnya
            $coverPhotoName = null;
        }
    }

    // Simpan data buku
    $book = Book::create([
        'title' => $request->title,
        'price' => $request->price,
        'stock' => $request->stock,
        'genre_id' => $request->genre_id,
        'author_id' => $request->author_id,
        'description' => $request->description,
        'cover_photo' => $coverPhotoName,
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Book created successfully!',
        'data' => $book,
    ], 201);
}


    public function show(string $id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                "success" => false,
                "message" => "Resource not found"
            ], 404);
        }

        return response()->json([
            "success" => true,
            "message" => "Get detail resource",
            "data" => $book
        ], 200);
    }

    public function update(string $id, Request $request)
    {
        //1. Mencari data
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                "success" => false,
                "message" => "Resource not found"
            ], 404);
        }

        //2. Validasi data
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:100',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'cover_photo' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'genre_id' => 'required|exists:genres,id',
            'author_id' => 'required|exists:authors,id',
            'description' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors(),
            ], 422);
        }

        //3. Update data
        $data = [
            'title' => $request->title,
            'price' => $request->price,
            'stock' => $request->stock,
            'genre_id' => $request->genre_id,
            'author_id' => $request->author_id,
            'description' => $request->description,
        ];

        //4. Handle Image
        if ($request->hasFile('cover_photo')) {
            $image = $request->file('cover_photo');
            $image->store('books', 'public');

            if ($book->cover_photo) {
                //delete old image
                Storage::disk('public')->delete('books/' . $book->cover_photo);
            }

            $data['cover_photo'] = $image->hashName();
        }

        //5. Update data baru ke database
        $book->update($data);

        return response()->json([
            "success" => true,
            "message" => "Resource updated successfully",
            "data" => $book
        ], 200);

    }

    public function destroy(string $id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                "success" => false,
                "message" => "Resource not found"
            ], 404);
        }

        if ($book->cover_photo) {
            Storage::disk('public')->delete('books/' . $book->cover_photo);
        }

        $book->delete();

        return response()->json([
            "success" => true,
            "message" => "Resource deleted successfully"
        ], 200);
    }


}
