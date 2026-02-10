<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VideoController extends Controller
{
    public function index(Request $request)
    {
        $query = Video::query();

        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->has('sort')) {
            if ($request->sort == 'order_asc')
                $query->orderBy('order', 'asc');
            elseif ($request->sort == 'order_desc')
                $query->orderBy('order', 'desc');
            elseif ($request->sort == 'title_asc')
                $query->orderBy('title', 'asc');
            elseif ($request->sort == 'title_desc')
                $query->orderBy('title', 'desc');
        } else {
            $query->orderBy('order');
        }

        $videos = $query->get();
        return view('admin.videos.index', compact('videos'));
    }

    public function create()
    {
        return view('admin.videos.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:50',
            'duration' => 'nullable|string|max:10',
            'video_url' => 'required|string',
            'thumbnail' => 'nullable|image|max:2048',
            'is_featured' => 'boolean',
            'is_highlight' => 'boolean',
            'order' => 'integer',
        ]);

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail_path'] = $request->file('thumbnail')->store('video_thumbs', 'public');
        }

        // If featured, unset other featured videos
        if ($request->has('is_featured')) {
            Video::where('is_featured', true)->update(['is_featured' => false]);
            $validated['is_featured'] = true;
        }

        Video::create($validated);

        return redirect()->route('admin.videos.index')->with('success', 'Video added successfully.');
    }

    public function edit(Video $video)
    {
        return view('admin.videos.edit', compact('video'));
    }

    public function update(Request $request, Video $video)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:50',
            'duration' => 'nullable|string|max:10',
            'video_url' => 'required|string',
            'thumbnail' => 'nullable|image|max:2048',
            'is_featured' => 'boolean',
            'is_highlight' => 'boolean',
            'order' => 'integer',
        ]);

        if ($request->hasFile('thumbnail')) {
            if ($video->thumbnail_path) {
                Storage::disk('public')->delete($video->thumbnail_path);
            }
            $validated['thumbnail_path'] = $request->file('thumbnail')->store('video_thumbs', 'public');
        }

        if ($request->has('is_featured')) {
            Video::where('is_featured', true)->where('id', '!=', $video->id)->update(['is_featured' => false]);
            $validated['is_featured'] = true;
        } else {
            $validated['is_featured'] = false;
        }

        $validated['is_highlight'] = $request->has('is_highlight');

        $video->update($validated);

        return redirect()->route('admin.videos.index')->with('success', 'Video updated successfully.');
    }

    public function destroy(Video $video)
    {
        if ($video->thumbnail_path) {
            Storage::disk('public')->delete($video->thumbnail_path);
        }
        $video->delete();
        return redirect()->route('admin.videos.index')->with('success', 'Video deleted successfully.');
    }
}
