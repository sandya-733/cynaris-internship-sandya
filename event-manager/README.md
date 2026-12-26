# Gatherly: Event Manager
Full-stack capstone project for creating events and collecting RSVPs.

**Live demo:** _add your URL after deploying_

## Features
- Register, log in, log out (salted scrypt password hashes, token sessions)
- Create, read, update and delete events (organiser only for changes)
- RSVP and cancel, with capacity limits
- Search, responsive layout

## Tech stack
HTML, CSS, JavaScript · Node.js `http` REST API · SQLite (`node:sqlite`) · `node:test`. No external packages.

## Setup
Needs Node.js 22.13 or newer (24 recommended). No `npm install` needed.

    npm start      # http://localhost:3000
    npm test       # 5 feature tests

## Database
`users` 1—many `events`; `users` many—many `events` through `rsvps`; `users` 1—many `sessions`.

## REST API
| Method | Path | Login |
|---|---|---|
| POST | /api/register, /api/login, /api/logout | no |
| GET | /api/events | no |
| POST | /api/events | yes |
| PUT, DELETE | /api/events/:id | organiser |
| POST, DELETE | /api/events/:id/rsvp | yes |

## Screenshots
![Desktop](screenshots/desktop.png)
![Mobile](screenshots/mobile.png)

## Deployment
1. **Backend:** on render.com choose New > Blueprint and select this repo (uses `render.yaml`). That URL also serves the whole app.
2. **Frontend on GitHub Pages:** put the Render URL in `frontend/config.js`, set Settings > Pages > Source to "GitHub Actions", then merge to `main`.

Note: on Render's free plan the SQLite file is erased on restarts and redeploys.
