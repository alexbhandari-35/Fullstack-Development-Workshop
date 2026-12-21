<?php

// Escapes any value before it is printed in HTML.
function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Counts characters. Uses mbstring when available and falls back to strlen.
function textLength($value) {
    return function_exists('mb_strlen')
        ? mb_strlen($value, 'UTF-8')
        : strlen($value);
}

// Returns the uppercase first letter of a course title.
function firstLetter($value) {
    if (function_exists('mb_substr') && function_exists('mb_strtoupper')) {
        return mb_strtoupper(mb_substr($value, 0, 1, 'UTF-8'), 'UTF-8');
    }

    return strtoupper(substr($value, 0, 1));
}

// Detects the real MIME type of an uploaded file.
// Uses fileinfo when available and falls back to getimagesize for image checks.
function detectImageMime($tmpName) {
    if (class_exists('finfo')) {
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        return $finfo->file($tmpName);
    }

    $info = @getimagesize($tmpName);
    return $info === false ? null : ($info['mime'] ?? null);
}

// The only values allowed in Course.CourseLevel.
function courseLevels() {
    return ['Beginner', 'Intermediate', 'Advanced'];
}

// CSS class suffix for a level badge.
function levelClass($level) {
    return match ($level) {
        'Intermediate' => 'intermediate',
        'Advanced' => 'advanced',
        default => 'beginner',
    };
}

// Reads a trimmed text field from $_POST safely.
function postValue($key) {
    return isset($_POST[$key]) && is_string($_POST[$key])
        ? trim($_POST[$key])
        : '';
}
