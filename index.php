<?php
/**
 * ---------------------------------------------------------------------------
 * index.php  (the home page, the entry point of the site)
 * ---------------------------------------------------------------------------
 * This file does not contain the content itself. It only assembles the page:
 *   header  ->  5 sections  ->  footer
 * Each part lives in its own file, which keeps the project tidy:
 * to edit the Skills section you open sections/skills.php only.
 */

require_once __DIR__ . '/includes/bootstrap.php';

require __DIR__ . '/includes/header.php';
?>

<main>
    <?php
    // The order here is the order of the sections on the page.
    section('home');
    section('about');
    section('skills');
    section('projects');
    section('contact');
    ?>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
