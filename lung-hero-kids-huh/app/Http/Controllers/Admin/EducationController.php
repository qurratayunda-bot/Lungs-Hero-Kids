<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Education;
use Illuminate\Http\Request;

class EducationController extends Controller
{
    public function index()
    {
        $educations = Education::all();
        return view('admin.education.index', compact('educations'));
    }
    
    public function create()
    {
        return view('admin.education.create');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
            'image' => 'nullable|url'
        ]);
        
        Education::create($request->all());
        return redirect()->route('admin.education.index')->with('success', 'Materi berhasil ditambahkan');
    }
    
    public function edit($id)
    {
        $education = Education::findOrFail($id);
        return view('admin.education.edit', compact('education'));
    }
    
    public function update(Request $request, $id)
    {
        $education = Education::findOrFail($id);
        $education->update($request->all());
        return redirect()->route('admin.education.index')->with('success', 'Materi berhasil diupdate');
    }
    
    public function destroy($id)
    {
        Education::destroy($id);
        return redirect()->route('admin.education.index')->with('success', 'Materi berhasil dihapus');
    }
}