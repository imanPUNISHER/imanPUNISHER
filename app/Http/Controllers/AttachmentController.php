<?php

namespace App\Http\Controllers;

use App\Models\TicketAttachment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AttachmentController extends Controller
{
    public function show(Request $request, TicketAttachment $attachment): StreamedResponse
    {
        $attachment->loadMissing('message.ticket');
        $ticket = $attachment->message?->ticket;
        abort_if($ticket === null, 404);
        $this->authorize('view', $ticket);

        if (! Storage::disk('local')->exists($attachment->path) || str_contains($attachment->path, '..')) {
            abort(404);
        }

        return Storage::disk('local')->download($attachment->path, $attachment->original_name);
    }
}
