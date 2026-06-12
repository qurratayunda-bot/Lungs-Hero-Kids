<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Badge;
use Illuminate\Http\Request;

class BadgeController extends Controller
{
    public function index()
    {
        $badges = Badge::all();
        return view('admin.badge.index', compact('badges'));
    }
    
    public function create()
    {
        return view('admin.badge.create');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'image' => 'required|url',
            'description' => 'required',
            'required_score' => 'required|integer'
        ]);
        
        Badge::create($request->all());
        return redirect()->route('admin.badge.index')->with('success', 'Badge berhasil ditambahkan');
    }
    
    public function edit($id)
    {
        $badge = Badge::findOrFail($id);
        return view('admin.badge.edit', compact('badge'));
    }
    
    public function update(Request $request, $id)
    {
        $badge = Badge::findOrFail($id);
        $badge->update($request->all());
        return redirect()->route('admin.badge.index')->with('success', 'Badge berhasil diupdate');
    }
    
    public function destroy($id)
    {
        Badge::destroy($id);
        return redirect()->route('admin.badge.index')->with('success', 'Badge berhasil dihapus');
    }
}