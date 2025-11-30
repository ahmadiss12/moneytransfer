<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;

class SecureFileController extends Controller
{
    public function show($path)
    {
        if (!Storage::disk('private')->exists($path)) {
            abort(404);
        }

        return response()->file(
            Storage::disk('private')->path($path)
        );
    }
}


