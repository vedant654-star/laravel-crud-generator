<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Cms\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function store(Request $request)
    {
        $request->validate(['file' => 'required|file|max:10240']);

        $path  = $request->file('file')->store('cms/media', 'public');
        $media = Media::create([
            'filename'  => $request->file('file')->getClientOriginalName(),
            'path'      => $path,
            'mime_type' => $request->file('file')->getMimeType(),
            'size'      => $request->file('file')->getSize(),
        ]);

        return response()->json(['success' => true, 'media' => $media, 'url' => Storage::url($path)]);
    }

    public function destroy(Media $media)
    {
        Storage::disk('public')->delete($media->path);
        $media->delete();
        return response()->json(['success' => true]);
    }
}
