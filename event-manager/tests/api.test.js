const { test, before, after } = require('node:test');
const assert = require('node:assert');
const { createApp } = require('../backend/app');
let server, base, alice, bob, id;
const event = { title: 'Tech Talk', date: '2027-01-15', venue: 'Seminar Hall', description: 'Intro', capacity: 1 };
const call = async (path, method = 'GET', body, token) => {
  const r = await fetch(base + path, { method, body: body && JSON.stringify(body), headers: token ? { Authorization: 'Bearer ' + token } : {} });
  return { status: r.status, data: await r.json() };
};
before(async () => { server = createApp(); await new Promise((r) => server.listen(0, r)); base = `http://localhost:${server.address().port}/api`; });
after(() => server.close());

test('users can register and log in', async () => {
  const creds = { name: 'Alice', email: 'a@x.com', password: 'secret1' };
  assert.equal((await call('/register', 'POST', creds)).status, 201);
  alice = (await call('/login', 'POST', creds)).data.token;
  bob = (await call('/register', 'POST', { ...creds, name: 'Bob', email: 'b@x.com' })).data.token;
  assert.ok(alice && bob);
});
test('guests cannot create events', async () => {
  assert.equal((await call('/events', 'POST', event)).status, 401);
});
test('a user can create and read an event', async () => {
  id = (await call('/events', 'POST', event, alice)).data.id;
  assert.equal((await call('/events')).data[0].title, 'Tech Talk');
});
test('RSVPs respect capacity', async () => {
  assert.equal((await call(`/events/${id}/rsvp`, 'POST', null, alice)).status, 201);
  assert.equal((await call(`/events/${id}/rsvp`, 'POST', null, bob)).status, 409);
});
test('only the organiser can update and delete', async () => {
  assert.equal((await call(`/events/${id}`, 'DELETE', null, bob)).status, 403);
  assert.equal((await call(`/events/${id}`, 'PUT', { ...event, title: 'New' }, alice)).status, 200);
  assert.equal((await call(`/events/${id}`, 'DELETE', null, alice)).status, 200);
  assert.equal((await call('/events')).data.length, 0);
});
