<?php
/**
 * sections/home.php  -  Section 1: Home (the first screen visitors see)
 * Uses: $profile (from data/content.php)
 */

// Show the photo only if the file really exists; otherwise show initials.
$hasPhoto = is_file(__DIR__ . '/../' . $profile['photo']);

// Initials, e.g. "Yahia Saleh" -> "YS"
$initials = '';
foreach (explode(' ', $profile['name']) as $word) {
    $initials .= mb_substr($word, 0, 1);
}
?>
<section id="home" class="hero">
    <div class="container hero__inner">

        <div class="hero__text">
            <p class="hero__hello">Hello, I'm</p>
            <h1 class="hero__name"><?= e($profile['name']) ?></h1>

            <!-- JavaScript reads data-titles and types them one by one -->
            <h2 class="hero__title">
                <span id="typed" data-titles="<?= e(json_encode($profile['titles'])) ?>"><?= e($profile['titles'][0]) ?></span><span class="hero__cursor">|</span>
            </h2>

            <p class="hero__intro"><?= e($profile['intro']) ?></p>

            <div class="hero__buttons">
                <a href="#projects" class="btn btn--primary">View my work</a>
                <a href="#contact" class="btn btn--outline">Contact me</a>
            </div>
        </div>

        <div class="hero__image">
            <?php if ($hasPhoto): ?>
                <img src="<?= e($profile['photo']) ?>" alt="Photo of <?= e($profile['name']) ?>" class="avatar">
            <?php else: ?>
                <div class="avatar avatar--initials" aria-hidden="true"><?= e($initials) ?></div>
            <?php endif; ?>
        </div>

    </div>
</section>
