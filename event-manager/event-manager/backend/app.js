const http = require('node:http'), fs = require('node:fs'), path = require('node:path'), crypto = require('node:crypto');
const { DatabaseSync } = require('node:sqlite');

function createApp(dbFile = ':memory:') {
  const db = new DatabaseSync(dbFile);
  db.exec(`PRAGMA foreign_keys=ON;
  CREATE TABLE IF NOT EXISTS users(id INTEGER PRIMARY KEY, name TEXT, email TEXT UNIQUE, hash TEXT, salt TEXT);
  CREATE TABLE IF NOT EXISTS sessions(token TEXT PRIMARY KEY, user_id INTEGER REFERENCES users(id) ON DELETE CASCADE);
  CREATE TABLE IF NOT EXISTS events(id INTEGER PRIMARY KEY, owner_id INTEGER REFERENCES users(id) ON DELETE CASCADE,
    title TEXT, date TEXT, venue TEXT, description TEXT, capacity INTEGER);
  CREATE TABLE IF NOT EXISTS rsvps(user_id INTEGER REFERENCES users(id) ON DELETE CASCADE,
    event_id INTEGER REFERENCES events(id) ON DELETE CASCADE, PRIMARY KEY(user_id,event_id));`);
  const one = (sql, ...p) => db.prepare(sql).get(...p);
  const run = (sql, ...p) => db.prepare(sql).run(...p);
  const fail = (status, message) => { throw Object.assign(new Error(message), { status }); };
  const hashOf = (pw, salt) => crypto.scryptSync(pw, salt, 32).toString('hex');
  const login = (u) => {
    const token = crypto.randomBytes(24).toString('hex');
    run('INSERT INTO sessions VALUES(?,?)', token, u.id);
    return { token, user: { id: u.id, name: u.name } };
  };
  const clean = (b) => {
    const e = ['title', 'date', 'venue', 'description'].map((k) => String(b[k] ?? '').trim());
    const cap = Number(b.capacity);
    if (!e[0] || !/^\d{4}-\d\d-\d\d$/.test(e[1]) || !e[2] || !Number.isInteger(cap) || cap < 1)
      fail(400, 'Enter a title, date, venue and a capacity of at least 1.');
    return [...e, cap];
  };

  async function api(req, url) {
    let raw = '';
    for await (const c of req) { raw += c; if (raw.length > 1e5) fail(413, 'Request too large.'); }
    let body = {};
    try { if (raw) body = JSON.parse(raw) || {}; } catch { fail(400, 'Invalid JSON.'); }
    const token = (req.headers.authorization || '').replace('Bearer ', '');
    const user = one('SELECT u.id,u.name FROM sessions s JOIN users u ON u.id=s.user_id WHERE token=?', token);
    const need = () => user || fail(401, 'Please log in first.');
    const route = `${req.method} ${url.pathname.replace(/\/\d+/, '/:id')}`;
    const id = Number(url.pathname.split('/')[3]);
    const find = () => one('SELECT * FROM events WHERE id=?', id) || fail(404, 'Event not found.');
    const own = () => { need(); if (find().owner_id !== user.id) fail(403, 'Only the organiser can do this.'); };

    if (route === 'POST /api/register') {
      const name = String(body.name ?? '').trim(), email = String(body.email ?? '').trim().toLowerCase(), pw = String(body.password ?? '');
      if (!name || !email.includes('@') || pw.length < 6) fail(400, 'Enter a name, a valid email and a password of 6+ characters.');
      if (one('SELECT 1 FROM users WHERE email=?', email)) fail(409, 'That email is already registered.');
      const salt = crypto.randomBytes(16).toString('hex');
      const r = run('INSERT INTO users(name,email,hash,salt) VALUES(?,?,?,?)', name, email, hashOf(pw, salt), salt);
      return [201, login({ id: Number(r.lastInsertRowid), name })];
    }
    if (route === 'POST /api/login') {
      const u = one('SELECT * FROM users WHERE email=?', String(body.email ?? '').trim().toLowerCase());
      if (!u || hashOf(String(body.password ?? ''), u.salt) !== u.hash) fail(401, 'Wrong email or password.');
      return [200, login(u)];
    }
    if (route === 'POST /api/logout') { run('DELETE FROM sessions WHERE token=?', token); return [200, {}]; }
    if (route === 'GET /api/events') return [200, db.prepare(`SELECT e.*, u.name organiser,
      (SELECT COUNT(*) FROM rsvps WHERE event_id=e.id) going,
      EXISTS(SELECT 1 FROM rsvps WHERE event_id=e.id AND user_id=?) joined
      FROM events e JOIN users u ON u.id=e.owner_id ORDER BY date`).all(user?.id ?? 0)];
    if (route === 'POST /api/events') {
      need();
      const r = run('INSERT INTO events(owner_id,title,date,venue,description,capacity) VALUES(?,?,?,?,?,?)', user.id, ...clean(body));
      return [201, { id: Number(r.lastInsertRowid) }];
    }
    if (route === 'PUT /api/events/:id') {
      own(); run('UPDATE events SET title=?,date=?,venue=?,description=?,capacity=? WHERE id=?', ...clean(body), id); return [200, { id }];
    }
    if (route === 'DELETE /api/events/:id') { own(); run('DELETE FROM events WHERE id=?', id); return [200, {}]; }
    if (route === 'POST /api/events/:id/rsvp') {
      need(); const e = find();
      if (one('SELECT 1 FROM rsvps WHERE user_id=? AND event_id=?', user.id, id)) fail(409, 'You already joined.');
      if (one('SELECT COUNT(*) n FROM rsvps WHERE event_id=?', id).n >= e.capacity) fail(409, 'This event is full.');
      run('INSERT INTO rsvps VALUES(?,?)', user.id, id); return [201, {}];
    }
    if (route === 'DELETE /api/events/:id/rsvp') { need(); run('DELETE FROM rsvps WHERE user_id=? AND event_id=?', user.id, id); return [200, {}]; }
    fail(404, 'Not found.');
  }

  const root = path.join(__dirname, '..', 'frontend');
  const files = { '/': ['index.html', 'text/html'], '/index.html': ['index.html', 'text/html'], '/style.css': ['style.css', 'text/css'],
    '/app.js': ['app.js', 'text/javascript'], '/config.js': ['config.js', 'text/javascript'] };

  return http.createServer(async (req, res) => {
    const url = new URL(req.url, 'http://x');
    res.setHeader('Access-Control-Allow-Origin', '*');
    res.setHeader('Access-Control-Allow-Headers', 'Content-Type, Authorization');
    res.setHeader('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE');
    if (req.method === 'OPTIONS') return res.writeHead(204).end();
    if (!url.pathname.startsWith('/api/')) {
      const f = files[url.pathname];
      if (!f) return res.writeHead(404).end('Not found');
      return res.writeHead(200, { 'Content-Type': f[1] + '; charset=utf-8' }).end(fs.readFileSync(path.join(root, f[0])));
    }
    let status, data;
    try { [status, data] = await api(req, url); }
    catch (e) { status = e.status || 500; data = { error: e.status ? e.message : 'Server error.' }; }
    res.writeHead(status, { 'Content-Type': 'application/json' }).end(JSON.stringify(data));
  });
}
module.exports = { createApp };
