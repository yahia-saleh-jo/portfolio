<?php
/**
 * sections/about.php  -  Section 2: About me
 * Uses: $about, $profile (from data/content.php)
 */
?>
<section id="about" class="section">
    <div class="container">
        <h2 class="section__title">About <span>Me</span></h2>

        <div class="about">
            <!-- Left: bio paragraphs -->
            <div class="about__text reveal">
                <?php foreach ($about['paragraphs'] as $paragraph): ?>
                    <p><?= e($paragraph) ?></p>
                <?php endforeach; ?>

                <?php if ($profile['cv'] !== ''): ?>
                    <a href="<?= e($profile['cv']) ?>" class="btn btn--primary" download>Download CV</a>
                <?php endif; ?>
            </div>

            <!-- Right: quick facts list -->
            <ul class="about__facts reveal">
                <?php foreach ($about['facts'] as $label => $value): ?>
                    <li><strong><?= e($label) ?>:</strong> <?= e($value) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>
