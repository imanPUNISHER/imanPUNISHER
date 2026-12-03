<?php

namespace App\Policies;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\User;

class TicketPolicy
{
    public function view(User $user, Ticket $ticket): bool
    {
        return $user->isStaff() || $ticket->user_id === $user->id;
    }

    public function reply(User $user, Ticket $ticket): bool
    {
        if ($user->isBanned() || $ticket->status === TicketStatus::Closed) {
            return false;
        }

        return $ticket->user_id === $user->id;
    }

    public function close(User $user, Ticket $ticket): bool
    {
        return $ticket->user_id === $user->id && $ticket->status !== TicketStatus::Closed;
    }

    public function reopen(User $user, Ticket $ticket): bool
    {
        return $ticket->user_id === $user->id && $ticket->status === TicketStatus::Closed;
    }
}
