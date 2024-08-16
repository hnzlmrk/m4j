<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    // Lekérdezés
    public function index()
    {
        $schedules = Schedule::all();
        return response()->json($schedules);
    }

    // Új bejegyzés létrehozása
    public function store(Request $request)
    {
        $request->validate([
            'command' => 'required|string|max:255',
            'schedule' => 'required|string|max:255'
        ]);

        $schedule = Schedule::create($request->all());
        return response()->json($schedule, 201);
    }

    // Meglévő bejegyzés frissítése
    public function update(Request $request, $id)
    {
        $request->validate([
            'command' => 'required|string|max:255',
            'schedule' => 'required|string|max:255'
        ]);

        $schedule = Schedule::find($id);
        if (!$schedule) {
            return response()->json(['message' => 'Schedule not found'], 404);
        }

        $schedule->update($request->all());
        return response()->json($schedule);
    }

    // Bejegyzés törlése
    public function destroy($id)
    {
        $schedule = Schedule::find($id);
        if (!$schedule) {
            return response()->json(['message' => 'Schedule not found'], 404);
        }

        $schedule->delete();
        return response()->json(['message' => 'Schedule deleted'], 200);
    }

    public function show($id)
    {
        $schedule = Schedule::find($id);
        if (!$schedule) {
            return response()->json(['message' => 'Schedule not found'], 404);
        }
        return response()->json($schedule);
    }
}
