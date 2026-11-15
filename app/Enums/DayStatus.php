<?php

namespace App\Enums;

enum DayStatus: string
{
    case Empty = 'empty';
    case NothingClosed = 'nothing_closed';
    case InProgress = 'in_progress';
    case AllFocusDone = 'all_focus_done';
}
