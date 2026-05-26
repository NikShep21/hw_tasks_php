<?php

function e($value)
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function selected($currentValue, $optionValue)
{
    return $currentValue === $optionValue ? 'selected' : '';
}

function checked($value)
{
    return (int)$value === 1 ? 'checked' : '';
}

function formatDateTime($datetime)
{
    return date('d.m.Y H:i', strtotime($datetime));
}

function datetimeLocalValue($datetime)
{
    return date('Y-m-d\TH:i', strtotime($datetime));
}

function formatDuration($minutes)
{
    $minutes = (int)$minutes;

    if ($minutes === 60) {
        return '1 час';
    }

    if ($minutes < 60) {
        return $minutes . ' мин.';
    }

    $hours = floor($minutes / 60);
    $restMinutes = $minutes % 60;

    if ($restMinutes === 0) {
        return $hours . ' ч.';
    }

    return $hours . ' ч. ' . $restMinutes . ' мин.';
}
