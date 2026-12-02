const JADE_SEARCH_ENDPOINT = 'https://agenciadeviajesjade.com/search_api.php';

module.exports = async function handler(request, response) {
  if (request.method !== 'GET') {
    response.setHeader('Allow', 'GET');
    return response.status(405).json({ ok: false, error: 'method_not_allowed' });
  }

  const query = String(request.query?.q || '').trim().slice(0, 80);
  if (query.length < 2) {
    return response.status(200).json({ ok: true, query, count: 0, items: [] });
  }

  const upstream = new URL(JADE_SEARCH_ENDPOINT);
  upstream.searchParams.set('q', query);

  try {
    const result = await fetch(upstream, {
      headers: { Accept: 'application/json' },
      signal: AbortSignal.timeout(12000),
    });
    const payload = await result.json();
    if (!result.ok || payload?.ok !== true || !Array.isArray(payload.items)) {
      return response.status(502).json({ ok: false, error: 'search_upstream_unavailable' });
    }

    response.setHeader('Cache-Control', 's-maxage=60, stale-while-revalidate=300');
    return response.status(200).json(payload);
  } catch {
    return response.status(502).json({ ok: false, error: 'search_upstream_unavailable' });
  }
};
