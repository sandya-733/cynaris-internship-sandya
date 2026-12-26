const $ = (s) => document.querySelector(s);
let user = JSON.parse(localStorage.getItem('user') || 'null'), token = localStorage.getItem('token'), events = [], editing = null;

async function api(path, method = 'GET', body) {
  const res = await fetch(window.API_URL + '/api' + path, { method, body: body && JSON.stringify(body),
    headers: { 'Content-Type': 'application/json', ...(token && { Authorization: 'Bearer ' + token }) } });
  const data = await res.json();
  if (!res.ok) throw new Error(data.error);
  return data;
}
const attempt = async (fn) => { $('#msg').textContent = ''; try { await fn(); } catch (e) { $('#msg').textContent = e.message; } };
const el = (tag, text, cls) => Object.assign(document.createElement(tag), { textContent: text, className: cls || '' });
const button = (text, fn, cls) => Object.assign(el('button', text, cls), { onclick: () => attempt(fn) });

function session(data) {
  user = data?.user || null; token = data?.token || null;
  if (data) { localStorage.setItem('user', JSON.stringify(user)); localStorage.setItem('token', token); } else localStorage.clear();
  $('#auth').hidden = !!user; $('#event').hidden = !user;
  $('#who').replaceChildren(...(user ? [el('span', user.name + ' '), button('Log out', async () => { await api('/logout', 'POST'); session(); await load(); }, 'quiet')] : []));
}
function render() {
  const term = $('#search').value.toLowerCase();
  const shown = events.filter((e) => (e.title + ' ' + e.venue).toLowerCase().includes(term));
  $('#list').replaceChildren(...shown.map((e) => {
    const card = el('article', '', 'ticket'), d = new Date(e.date + 'T00:00'), stub = el('div', '', 'stub'), info = el('div', '', 'info');
    stub.append(el('strong', d.getDate()), el('span', d.toLocaleString('en', { month: 'short', year: 'numeric' })));
    info.append(el('h3', e.title), el('p', `${e.venue}, organised by ${e.organiser}`), el('p', e.description), el('p', `${e.going} of ${e.capacity} going`));
    if (user) {
      info.append(button(e.joined ? 'Cancel RSVP' : 'RSVP', async () => { await api(`/events/${e.id}/rsvp`, e.joined ? 'DELETE' : 'POST'); await load(); }));
      if (user.id === e.owner_id) info.append(
        button('Edit', async () => { editing = e.id; for (const k of ['title', 'date', 'venue', 'capacity', 'description']) $('#event').elements[k].value = e[k]; $('#formTitle').textContent = 'Edit event'; $('#event').scrollIntoView(); }, 'quiet'),
        button('Delete', async () => { if (confirm('Delete this event?')) { await api('/events/' + e.id, 'DELETE'); await load(); } }, 'quiet'));
    }
    card.append(stub, info);
    return card;
  }));
  if (!shown.length) $('#list').append(el('p', events.length ? 'No events match your search.' : 'No events yet. Log in and create the first one.'));
}
async function load() { events = await api('/events'); render(); }

$('#auth').onsubmit = (ev) => { ev.preventDefault(); attempt(async () => {
  session(await api('/' + ev.submitter.value, 'POST', Object.fromEntries(new FormData(ev.target)))); ev.target.reset(); await load(); }); };
$('#event').onsubmit = (ev) => { ev.preventDefault(); attempt(async () => {
  await api(editing ? '/events/' + editing : '/events', editing ? 'PUT' : 'POST', Object.fromEntries(new FormData(ev.target))); ev.target.reset(); await load(); }); };
$('#event').onreset = () => { editing = null; $('#formTitle').textContent = 'New event'; };
$('#search').oninput = render;
session(user && { user, token });
attempt(load);
