<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Education;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class EducationController extends Controller
{
    /**
     * Display a listing of the education materials.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $educations = Education::orderBy('created_at', 'desc')->get();
        return view('admin.education.index', compact('educations'));
    }
    
    /**
     * Show the form for creating a new education material.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('admin.education.create');
    }
    
    /**
     * Store a newly created education material in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'content' => 'required|string',
                'image' => 'required|url',
                'video_url' => 'nullable|url',
            ], [
                'title.required' => 'Judul materi wajib diisi',
                'title.max' => 'Judul maksimal 255 karakter',
                'content.required' => 'Konten materi wajib diisi',
                'image.required' => 'URL gambar wajib diisi',
                'image.url' => 'Format URL gambar tidak valid',
                'video_url.url' => 'Format URL video tidak valid',
            ]);
            
            Education::create($validated);
            
            return redirect()
                ->route('admin.education.index')
                ->with('success', '✅ Materi edukasi berhasil ditambahkan!');
                
        } catch (\Exception $e) {
            Log::error('Error creating education: ' . $e->getMessage());
            
            return back()
                ->withInput()
                ->with('error', '❌ Terjadi kesalahan saat menambahkan materi. Silakan coba lagi.');
        }
    }
    
    /**
     * Show the form for editing the specified education material.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        $education = Education::findOrFail($id);
        return view('admin.education.edit', compact('education'));
    }
    
    /**
     * Update the specified education material in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        try {
            $education = Education::findOrFail($id);
            
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'content' => 'required|string',
                'image' => 'required|url',
                'video_url' => 'nullable|url',
            ], [
                'title.required' => 'Judul materi wajib diisi',
                'title.max' => 'Judul maksimal 255 karakter',
                'content.required' => 'Konten materi wajib diisi',
                'image.required' => 'URL gambar wajib diisi',
                'image.url' => 'Format URL gambar tidak valid',
                'video_url.url' => 'Format URL video tidak valid',
            ]);
            
            $education->update($validated);
            
            return redirect()
                ->route('admin.education.index')
                ->with('success', '✅ Materi edukasi berhasil diperbarui!');
                
        } catch (\Exception $e) {
            Log::error('Error updating education: ' . $e->getMessage());
            
            return back()
                ->withInput()
                ->with('error', '❌ Terjadi kesalahan saat memperbarui materi. Silakan coba lagi.');
        }
    }
    
    /**
     * Remove the specified education material from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        try {
            $education = Education::findOrFail($id);
            $education->delete();
            
            return redirect()
                ->route('admin.education.index')
                ->with('success', '✅ Materi edukasi berhasil dihapus!');
                
        } catch (\Exception $e) {
            Log::error('Error deleting education: ' . $e->getMessage());
            
            return back()
                ->with('error', '❌ Terjadi kesalahan saat menghapus materi. Silakan coba lagi.');
        }
    }
    
    /**
     * Display the specified education material.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        $education = Education::findOrFail($id);
        return view('admin.education.show', compact('education'));
    }
}