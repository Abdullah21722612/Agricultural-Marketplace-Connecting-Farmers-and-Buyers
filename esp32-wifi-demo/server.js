const http = require('http');
const fs = require('fs');
const path = require('path');

const PORT = 3000;
const MAX_HISTORY = 30;

let latestData = null;
const history = [];

const server = http.createServer((req, res) => {
  // CORS headers so any local client can access
  res.setHeader('Access-Control-Allow-Origin', '*');
  res.setHeader('Access-Control-Allow-Methods', 'GET, POST, OPTIONS');
  res.setHeader('Access-Control-Allow-Headers', 'Content-Type');

  if (req.method === 'OPTIONS') {
    res.writeHead(204);
    res.end();
    return;
  }

  // Serve the dashboard
  if (req.method === 'GET' && req.url === '/') {
    const htmlPath = path.join(__dirname, 'index.html');
    fs.readFile(htmlPath, 'utf8', (err, content) => {
      if (err) {
        res.writeHead(500, { 'Content-Type': 'text/plain' });
        res.end('Error loading index.html');
        return;
      }
      res.writeHead(200, { 'Content-Type': 'text/html; charset=utf-8' });
      res.end(content);
    });
    return;
  }

  // Receive data from ESP32
  if (req.method === 'POST' && req.url === '/api/data') {
    let body = '';
    req.on('data', chunk => {
      body += chunk.toString();
    });
    req.on('end', () => {
      try {
        const parsed = JSON.parse(body);
        const entry = {
          device: parsed.device || 'ESP32',
          temperature: parsed.temperature ?? null,
          humidity: parsed.humidity ?? null,
          rssi: parsed.rssi ?? null,
          uptime: parsed.uptime ?? null,
          receivedAt: new Date().toISOString()
        };
        latestData = entry;
        history.unshift(entry);
        if (history.length > MAX_HISTORY) {
          history.pop();
        }
        console.log(`[${new Date().toLocaleTimeString()}] Data received:`, entry);
        res.writeHead(200, { 'Content-Type': 'application/json' });
        res.end(JSON.stringify({ status: 'ok', received: entry }));
      } catch (e) {
        res.writeHead(400, { 'Content-Type': 'application/json' });
        res.end(JSON.stringify({ status: 'error', message: 'Invalid JSON' }));
      }
    });
    return;
  }

  // Provide data to the website
  if (req.method === 'GET' && req.url === '/api/data') {
    res.writeHead(200, { 'Content-Type': 'application/json' });
    res.end(JSON.stringify({ latest: latestData, history }));
    return;
  }

  res.writeHead(404, { 'Content-Type': 'text/plain' });
  res.end('Not Found');
});

server.listen(PORT, '0.0.0.0', () => {
  console.log(`ESP32 Demo Server running at http://0.0.0.0:${PORT}`);
  console.log(`Open http://localhost:${PORT} in your browser.`);
});
