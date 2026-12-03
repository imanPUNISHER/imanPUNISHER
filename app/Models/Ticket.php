<?php

namespace App\Models;

use App\Enums\TicketCategory;
use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Ticket extends Model
{
    protected $fillable = [
        'number',
        'user_id',
        'assignee_id',
        'subject',
        'category',
        'priority',
        'status',
        'awaiting_staff',
        'awaiting_user',
        'last_reply_at',
        'closed_at',
    ];

    protected function casts(): array
    {
        return [
            'category' => TicketCategory::class,
            'priority' => TicketPriority::class,
            'status' => TicketStatus::class,
            'awaiting_staff' => 'boolean',
            'awaiting_user' => 'boolean',
            'last_reply_at' => 'datetime',
            'closed_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'number';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(TicketMessage::class);
    }

    public static function openFor(User $user, array $attributes): self
    {
        return DB::transaction(function () use ($user, $attributes) {
            $ticket = new self;
            $ticket->number = 'TMP-'.str_replace('-', '', (string) Str::uuid());
            $ticket->user_id = $user->id;
            $ticket->subject = $attributes['subject'];
            $ticket->category = $attributes['category'];
            $ticket->priority = $attributes['priority'];
            $ticket->status = TicketStatus::Open;
            $ticket->awaiting_staff = true;
            $ticket->awaiting_user = false;
            $ticket->last_reply_at = now();
            $ticket->save();

            $ticket->number = sprintf('TK-%05d', $ticket->id);
            $ticket->save();

            return $ticket;
        });
    }
}
