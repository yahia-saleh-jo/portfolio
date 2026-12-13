<?php
/**
 * includes/header.php
 * The top of every page: the <head> (title, meta tags, CSS link)
 * and the navigation bar.
 */

// The menu links: "section id" => "text shown".
$navItems = [
    'home'     => 'Home',
    'about'    => 'About',
    'skills'   => 'Skills',
    'projects' => 'Projects',
    'contact'  => 'Contact',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!-- viewport: tells phones to use the real screen width (needed for responsive design) -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Personal portfolio of <?= e($profile['name']) ?>: about, skills, projects and contact.">
    <title><?= e(SITE_NAME) ?> | Portfolio</title>

    <!-- Tab icon drawn with SVG, so no image file is needed -->
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><circle cx='50' cy='50' r='50' fill='%2338bdf8'/><text x='50' y='67' font-size='50' text-anchor='middle' font-family='Arial' font-weight='bold' fill='%230f172a'>Y</text></svg>">

    <!-- One stylesheet for the whole site -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="navbar" id="navbar">
    <div class="container navbar__inner">
        <!-- Logo: clicking it goes back to the top -->
        <a href="#home" class="navbar__logo"><?= e(explode(' ', $profile['name'])[0]) ?><span>.</span></a>

        <nav aria-label="Main menu">
            <ul class="navbar__links" id="navLinks">
                <?php foreach ($navItems as $id => $label): ?>
                    <li><a href="#<?= e($id) ?>" class="navbar__link"><?= e($label) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </nav>

        <!-- Hamburger button: visible on phones only (see CSS) -->
        <button class="navbar__toggle" id="menuToggle" aria-label="Open menu" aria-expanded="false" aria-controls="navLinks">
            <span></span><span></span><span></span>
        </button>
    </div>
</header>
