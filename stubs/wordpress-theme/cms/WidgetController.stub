<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Cms\Widget;
use Illuminate\Http\Request;

class WidgetController extends Controller
{
    public function index()
    {
        $widgets = Widget::orderBy('location')->orderBy('order')->get();
        return response()->json(['success' => true, 'data' => $widgets]);
    }

    public function store(Request $request)
    {
        $widget = Widget::create($request->validate([
            'title'     => 'required|string|max:255',
            'content'   => 'nullable|string',
            'location'  => 'required|string|max:100',
            'order'     => 'integer',
            'is_active' => 'boolean',
        ]));
        return response()->json(['success' => true, 'data' => $widget], 201);
    }

    public function destroy(Widget $widget)
    {
        $widget->delete();
        return response()->json(['success' => true]);
    }
}
