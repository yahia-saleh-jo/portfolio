<?php
/**
 * includes/footer.php
 * The bottom of every page: copyright line, "back to top" button,
 * and the JavaScript file (loaded last so the HTML is ready before it runs).
 */
?>
<footer class="footer">
    <div class="container">
        <p>&copy; <?= date('Y') ?> <?= e($profile['name']) ?>. Built with HTML, CSS, JavaScript &amp; PHP.</p>
    </div>
</footer>

<button class="to-top" id="toTop" aria-label="Back to top">&uarr;</button>

<script src="assets/js/main.js"></script>
</body>
</html>
