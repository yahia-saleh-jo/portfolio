/* ==========================================================================
   assets/js/main.js
   --------------------------------------------------------------------------
   All the interactive behavior of the site. Each feature is one function,
   and they are all started at the bottom of the file in init().

     1. initMobileMenu()     hamburger menu on phones
     2. initScrollEffects()  navbar shadow, active link, back-to-top button
     3. initTypingEffect()   typed job titles in the Home section
     4. initReveal()         fade-in on scroll + skill bars filling up
     5. initProjectFilter()  All / Study / Training / Personal buttons
     6. initContactForm()    check the form, then send it to PHP

   "use strict" makes JavaScript report common mistakes as errors.
   ========================================================================== */
'use strict';


/* --------------------------------------------------------------------------
   1. Mobile menu
   Clicking the hamburger adds/removes the class .is-open; the CSS does the
   rest (shows the links, turns the icon into an X).
   -------------------------------------------------------------------------- */
function initMobileMenu() {
  const toggle = document.getElementById('menuToggle');
  const links = document.getElementById('navLinks');

  function setOpen(open) {
    links.classList.toggle('is-open', open);
    toggle.classList.toggle('is-open', open);
    toggle.setAttribute('aria-expanded', String(open)); // for screen readers
  }

  toggle.addEventListener('click', () => {
    setOpen(!links.classList.contains('is-open'));
  });

  // Close the menu after choosing a link
  links.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => setOpen(false));
  });
}


/* --------------------------------------------------------------------------
   2. Scroll effects
   Runs on every scroll:
     - adds a shadow to the navbar once the page is scrolled
     - highlights the menu link of the section on screen
     - shows the back-to-top button after 500px
   -------------------------------------------------------------------------- */
function initScrollEffects() {
  const navbar = document.getElementById('navbar');
  const toTop = document.getElementById('toTop');
  const sections = document.querySelectorAll('main section');
  const navLinks = document.querySelectorAll('.navbar__link');

  function onScroll() {
    const y = window.scrollY;

    navbar.classList.toggle('is-scrolled', y > 20);
    toTop.classList.toggle('is-visible', y > 500);

    // The last section whose top we have scrolled past is the current one
    let current = 'home';
    sections.forEach((section) => {
      if (y >= section.offsetTop - 120) {
        current = section.id;
      }
    });

    navLinks.forEach((link) => {
      link.classList.toggle('is-active', link.getAttribute('href') === `#${current}`);
    });
  }

  // { passive: true } tells the browser we won't block scrolling (smoother)
  window.addEventListener('scroll', onScroll, { passive: true });
  toTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
  onScroll(); // run once on load
}


/* --------------------------------------------------------------------------
   3. Typing effect
   The titles come from PHP through the data-titles attribute (JSON).
   The function types a title letter by letter, waits, deletes it,
   then moves to the next one, forever.
   -------------------------------------------------------------------------- */
function initTypingEffect() {
  const el = document.getElementById('typed');
  if (!el) return;

  const titles = JSON.parse(el.dataset.titles);
  let titleIndex = 0;   // which title
  let charIndex = 0;    // how many letters are shown
  let deleting = false;

  function tick() {
    const word = titles[titleIndex];
    el.textContent = word.slice(0, charIndex);

    let delay = deleting ? 50 : 100;    // deleting is faster than typing

    if (!deleting && charIndex < word.length) {
      charIndex++;                       // type one more letter
    } else if (deleting && charIndex > 0) {
      charIndex--;                       // delete one letter
    } else if (!deleting) {
      deleting = true;                   // word complete: pause, then delete
      delay = 1500;
    } else {
      deleting = false;                  // word deleted: go to next title
      titleIndex = (titleIndex + 1) % titles.length; // % loops back to 0
    }

    setTimeout(tick, delay);
  }

  tick();
}


/* --------------------------------------------------------------------------
   4. Reveal on scroll
   IntersectionObserver tells us when an element enters the screen.
   We then add .is-visible (CSS fades it in) and fill any skill bars inside.
   -------------------------------------------------------------------------- */
function initReveal() {
  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (!entry.isIntersecting) return;

      entry.target.classList.add('is-visible');

      entry.target.querySelectorAll('.skill__fill').forEach((bar) => {
        bar.style.width = `${bar.dataset.level}%`;
      });

      observer.unobserve(entry.target); // animate only once
    });
  }, { threshold: 0.15 }); // 15% of the element must be visible

  document.querySelectorAll('.reveal').forEach((el) => observer.observe(el));
}


/* --------------------------------------------------------------------------
   5. Project filter
   Each button has data-filter, each card has data-category.
   Cards that don't match get .is-hidden (display: none in CSS).
   -------------------------------------------------------------------------- */
function initProjectFilter() {
  const buttons = document.querySelectorAll('.filters__btn');
  const cards = document.querySelectorAll('.card');

  buttons.forEach((button) => {
    button.addEventListener('click', () => {
      buttons.forEach((b) => b.classList.remove('is-active'));
      button.classList.add('is-active');

      const filter = button.dataset.filter;
      cards.forEach((card) => {
        const match = filter === 'all' || card.dataset.category === filter;
        card.classList.toggle('is-hidden', !match);
      });
    });
  });
}


/* --------------------------------------------------------------------------
   6. Contact form
   a) Check the fields in the browser (fast feedback for the visitor).
   b) Send the data to handlers/contact-handler.php with fetch(),
      without reloading the page. (On GitHub Pages: open the email app.)
   c) Show the answer from PHP under the button.
   PHP checks everything again, because browser checks can be bypassed.
   -------------------------------------------------------------------------- */
function initContactForm() {
  const form = document.getElementById('contactForm');
  if (!form) return;

  const status = document.getElementById('formStatus');
  const button = form.querySelector('button[type="submit"]');
  const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/; // text@text.text

  function showStatus(message, ok) {
    status.textContent = message;  // textContent (not innerHTML) = safe from XSS
    status.className = `form__status ${ok ? 'is-ok' : 'is-error'}`;
  }

  // Returns an error message, or '' if everything is fine
  function validate() {
    const { name, email, message } = form.elements;
    [name, email, message].forEach((field) => field.classList.remove('is-invalid'));

    if (name.value.trim() === '') {
      name.classList.add('is-invalid');
      name.focus();
      return 'Please enter your name.';
    }
    if (!emailPattern.test(email.value.trim())) {
      email.classList.add('is-invalid');
      email.focus();
      return 'Please enter a valid email address.';
    }
    if (message.value.trim().length < 10) {
      message.classList.add('is-invalid');
      message.focus();
      return 'Your message should be at least 10 characters.';
    }
    return '';
  }

  form.addEventListener('submit', async (event) => {
    event.preventDefault(); // stop the normal page reload

    const error = validate();
    if (error) {
      showStatus(error, false);
      return;
    }

    // Static copy (GitHub Pages): no PHP, so open the email app instead.
    if (form.dataset.mode === 'static') {
      const { name, email, subject, message } = form.elements;
      const mailSubject = subject.value.trim() || 'New message from portfolio';
      const body = `${message.value.trim()}\n\n${name.value.trim()} (${email.value.trim()})`;
      // encodeURIComponent makes spaces, Arabic letters and symbols safe inside a link
      window.location.href = `mailto:${form.dataset.email}?subject=${encodeURIComponent(mailSubject)}&body=${encodeURIComponent(body)}`;
      showStatus('Your email app is opening with the message ready to send.', true);
      return;
    }

    button.disabled = true;
    button.textContent = 'Sending...';

    try {
      // async/await: wait for the server's answer without freezing the page
      const response = await fetch(form.action, {
        method: 'POST',
        headers: { 'X-Requested-With': 'fetch' }, // tells PHP to answer in JSON
        body: new FormData(form),                 // collects all the fields
      });
      const result = await response.json();

      showStatus(result.message, result.success);
      if (result.success) form.reset();
    } catch (err) {
      showStatus('Could not send the message. Make sure the site runs on a PHP server.', false);
    } finally {
      // finally runs whether it worked or not
      button.disabled = false;
      button.textContent = 'Send message';
    }
  });
}


/* --------------------------------------------------------------------------
   Start everything once the HTML is ready.
   -------------------------------------------------------------------------- */
function init() {
  initMobileMenu();
  initScrollEffects();
  initTypingEffect();
  initReveal();
  initProjectFilter();
  initContactForm();
}

document.addEventListener('DOMContentLoaded', init);
