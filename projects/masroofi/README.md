# Masroofi (مصروفي): Expense Tracker

A budget and expense tracker that runs fully in the browser.

## Features
- Add income and expenses with category, note and date
- Monthly summary: income, expenses, balance
- Monthly budget with a progress bar that turns yellow at 75% and red when over
- Donut chart of spending by category (drawn with the HTML Canvas API, no libraries)
- Search, month navigation, delete
- Export the month to CSV (opens in Excel, Arabic supported)
- Data saved in LocalStorage, so it stays after closing the browser
- Responsive on phone and desktop

## How the code is organized (`app.js`)
`STATE -> STORAGE -> RENDER -> EVENTS`: every user action changes the state, saves it, then redraws the screen from the state. It's the same idea as `setState()` in Flutter.

Built with HTML, CSS and vanilla JavaScript.
