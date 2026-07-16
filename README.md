# Placement Tracker

Students apply to many companies during placement season, each with different tests, interviews, and deadlines. Tracking these manually leads to confusion and missed opportunities. Generic tools like calendars aren't built for placement needs, creating a demand for a system that organizes applications and sends timely reminders.

---

## Features

- User registration & login (session-based)
- Add, edit, delete, and view job/internship applications
- Track status per application: Applied, Shortlisted, Interview Completed, Offer Received, Rejected
- Dashboard with application status summary and upcoming events
- Reminders for interviews/events happening today and tomorrow
- Calendar view of events, filterable by month and year
- Search applications by company name

---

## Tech Stack

- PHP (mysqli)
- MySQL / MariaDB
- HTML/CSS (custom stylesheet, no framework)

---

## Project Structure

```
PLACEMENTTRACKER/
├── loginpage.php          # Login
├── registration.php       # New user signup
├── dashboard.php          # Status summary, upcoming events, reminders, search
├── add_app.php            # Add a new application
├── edit_app.php           # Edit an existing application
├── delete_app.php         # Delete an application
├── view_app.php           # View a single application
├── view_applications.php  # List all applications
├── calendar_view.php      # Month/year calendar of events
├── logout.php
├── style.css
└── placementtracker.sql   # Database schema + demo seed data
```

---

## Database Schema

- **users** — `id, name, email, password, created_at`
- **applications** — `id, user_id, company, role, apply_date, event_date, event_time, medium, location, status, notes, attachment, created_at`
- **reminders** — `id, application_id, remind_on, remind_time, method`

`applications.user_id` and `reminders.application_id` are foreign keys with `ON DELETE CASCADE`.

---

## Getting Started

1. Set up a local PHP + MySQL stack (XAMPP, MAMP, or WAMP).
2. Create a database named `placementtracker` and import `PLACEMENTTRACKER/placementtracker.sql`.
3. Update the DB credentials (`$host` / `$dbuser` / `$dbpass`) at the top of each PHP file if they differ from the defaults (`root`, no password).
4. Place the `PLACEMENTTRACKER/` folder in your server's document root (e.g. `htdocs/`).
5. Open `loginpage.php` in your browser, register an account, and start tracking applications. Alternatively, log in with one of the demo accounts seeded by the SQL dump: `demo_user1` / `demo_password_1` (through `demo_user4` / `demo_password_4`).

---

## Security

- Passwords are hashed with `password_hash()` / verified with `password_verify()` (bcrypt) — never stored or compared in plaintext.
- All database queries use `mysqli` prepared statements with bound parameters, so user input is never concatenated directly into SQL.

---

## Note

Built as a student project to solve a real placement-season pain point: application tracking and reminders in one place, instead of scattered spreadsheets and calendar entries.
