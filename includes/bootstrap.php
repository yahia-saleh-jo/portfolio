<?php
/**
 * ---------------------------------------------------------------------------
 * includes/bootstrap.php
 * ---------------------------------------------------------------------------
 * The "starter" file. Each page requires this one file, and it loads
 * everything else the page needs, in the right order:
 *   1. settings   (config/config.php)
 *   2. helpers    (includes/functions.php)
 *   3. content    (data/content.php)
 *
 * require_once loads a file only once, even if it is asked for twice.
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/../data/content.php';
