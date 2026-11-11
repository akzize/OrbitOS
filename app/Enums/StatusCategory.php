<?php

namespace App\Enums;

enum StatusCategory: string
{
    case Backlog = 'backlog';
    case Todo = 'todo';
    case InProgress = 'in_progress';
    case Waiting = 'waiting';
    case Review = 'review';
    case Done = 'done';
    case Cancelled = 'cancelled';

    /**
     * Determine if tasks in this category are no longer open work.
     */
    public function isClosed(): bool
    {
        return in_array($this, [self::Done, self::Cancelled], true);
    }
}
