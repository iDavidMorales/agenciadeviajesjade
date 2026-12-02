const fs = require('node:fs');
const http = require('node:http');
const path = require('node:path');

const root = __dirname;
const mime = {
  '.css': 'text/css; charset=utf-8',
  '.html': 'text/html; charset=utf-8',
  '.ico': 'image/x-icon',
  '.jpeg': 'image/jpeg',
  '.jpg': 'image/jpeg',
  '.js': 'text/javascript; charset=utf-8',
  '.json': 'application/json; charset=utf-8',
  '.pdf': 'application/pdf',
  '.png': 'image/png',
  '.svg': 'image/svg+xml',
  '.webp': 'image/webp',
};

const server = http.createServer(async (request, response) => {
  const url = new URL(request.url, 'http://localhost');

  if (url.pathname === '/api/search') {
    if (request.method !== 'GET') {
      response.writeHead(405, { Allow: 'GET', 'Content-Type': 'application/json' });
      return response.end(JSON.stringify({ ok: false, error: 'method_not_allowed' }));
    }

    const query = String(url.searchParams.get('q') || '').trim().slice(0, 80);
    if (query.length < 2) {
      response.writeHead(200, { 'Content-Type': 'application/json; charset=utf-8' });
      return response.end(JSON.stringify({ ok: true, query, count: 0, items: [] }));
    }

    try {
      const upstreamUrl = new URL('https://agenciadeviajesjade.com/search_api.php');
      upstreamUrl.searchParams.set('q', query);
      const upstream = await fetch(upstreamUrl, {
        headers: { Accept: 'application/json' },
        signal: AbortSignal.timeout(12000),
      });
      const payload = await upstream.json();
      if (!upstream.ok || payload?.ok !== true || !Array.isArray(payload.items)) throw new Error('invalid_upstream');
      response.writeHead(200, { 'Content-Type': 'application/json; charset=utf-8', 'Cache-Control': 'no-store' });
      return response.end(JSON.stringify(payload));
    } catch {
      response.writeHead(502, { 'Content-Type': 'application/json; charset=utf-8' });
      return response.end(JSON.stringify({ ok: false, error: 'search_upstream_unavailable' }));
    }
  }

  if (request.method !== 'GET' && request.method !== 'HEAD') {
    response.writeHead(405, { Allow: 'GET, HEAD' });
    return response.end();
  }

  let pathname;
  try {
    pathname = decodeURIComponent(url.pathname);
  } catch {
    response.writeHead(400);
    return response.end('Bad request');
  }
  const file = path.resolve(root, `.${pathname === '/' ? '/index.html' : pathname}`);
  if (file !== root && !file.startsWith(root + path.sep)) {
    response.writeHead(403);
    return response.end('Forbidden');
  }
  fs.stat(file, (error, stat) => {
    if (error || !stat.isFile()) {
      response.writeHead(404);
      return response.end('Not found');
    }
    response.writeHead(200, { 'Content-Type': mime[path.extname(file).toLowerCase()] || 'application/octet-stream' });
    if (request.method === 'HEAD') return response.end();
    fs.createReadStream(file).pipe(response);
  });
});

const port = Number(process.env.PORT || 4173);
server.listen(port, '127.0.0.1', () => console.log(`Jade Vercel preview: http://127.0.0.1:${port}`));
