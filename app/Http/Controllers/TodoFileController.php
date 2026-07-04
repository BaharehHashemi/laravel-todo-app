<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TodoFileController extends Controller
{
    /**
     * Stream the file attached to a todo belonging to the current user.
     *
     * This avoids depending on the "public/storage" symlink
     * (created via `php artisan storage:link`), which is easy to forget
     * and causes a 404 when the file is opened directly.
     */
    public function show(Todo $todo): StreamedResponse
    {
        abort_unless($todo->user_id === Auth::id(), 404);
        abort_unless($todo->file && Storage::disk('public')->exists($todo->file), 404);

        $disk = Storage::disk('public');
        $mime = $disk->mimeType($todo->file) ?: 'application/octet-stream';

        return $disk->response(
            $todo->file,
            $todo->file_original_name ?: basename($todo->file),
            ['Content-Type' => $mime]
        );
    }
}
