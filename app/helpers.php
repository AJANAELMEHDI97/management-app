<?php

function status_badge_class($status)
{
    return match ($status) {
        'todo' => 'bg-gray-200 text-gray-800',
        'in_progress' => 'bg-blue-200 text-blue-800',
        'done' => 'bg-green-200 text-green-800',
        default => 'bg-gray-100 text-gray-600',
    };
}

function priority_badge_class($priority)
{
    return match ($priority) {
        'low' => 'bg-green-100 text-green-800',
        'medium' => 'bg-yellow-100 text-yellow-800',
        'high' => 'bg-red-100 text-red-800',
        default => 'bg-gray-100 text-gray-600',
    };
}
