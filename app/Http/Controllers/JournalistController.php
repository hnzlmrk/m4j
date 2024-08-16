<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Journalist;
use Illuminate\Support\Facades\Validator;

class JournalistController extends Controller
{
    // Jelentős adatok lekérdezése
    public function index()
    {
        $journalists = Journalist::all();
        return response()->json($journalists);
    }

    // Új újságíró létrehozása
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'domain' => 'required|string|max:255',
            'rss' => 'required|url',
            'is_active' => 'required|boolean'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $journalist = Journalist::create($request->all());
        return response()->json($journalist, 201);
    }

    // Adott újságíró adatainak lekérdezése
    public function show($id)
    {
        $journalist = Journalist::find($id);

        if (!$journalist) {
            return response()->json(['error' => 'Journalist not found'], 404);
        }

        return response()->json($journalist);
    }

    // Adott újságíró adatainak frissítése
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'string|max:255',
            'domain' => 'string|max:255',
            'rss' => 'url',
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $journalist = Journalist::find($id);

        if (!$journalist) {
            return response()->json(['error' => 'Journalist not found'], 404);
        }

        $journalist->update($request->all());
        return response()->json($journalist);
    }

    // Adott újságíró adatainak törlése
    public function destroy($id)
    {
        $journalist = Journalist::find($id);

        if (!$journalist) {
            return response()->json(['error' => 'Journalist not found'], 404);
        }

        $journalist->delete();
        return response()->json(['success' => 'Journalist deleted'], 200);
    }
}
