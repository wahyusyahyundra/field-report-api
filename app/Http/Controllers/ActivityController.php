<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Activity;
use Illuminate\Support\Facades\Auth;

class ActivityController extends Controller
{
    // GET activities
    public function index()
    {
       $activities = Activity::where('user_id', auth()->id())->latest()->get();


        return response()->json([
            'success' => true,
            'data' => $activities
        ]);
    }

public function store(Request $request)
{
    // Ambil user dari JWT
    $user = Auth::guard('api')->user();

    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized'
        ], 401);
    }

    // Validasi input
    $request->validate([
        'title' => 'required',
        'description' => 'required',
        'latitude' => 'required',
        'longitude' => 'required',
        'photo' => 'nullable|image'
    ]);

    // Upload foto
    $photoPath = null;
    if ($request->hasFile('photo')) {
        $photoPath = $request->file('photo')->store('activities', 'public');
    }

    // Simpan ke database
    $activity = Activity::create([
        'user_id' => $user->id,
        'title' => $request->title,
        'description' => $request->description,
        'latitude' => $request->latitude,
        'longitude' => $request->longitude,
        'photo_url' => $photoPath ? asset('storage/' . $photoPath) : null
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Activity berhasil dibuat',
        'data' => $activity
    ], 200);
}

}