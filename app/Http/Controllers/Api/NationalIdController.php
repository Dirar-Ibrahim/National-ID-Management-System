<?php

namespace App\Http\Controllers\Api;

use App\Models\NationalId;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class NationalIdController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {


        $query = NationalId::query();

        // Search functionality
        if ($request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->Where('full_name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $nationalIds = $query->orderBy('created_at', 'desc')->paginate(10);

        return response()->json($nationalIds);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'address' => 'nullable|string'
        ]);

        $data = $request->only(['full_name', 'phone', 'address']);

        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . $image->getClientOriginalName();
            $imagePath = $image->storeAs('id-images', $filename, 'public');
            $data['image_path'] = $imagePath;
        }

        $nationalId = NationalId::create($data);

        return response()->json($nationalId, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $nationalId = NationalId::findOrFail($id);
        return response()->json($nationalId);
    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $nationalId = NationalId::findOrFail($id);

        $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'address' => 'nullable|string'
        ]);

        $data = $request->only(['full_name', 'phone', 'address']);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($nationalId->image_path) {
                Storage::disk('public')->delete($nationalId->image_path);
            }

            $image = $request->file('image');
            $filename = time() . '_' . $image->getClientOriginalName();
            $imagePath = $image->storeAs('id-images', $filename, 'public');
            $data['image_path'] = $imagePath;
        }

        $nationalId->update($data);

        return response()->json($nationalId);
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $nationalId = NationalId::findOrFail($id);

        // Delete image file
        if ($nationalId->image_path) {
            Storage::disk('public')->delete($nationalId->image_path);
        }

        $nationalId->delete();

        return response()->json(['message' => 'National ID deleted successfully']);
    }

    public function search(Request $request)
    {
        $request->validate([
            'term' => 'required|string|min:1'
        ]);

        $term = $request->term;

        $results = NationalId::where(function ($query) use ($term) {
            $query->Where('full_name', 'like', "%{$term}%")
                ->orWhere('phone', 'like', "%{$term}%");
        })
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'results' => $results,
            'count' => $results->count()
        ]);
    }
}
