<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ThemeOptionsController extends Controller
{
    public function index()
    {
        $options = config('cms');
        return response()->json(['success' => true, 'data' => $options]);
    }

    public function update(Request $request)
    {
        // In production, persist options to DB or .env
        Cache::forget('cms_primary_menu');
        return response()->json(['success' => true, 'message' => 'Theme options updated.']);
    }
}
