<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MovieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $movies = Movie::with('genre')->orderBy('release_date', 'desc')->paginate(10);
        return view('movies.index', compact('movies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $genres = Genre::orderBy('name')->get();
        return view('movies.create', compact('genres'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|unique:movies,title',
            'poster' => 'nullable|image|max:2048', // max in kilobytes = 2MB
            'intro' => 'required|string',
            'release_date' => 'required|date|after_or_equal:today',
            'genre_id' => 'required|exists:genres,id',
        ]);

        $posterPath = null;
        if ($request->hasFile('poster')) {
            $posterPath = $request->file('poster')->store('posters', 'public');
        }

        Movie::create([
            'title' => $validated['title'],
            'poster' => $posterPath,
            'intro' => $validated['intro'],
            'release_date' => $validated['release_date'],
            'genre_id' => $validated['genre_id'],
        ]);

        return redirect()->route('movies.index')->with('success', 'Thêm phim thành công!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $movie = Movie::with('genre')->findOrFail($id);
        return view('movies.show', compact('movie'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $movie = Movie::findOrFail($id); // 👈 Bổ sung dòng này
        $genres = Genre::orderBy('name')->get();

        return view('movies.edit', compact('movie', 'genres'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Movie $movie)
    {
        $validated = $request->validate([
            'title' => [
                'required',
                Rule::unique('movies', 'title')->ignore($movie->id),
            ],
            'poster' => 'nullable|image|max:2048',
            'intro' => 'required|string',
            'release_date' => 'required|date|after_or_equal:today',
            'genre_id' => 'required|exists:genres,id',
        ]);

        if ($request->hasFile('poster')) {
            $posterPath = $request->file('poster')->store('posters', 'public');
            $movie->poster = $posterPath;
        }

        $movie->title = $validated['title'];
        $movie->intro = $validated['intro'];
        $movie->release_date = $validated['release_date'];
        $movie->genre_id = $validated['genre_id'];

        $movie->save();

        return redirect()->route('movies.index')->with('success', 'Cập nhật phim thành công!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $movie = Movie::findOrFail($id); // lấy movie theo id

        $movie->delete(); // xóa

        return redirect()->route('movies.index')->with('success', 'Xóa phim thành công');
    }
}
