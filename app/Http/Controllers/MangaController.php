<?php

namespace App\Http\Controllers;

use App\Models\Manga;
use Illuminate\Http\Request;

class MangaController extends Controller
{
    public function index()
    {
        $mangas = Manga::with('genre')->get();
        return response()->json($mangas);
    }

    public function show($id)
    {
        $manga = Manga::find($id);

        if (!$manga) {
            return response()->json([
                'message' => 'Manga introuvable.'
            ], 404);
        }

        return response()->json($manga);
    }
}