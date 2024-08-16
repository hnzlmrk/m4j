<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JournalistLink;
use Illuminate\Support\Facades\Validator;

class JournalistLinkController extends Controller
{
    // Lekérdezés
    public function index()
    {
        $journalistLinks = JournalistLink::all();
        return response()->json($journalistLinks);
    }

    // Létrehozás
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'journalist_id' => 'required|integer|exists:journalists,id',
            'url' => 'required|url',
            'is_new' => 'required|boolean',
            'post_id' => 'nullable|integer|exists:posts,id',
            'title' => 'nullable|string',
            'keywords' => 'nullable|string',
            'description' => 'nullable|string',
            'html' => 'nullable|string',
            'plaintext' => 'nullable|string',
            'image' => 'nullable|string',
            'audio' => 'nullable|string',
            'video' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $journalistLink = JournalistLink::create($request->all());
        return response()->json($journalistLink, 201);
    }

    // Részletes lekérdezés
    public function show($id)
    {
        $journalistLink = JournalistLink::find($id);

        if (!$journalistLink) {
            return response()->json(['error' => 'Journalist Link not found'], 404);
        }

        return response()->json($journalistLink);
    }

    // Frissítés
    public function update(Request $request, $id)
    {
        $journalistLink = JournalistLink::find($id);

        if (!$journalistLink) {
            return response()->json(['error' => 'Journalist Link not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'journalist_id' => 'integer|exists:journalists,id',
            'url' => 'url',
            'is_new' => 'boolean',
            'post_id' => 'nullable|integer|exists:posts,id',
            'title' => 'nullable|string',
            'keywords' => 'nullable|string',
            'description' => 'nullable|string',
            'html' => 'nullable|string',
            'plaintext' => 'nullable|string',
            'image' => 'nullable|string',
            'audio' => 'nullable|string',
            'video' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $journalistLink->update($request->all());
        return response()->json($journalistLink);
    }

    // Törlés
    public function destroy($id)
    {
        $journalistLink = JournalistLink::find($id);

        if (!$journalistLink) {
            return response()->json(['error' => 'Journalist Link not found'], 404);
        }

        $journalistLink->delete();
        return response()->json(['success' => 'Journalist Link deleted'], 200);
    }
}
