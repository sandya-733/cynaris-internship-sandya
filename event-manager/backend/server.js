const path = require('node:path');
const { createApp } = require('./app');
const port = process.env.PORT || 3000;
createApp(path.join(__dirname, 'events.db')).listen(port, () => console.log(`Open http://localhost:${port}`));
