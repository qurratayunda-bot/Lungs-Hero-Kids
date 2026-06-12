<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Badge;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class BadgeController extends Controller
{
    /**
     * Display a listing of the badges.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $badges = Badge::orderBy('required_score', 'asc')->get();
        return view('admin.badge.index', compact('badges'));
    }
    
    /**
     * Show the form for creating a new badge.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('admin.badge.create');
    }
    
    /**
     * Store a newly created badge in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'image_file' => 'required|string|max:255',
                'image' => 'nullable|string|max:255',
                'description' => 'required|string',
                'required_score' => 'required|integer|min:0',
            ], [
                'name.required' => 'Nama badge wajib diisi',
                'name.max' => 'Nama badge maksimal 255 karakter',
                'image_file.required' => 'Nama file gambar wajib diisi',
                'image_file.max' => 'Nama file gambar maksimal 255 karakter',
                'description.required' => 'Deskripsi badge wajib diisi',
                'required_score.required' => 'Skor yang dibutuhkan wajib diisi',
                'required_score.integer' => 'Skor harus berupa angka',
                'required_score.min' => 'Skor minimal 0',
            ]);
            
            Badge::create($validated);
            
            return redirect()
                ->route('admin.badge.index')
                ->with('success', '✅ Badge berhasil ditambahkan!');
                
        } catch (\Exception $e) {
            Log::error('Error creating badge: ' . $e->getMessage());
            
            return back()
                ->withInput()
                ->with('error', '❌ Terjadi kesalahan saat menambahkan badge. Silakan coba lagi.');
        }
    }
    
    /**
     * Show the form for editing the specified badge.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        $badge = Badge::findOrFail($id);
        return view('admin.badge.edit', compact('badge'));
    }
    
    /**
     * Update the specified badge in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        try {
            $badge = Badge::findOrFail($id);
            
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'image_file' => 'required|string|max:255',
                'image' => 'nullable|string|max:255',
                'description' => 'required|string',
                'required_score' => 'required|integer|min:0',
            ], [
                'name.required' => 'Nama badge wajib diisi',
                'name.max' => 'Nama badge maksimal 255 karakter',
                'image_file.required' => 'Nama file gambar wajib diisi',
                'image_file.max' => 'Nama file gambar maksimal 255 karakter',
                'description.required' => 'Deskripsi badge wajib diisi',
                'required_score.required' => 'Skor yang dibutuhkan wajib diisi',
                'required_score.integer' => 'Skor harus berupa angka',
                'required_score.min' => 'Skor minimal 0',
            ]);
            
            $badge->update($validated);
            
            return redirect()
                ->route('admin.badge.index')
                ->with('success', '✅ Badge berhasil diperbarui!');
                
        } catch (\Exception $e) {
            Log::error('Error updating badge: ' . $e->getMessage());
            
            return back()
                ->withInput()
                ->with('error', '❌ Terjadi kesalahan saat memperbarui badge. Silakan coba lagi.');
        }
    }
    
    /**
     * Remove the specified badge from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        try {
            $badge = Badge::findOrFail($id);
            
            // Cek apakah badge sudah dimiliki oleh user
            $hasUsers = \App\Models\UserBadge::where('badge_id', $id)->exists();
            
            if ($hasUsers) {
                return back()->with('error', '❌ Badge tidak dapat dihapus karena sudah dimiliki oleh beberapa siswa.');
            }
            
            $badge->delete();
            
            return redirect()
                ->route('admin.badge.index')
                ->with('success', '✅ Badge berhasil dihapus!');
                
        } catch (\Exception $e) {
            Log::error('Error deleting badge: ' . $e->getMessage());
            
            return back()
                ->with('error', '❌ Terjadi kesalahan saat menghapus badge. Silakan coba lagi.');
        }
    }
    
    /**
     * Display the specified badge.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        $badge = Badge::findOrFail($id);
        return view('admin.badge.show', compact('badge'));
    }
}