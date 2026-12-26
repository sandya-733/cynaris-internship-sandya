# Presentation notes (5 minutes)
**0:00 Problem.** College and club events are announced in scattered chats, and organisers can't track who is coming. Gatherly puts events and RSVPs in one place.

**0:45 Demo.** Register, create an event, search, RSVP, edit, log out. Show the mobile view.

**2:30 Architecture.** Browser → REST API (Node) → SQLite. Four tables: users, sessions, events, rsvps. `rsvps` is the many-to-many link.

**3:30 Security and testing.** Passwords are salted and hashed; the server checks ownership; SQL uses parameters; user text is shown with `textContent`. Run `npm test` (5 tests).

**4:30 Learnings and next steps.** Authentication versus authorisation. Next: hosted database, session expiry, email reminders.

## Likely questions
- **Why no framework?** To show how routing, auth and SQL work, with nothing to install.
- **401 vs 403?** 401 means not logged in; 403 means logged in but not allowed.
