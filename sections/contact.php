<?php
/**
 * sections/contact.php  -  Section 5: Contact
 * Uses: $profile (from data/content.php)
 *
 * The form sends its data to handlers/contact-handler.php.
 * - With JavaScript: the data is sent in the background (fetch) and the
 *   result appears under the button without reloading the page.
 * - Without JavaScript: the browser posts the form normally, the handler
 *   redirects back here with ?status=sent or ?status=error.
 * - On the GitHub Pages copy (data-mode="static") there is no PHP, so
 *   JavaScript opens the visitor's email app with the message filled in.
 */
$status = $_GET['status'] ?? '';
?>
<section id="contact" class="section section--alt">
    <div class="container">
        <h2 class="section__title">Contact <span>Me</span></h2>

        <div class="contact">
            <!-- Left: contact details -->
            <div class="contact__info reveal">
                <p>Have a question or an idea? Send me a message and I'll reply soon.</p>
                <p>📧 <a href="mailto:<?= e($profile['email']) ?>"><?= e($profile['email']) ?></a></p>
                <p>📞 <a href="tel:<?= e($profile['phone']) ?>" dir="ltr"><?= e($profile['phone']) ?></a></p>
                <p>💬 <a href="https://wa.me/<?= e(ltrim($profile['phone'], '+')) ?>" target="_blank" rel="noopener">Chat on WhatsApp</a></p>
                <p>📍 <?= e($profile['location']) ?></p>

                <div class="contact__socials">
                    <?php foreach ($profile['socials'] as $label => $url): ?>
                        <?php if ($url === '#') continue; // skip links that aren't filled in yet ?>
                        <a href="<?= e($url) ?>" target="_blank" rel="noopener"><?= e($label) ?></a>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Right: the form. novalidate = we use our own JavaScript checks -->
            <form class="form reveal" id="contactForm" action="handlers/contact-handler.php" method="POST" novalidate
                  data-mode="<?= STATIC_SITE ? 'static' : 'php' ?>" data-email="<?= e($profile['email']) ?>">

                <!-- Honeypot: hidden from people; spam bots fill it and get ignored -->
                <input type="text" name="website" class="form__trap" tabindex="-1" autocomplete="off" aria-hidden="true">

                <label class="form__field">Name
                    <input type="text" name="name" required maxlength="100">
                </label>
                <label class="form__field">Email
                    <input type="email" name="email" required maxlength="150">
                </label>
                <label class="form__field">Subject
                    <input type="text" name="subject" maxlength="150">
                </label>
                <label class="form__field">Message
                    <textarea name="message" rows="5" required maxlength="2000"></textarea>
                </label>

                <button type="submit" class="btn btn--primary">Send message</button>

                <!-- role="status": screen readers read the result out loud -->
                <p class="form__status <?= $status === 'sent' ? 'is-ok' : ($status === 'error' ? 'is-error' : '') ?>" id="formStatus" role="status">
                    <?php if ($status === 'sent'): ?>Thank you! Your message has been sent.
                    <?php elseif ($status === 'error'): ?>Please check your name, email and message, then try again.
                    <?php endif; ?>
                </p>
            </form>
        </div>
    </div>
</section>
