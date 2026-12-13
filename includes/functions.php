<?php
/**
 * ---------------------------------------------------------------------------
 * includes/functions.php
 * ---------------------------------------------------------------------------
 * Small reusable helper functions used across the site.
 */

/**
 * Escape text before printing it inside HTML.
 *
 * Why? If a value contains characters like < or ", the browser could read
 * them as HTML code. htmlspecialchars() turns them into safe text.
 * This protects the site from an attack called XSS (Cross-Site Scripting).
 *
 * Usage:  <?= e($name) ?>
 */
function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

/**
 * Load a section file (from the sections folder) by its name.
 * Example: section('about') loads sections/about.php
 *
 * "global" gives the section access to the content variables
 * defined in data/content.php.
 */
function section(string $name): void
{
    global $profile, $about, $skills, $projects, $categories;
    require __DIR__ . '/../sections/' . $name . '.php';
}

/**
 * Read one text field from the submitted form, cleaned up:
 *  - trim()        removes spaces at the start and end
 *  - str_replace() removes hidden characters that could break emails
 *  - mb_substr()   cuts the text to a maximum length (mb_ supports Arabic)
 */
function input(string $key, int $maxLength): string
{
    $value = trim((string) ($_POST[$key] ?? ''));
    $value = str_replace(["\r", "\0"], '', $value);
    return mb_substr($value, 0, $maxLength);
}
