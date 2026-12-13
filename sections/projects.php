<?php
/**
 * sections/projects.php  -  Section 4: Projects
 * Uses: $projects, $categories (from data/content.php)
 *
 * Each card has data-category; the filter buttons (JavaScript)
 * hide the cards whose category does not match.
 */
?>
<section id="projects" class="section">
    <div class="container">
        <h2 class="section__title">My <span>Projects</span></h2>

        <!-- Filter buttons, built from $categories -->
        <div class="filters" role="group" aria-label="Filter projects">
            <button class="filters__btn is-active" data-filter="all">All</button>
            <?php foreach ($categories as $key => $label): ?>
                <button class="filters__btn" data-filter="<?= e($key) ?>"><?= e($label) ?></button>
            <?php endforeach; ?>
        </div>

        <div class="projects">
            <?php foreach ($projects as $project): ?>
                <article class="card reveal" data-category="<?= e($project['category']) ?>">
                    <div class="card__cover" aria-hidden="true"><?= e($project['icon']) ?></div>

                    <div class="card__body">
                        <span class="card__tag"><?= e($categories[$project['category']] ?? '') ?></span>
                        <h3 class="card__title"><?= e($project['title']) ?></h3>
                        <p class="card__desc"><?= e($project['desc']) ?></p>

                        <ul class="card__tech">
                            <?php foreach ($project['tech'] as $tech): ?>
                                <li><?= e($tech) ?></li>
                            <?php endforeach; ?>
                        </ul>

                        <div class="card__links">
                            <?php if (!empty($project['demo'])): // a live version inside this site ?>
                                <a href="<?= e($project['demo']) ?>" class="card__link">Live demo &rarr;</a>
                            <?php endif; ?>
                            <?php if ($project['link'] !== ''): // no button for private projects ?>
                                <a href="<?= e($project['link']) ?>" class="card__link" target="_blank" rel="noopener">View code &rarr;</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
