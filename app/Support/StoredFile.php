<?php

namespace App\Support;

use App\Models\TicketMessage;
use Illuminate\Http\UploadedFile;

class StoredFile
{
    public static function keep(TicketMessage $message, UploadedFile $file): void
    {
        $path = $file->store('tickets', 'local');
        if (! is_string($path) || $path === '') {
            abort(500, __('ui.flash.file_failed'));
        }

        $message->attachments()->create([
            'path' => $path,
            'original_name' => self::originalName($file->getClientOriginalName()),
            'mime' => $file->getMimeType() ?: 'application/octet-stream',
            'size' => (int) $file->getSize(),
        ]);
    }

    public static function originalName(string $name): string
    {
        $name = basename(str_replace('\\', '/', $name));
        $name = preg_replace('/[^\p{L}\p{N}._ -]+/u', '', $name) ?: 'file';

        return mb_substr($name, 0, 180);
    }
}
