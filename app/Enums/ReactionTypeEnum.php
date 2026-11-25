<?php

namespace App\Enums;

enum ReactionTypeEnum: string
{
    case LIKE = 'like';
    case DISLIKE = 'dislike';
    case SAD = 'sad';
    case LAUGH = 'laugh';
}
