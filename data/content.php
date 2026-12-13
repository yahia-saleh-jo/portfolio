<?php
/**
 * ---------------------------------------------------------------------------
 * data/content.php
 * ---------------------------------------------------------------------------
 * ALL the text of the website lives here.
 * To change what the site says, edit this file only; the HTML in the
 * sections folder reads these variables and prints them.
 *
 * Values marked TODO still need a real value (link, number, photo...).
 */

/* ---------- Personal profile ---------- */
$profile = [
    'name'      => 'Yahia Saleh',
    // Rotating titles in the Home section (typing effect).
    'titles'    => ['Flutter Developer', 'Mobile App Developer', 'Computer Science Graduate'],
    'intro'     => 'I build fast, clean mobile apps with Flutter, from the first screen to the App Store and Google Play.',
    'photo'     => 'assets/images/profile.jpg', // TODO: put your photo here (the site shows your initials until then)
    'cv'        => '',                          // TODO: e.g. 'assets/files/cv.pdf' to show a "Download CV" button
    'location'  => 'Khalda, Amman, Jordan',
    'email'     => OWNER_EMAIL,                 // comes from config/config.php
    'socials'   => [
        'GitHub'   => 'https://github.com/yahia-saleh-jo',
        'LinkedIn' => '#',                      // TODO: your LinkedIn link
        'YouTube'  => '#',                      // TODO: your Kernel Panic channel link
    ],
];

/* ---------- About section ---------- */
$about = [
    // Each item is one paragraph.
    'paragraphs' => [
        "I'm Yahia Saleh, a Flutter developer from Amman, Jordan. I graduated in Computer Science from the German Jordanian University in June 2026.",
        "Since September 2026 I have been working as a Flutter developer at Levant Team, where I build the employee-facing side of a company management app with a Django back end, in a team with code reviews.",
        "I have published apps on the App Store and Google Play. Outside work I run Kernel Panic, a YouTube channel of animated stories about real tech disasters, and I tutor BTEC students in programming.",
    ],
    // Small facts list.
    'facts' => [
        'Name'       => 'Yahia Saleh',
        'Location'   => 'Khalda, Amman, Jordan',
        'Degree'     => 'B.Sc. Computer Science',
        'University' => 'German Jordanian University (2026)',
        'Current'    => 'Flutter Developer at Levant Team',
        'Languages'  => 'Arabic, English',
    ],
];

/* ---------- Skills section ----------
 * Grouped by type. The number is your level from 0 to 100.
 * TODO: the levels are estimates; adjust them to what you feel is right. */
$skills = [
    'Mobile' => [
        'Flutter'                      => 90,
        'Dart'                         => 90,
        'App Store & Google Play publishing' => 80,
    ],
    'Back-end & APIs' => [
        'REST APIs (Django back end)' => 75,
        'PHP'                         => 60,
        'Databases (SQL)'             => 65,
    ],
    'Web' => [
        'HTML5'      => 85,
        'CSS3'       => 80,
        'JavaScript' => 70,
    ],
    'Tools & Teamwork' => [
        'Git & GitHub'   => 80,
        'Code review'    => 75,
        'Teaching (BTEC)'=> 85,
    ],
];

/* ---------- Project categories (used by the filter buttons) ---------- */
$categories = [
    'work'     => 'Work & Training',
    'study'    => 'Study',
    'personal' => 'Personal',
];

/* ---------- Projects section ----------
 * 'category' must be one of the keys above: work, study or personal.
 * 'icon' is an emoji shown on the card.
 * 'link'  '' = no "View project" button.
 * 'demo'  optional: a page inside this site that runs the project live. */
$projects = [
    [
        'title'    => 'Company Management App (Employee side)',
        'category' => 'work',
        'icon'     => '🏢',
        'desc'     => 'The employee-facing interface of an internal company app at Levant Team, built in Flutter and connected to a Django back end, developed with code reviews.',
        'tech'     => ['Flutter', 'Dart', 'Django API', 'Git'],
        'link'     => '',  // private company project
    ],
    [
        'title'    => 'Al-Manaseer Group Project',
        'category' => 'work',
        'icon'     => '📱',
        // TODO: describe what the app does in one sentence
        'desc'     => 'A Flutter app built for Al-Manaseer Group.',
        'tech'     => ['Flutter', 'Dart'],
        'link'     => '',
    ],
    [
        // TODO: put the real app name and store link
        'title'    => 'Published Mobile Apps',
        'category' => 'personal',
        'icon'     => '🚀',
        'desc'     => 'Apps I built and published on the App Store and Google Play.',
        'tech'     => ['Flutter', 'iOS', 'Android'],
        'link'     => '',
    ],
    [
        'title'    => 'Masroofi: Expense Tracker',
        'category' => 'personal',
        'icon'     => '💰',
        'desc'     => 'A budget and expense tracker web app: monthly budget with alerts, spending chart, search and CSV export. Data is saved in the browser.',
        'tech'     => ['JavaScript', 'Canvas', 'LocalStorage', 'CSS Grid'],
        'link'     => '',
        'demo'     => 'projects/masroofi/',   // opens the live app
    ],
    [
        'title'    => 'Kernel Panic (YouTube)',
        'category' => 'personal',
        'icon'     => '🎬',
        'desc'     => 'An English YouTube channel of animated stories about real tech disasters and what we can learn from them.',
        'tech'     => ['Writing', 'Animation', 'Video editing'],
        'link'     => '',  // TODO: channel link
    ],
    [
        'title'    => 'Personal Portfolio',
        'category' => 'personal',
        'icon'     => '🌐',
        'desc'     => 'This website: a responsive portfolio with a working PHP contact form.',
        'tech'     => ['HTML', 'CSS', 'JavaScript', 'PHP'],
        'link'     => 'https://github.com/yahia-saleh-jo/portfolio',
    ],
];
