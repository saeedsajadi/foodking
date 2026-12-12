<?php

namespace App\Enums;

enum ContactStatus: string
{
    case New = 'new';
    case InProgress = 'in_progress';
    case Quoted = 'quoted';
    case Won = 'won';
    case Lost = 'lost';
    case Spam = 'spam';
    case Archived = 'archived';

    public function label(): string
    {
        return match ($this) {
            self::New => 'New',
            self::InProgress => 'In progress',
            self::Quoted => 'Quoted',
            self::Won => 'Won',
            self::Lost => 'Lost',
            self::Spam => 'Spam',
            self::Archived => 'Archived',
        };
    }
}
