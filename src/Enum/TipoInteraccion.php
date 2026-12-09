<?php

namespace App\Enum;

enum TipoInteraccion: string
{
    case LIKE = 'like';
    case DISLIKE = 'dislike';
    case COMMENT = 'comment';
}
