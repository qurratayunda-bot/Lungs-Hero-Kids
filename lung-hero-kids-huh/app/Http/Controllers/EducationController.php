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
     * Display the specified education material as JSON response.
     * This method returns fun_fact and other details in JSON format.
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $education = Education::findOrFail($id);
        
        // Return JSON response with fun_fact
        return response()->json([
            'id' => $education->id,
            'title' => $education->title,
            'content' => $education->content,
            'image' => $education->image,
            'video_url' => $education->video_url ?? null,
            'fun_fact' => $education->fun_fact ?? 'Paru-paru bisa mengembang dan mengempis seperti balon!',
            'created_at' => $education->created_at,
            'updated_at' => $education->updated_at
        ]);
    }
    
    /**
     * Get the specified education material as HTML view.
     * Used for detail page.
     *
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function view($id)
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
    public function getEducationJson($id)
    {
        $education = Education::findOrFail($id);
        return response()->json([
            'id' => $education->id,
            'title' => $education->title,
            'content' => $education->content,
            'image' => $education->image,
            'video_url' => $education->video_url,
            'fun_fact' => $education->fun_fact ?? 'Paru-paru yang sehat membuat kita kuat beraktivitas!',
            'created_at' => $education->created_at,
            'updated_at' => $education->updated_at
        ]);
    }
    
    /**
     * Alternative: Use the same method but return JSON if requested.
     * This allows one method to handle both HTML and JSON responses.
     *
     * @param int $id
     * @param Request $request
     * @return \Illuminate\View\View|\Illuminate\Http\JsonResponse
     */
    public function showJson($id, Request $request)
    {
        $education = Education::findOrFail($id);
        
        // If request expects JSON, return JSON
        if ($request->wantsJson() || $request->has('json')) {
            return response()->json([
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