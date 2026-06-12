<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SymptomGame;
use Illuminate\Http\Request;

class GameManagementController extends Controller
{
    public function index()
    {
        $symptoms = SymptomGame::all();
        return view('admin.games.index', compact('symptoms'));
    }
    
    public function storeSymptom(Request $request)
    {
        SymptomGame::create($request->all());
        return back()->with('success', 'Gejala berhasil ditambahkan');
    }
    
    public function updateSymptom(Request $request, $id)
    {
        $symptom = SymptomGame::findOrFail($id);
        $symptom->update($request->all());
        return back()->with('success', 'Gejala berhasil diupdate');
    }
    
    public function destroySymptom($id)
    {
        SymptomGame::destroy($id);
        return back()->with('success', 'Gejala berhasil dihapus');
    }
}