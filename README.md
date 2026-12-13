# Yahia Saleh — Personal Portfolio

A responsive personal portfolio website for **Yahia Saleh**, Flutter developer and Computer Science graduate (German Jordanian University, 2026).

**Sections:** Home · About · Skills · Projects · Contact
**Built with:** HTML5 · CSS3 · JavaScript (ES6) · PHP 8

## Features
- Fully responsive (desktop, tablet, phone) with a hamburger menu on small screens
- All content kept in one PHP data file, so the HTML never needs editing
- Animated typing titles, scroll-reveal effects and animated skill bars
- Project filter (Work & Training / Study / Personal)
- Working contact form: checked in the browser (JavaScript) and on the server (PHP), saved to a CSV file and emailed
- Basic security: output escaping (XSS), email header-injection protection, honeypot spam trap, protected storage folder
- Accessible: keyboard focus styles, ARIA labels, respects "reduce motion"

## Project structure
```
portfolio/
├── index.php                  # Entry point: assembles header + 5 sections + footer
├── config/
│   └── config.php             # Site settings (name, owner email, debug mode)
├── data/
│   └── content.php            # ALL site text: profile, about, skills, projects
├── includes/
│   ├── bootstrap.php          # Loads config, functions and content in order
│   ├── functions.php          # Helpers: e() escaping, section(), input()
│   ├── header.php             # <head>, CSS link, navbar
│   └── footer.php             # Footer, back-to-top button, JS link
├── sections/                  # One file per page section
│   ├── home.php
│   ├── about.php
│   ├── skills.php
│   ├── projects.php
│   └── contact.php
├── handlers/
│   └── contact-handler.php    # Receives and processes the contact form
├── assets/
│   ├── css/style.css          # All styles (variables, layout, responsive)
│   ├── js/main.js             # All interactions
│   └── images/                # profile.jpg goes here
├── projects/
│   └── ...                    # Optional live demos (ParkSmart now has its own repo)
├── storage/messages/          # Saved contact messages (ignored by Git)
├── .github/workflows/
│   └── deploy.yml             # Publishes the site to GitHub Pages
└── docs/
    └── شرح-المشروع.md          # Full explanation of the code (Arabic)
```

## Live version (GitHub Pages)
GitHub Pages can't run PHP, so `.github/workflows/deploy.yml` runs PHP once on GitHub to turn `index.php` into `index.html` and publishes it. On that copy the contact form opens the visitor's email app. The full PHP form works when the site runs on a PHP server (XAMPP, hosting).

## Run locally
Requires PHP 8+.

```bash
cd portfolio
php -S localhost:8000
```
Open http://localhost:8000

**With XAMPP:** copy the `portfolio` folder into `C:\xampp\htdocs\`, start Apache, open http://localhost/portfolio

## Customize
- Text and projects: `data/content.php`
- Your email: `config/config.php`
- Colors: the variables at the top of `assets/css/style.css`
- Photo: save it as `assets/images/profile.jpg`

Search the project for `TODO` to find what still needs a real value.
