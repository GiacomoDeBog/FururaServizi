import http from 'http';
import fs from 'fs';
import path from 'path';
import { networkInterfaces } from 'os';
import { spawn } from 'child_process';

const PORT = 3000;
const ROOT = path.dirname(new URL(import.meta.url).pathname);

const MIME = {
  '.html': 'text/html; charset=utf-8',
  '.css':  'text/css',
  '.js':   'application/javascript',
  '.mjs':  'application/javascript',
  '.json': 'application/json',
  '.png':  'image/png',
  '.jpg':  'image/jpeg',
  '.jpeg': 'image/jpeg',
  '.webp': 'image/webp',
  '.svg':  'image/svg+xml',
  '.ico':  'image/x-icon',
  '.woff': 'font/woff',
  '.woff2':'font/woff2',
  '.ttf':  'font/ttf',
  '.otf':  'font/otf',
  '.pdf':  'application/pdf',
};

function getLocalIP() {
  const nets = networkInterfaces();
  for (const name of Object.keys(nets)) {
    for (const net of nets[name]) {
      if (net.family === 'IPv4' && !net.internal) {
        return net.address;
      }
    }
  }
  return null;
}

// --- HTTP Server ---
const server = http.createServer((req, res) => {
  let urlPath = req.url.split('?')[0];
  if (urlPath === '/') urlPath = '/index.html';

  const filePath = path.join(ROOT, urlPath);
  const ext = path.extname(filePath).toLowerCase();
  const contentType = MIME[ext] || 'application/octet-stream';

  fs.readFile(filePath, (err, data) => {
    if (err) {
      if (err.code === 'ENOENT') {
        res.writeHead(404, { 'Content-Type': 'text/plain' });
        res.end('404 — File non trovato: ' + urlPath);
      } else {
        res.writeHead(500, { 'Content-Type': 'text/plain' });
        res.end('500 — Errore interno del server');
      }
      return;
    }
    res.writeHead(200, { 'Content-Type': contentType });
    res.end(data);
  });
});

server.listen(PORT, '0.0.0.0', () => {
  const localIP = getLocalIP();

  console.log('\n🚀  Server avviato\n');
  console.log(`   Locale    →  http://localhost:${PORT}`);
  if (localIP) {
    console.log(`   WiFi      →  http://${localIP}:${PORT}`);
  }
  console.log('\n   Avvio tunnel Cloudflare...\n');

  // --- Cloudflare Tunnel ---
  const cf = spawn('cloudflared', ['tunnel', '--url', `http://localhost:${PORT}`], {
    stdio: ['ignore', 'pipe', 'pipe'],
  });

  let tunnelFound = false;

  function parseTunnelURL(data) {
    if (tunnelFound) return;
    const match = data.toString().match(/https:\/\/[a-z0-9\-]+\.trycloudflare\.com/);
    if (match) {
      tunnelFound = true;
      console.log(`   🌍 Ovunque →  ${match[0]}\n`);
      console.log('   Copia questo link e aprilo da qualsiasi dispositivo.\n');
      console.log('   Ctrl+C per fermare tutto.\n');
    }
  }

  cf.stdout.on('data', parseTunnelURL);
  cf.stderr.on('data', parseTunnelURL);

  cf.on('error', () => {
    console.log('   ⚠️  cloudflared non trovato. Installa con: brew install cloudflared\n');
  });

  // Chiudi il tunnel quando si ferma il server
  process.on('SIGINT', () => {
    cf.kill();
    process.exit();
  });
});
