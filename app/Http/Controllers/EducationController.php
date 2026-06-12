<?php

namespace App\Http\Controllers;

use App\Models\Education;
use Illuminate\Http\Request;

class EducationController extends Controller
{
    /**
     * Display a listing of all education materials.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $educations = Education::all();
        return view('education.index', compact('educations'));
    }
    
    /**
     * Display the specified education material.
     * Used for detail page view.
     *
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        $education = Education::findOrFail($id);
        return view('education.show', compact('education'));
    }
    
    /**
     * Get the specified education material as JSON.
     * Used for AJAX/modal popup.
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function getJson($id)
    {
        $education = Education::findOrFail($id);
        
        return response()->json([
            'success' => true,
            'id' => $education->id,
            'title' => $education->title,
            'content' => $education->content,
            'image' => $education->image,
            'video_url' => $education->video_url,
            'fun_fact' => $education->fun_fact ?? 'Paru-paru bisa mengembang dan mengempis seperti balon!',
            'created_at' => $education->created_at,
            'updated_at' => $education->updated_at
        ]);
    }
    
    /**
     * Alternative: Return JSON if requested, otherwise return view.
     *
     * @param int $id
     * @param Request $request
     * @return \Illuminate\View\View|\Illuminate\Http\JsonResponse
     */
    public function showWithJson($id, Request $request)
    {
        $education = Education::findOrFail($id);
        
        // If request expects JSON, return JSON
        if ($request->wantsJson() || $request->has('json')) {
            return response()->json([
                'success' => true,
                'id' => $education->id,
                'title' => $education->title,
                'content' => $education->content,
                'image' => $education->image,
                'video_url' => $education->video_url,
                'fun_fact' => $education->fun_fact ?? 'Paru-paru bisa mengembang dan mengempis seperti balon!'
            ]);
        }
        
        // Otherwise return view
        return view('education.show', compact('education'));
    }
}