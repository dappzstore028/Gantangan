<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BirdClass;
use Illuminate\Http\Request;

class BirdClassController extends Controller
{
    public function index()
    {
        return view('admin.classes.index', [
            'classes' => BirdClass::withCount('registrations')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:60', 'unique:bird_classes,name'],
            'description' => ['nullable', 'string', 'max:160'],
        ]);

        BirdClass::create($data);

        return back()->with('status', 'Kelas ditambahkan.');
    }

    public function destroy(BirdClass $birdClass)
    {
        if ($birdClass->registrations()->exists()) {
            return back()->withErrors(['class' => 'Kelas ini sudah dipakai pendaftaran dan tidak bisa dihapus.']);
        }

        $birdClass->delete();

        return back()->with('status', 'Kelas dihapus.');
    }
}
