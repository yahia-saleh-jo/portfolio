<?php
/**
 * sections/skills.php  -  Section 3: Skills
 * Uses: $skills (from data/content.php)
 *
 * Each skill bar starts empty; JavaScript fills it to data-level
 * when the visitor scrolls to it.
 */
?>
<section id="skills" class="section section--alt">
    <div class="container">
        <h2 class="section__title">My <span>Skills</span></h2>

        <div class="skills">
            <?php foreach ($skills as $group => $items): ?>
                <div class="skills__group reveal">
                    <h3 class="skills__group-title"><?= e($group) ?></h3>

                    <?php foreach ($items as $name => $level): ?>
                        <div class="skill">
                            <div class="skill__head">
                                <span><?= e($name) ?></span>
                                <span><?= (int) $level ?>%</span>
                            </div>
                            <!-- role="progressbar" lets screen readers announce the level -->
                            <div class="skill__bar" role="progressbar" aria-label="<?= e($name) ?>"
                                 aria-valuenow="<?= (int) $level ?>" aria-valuemin="0" aria-valuemax="100">
                                <div class="skill__fill" data-level="<?= (int) $level ?>"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
