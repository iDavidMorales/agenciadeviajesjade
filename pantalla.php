<?php
declare(strict_types=1);

header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

const JADE_API_URL = 'https://www.megatravel.com.mx/api/travels?Dest=ofertas';
const JADE_STORE = 'Agencia Jade';
const JADE_CACHE_FILE = '/tmp/jade-screen.json';
const JADE_CACHE_TTL = 300;

function e(string $value): string { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }

function jade_fetch(): array {
    if (is_file(JADE_CACHE_FILE) && (time() - (int)filemtime(JADE_CACHE_FILE)) < JADE_CACHE_TTL) {
        $cached = json_decode((string)@file_get_contents(JADE_CACHE_FILE), true);
        if (is_array($cached)) return $cached;
    }
    $ctx = stream_context_create([
        'http' => ['method' => 'GET', 'timeout' => 10, 'ignore_errors' => true, 'header' => "User-Agent: Routicket-JadeScreen/1.0\r\nAccept: application/json\r\n"],
        'ssl' => ['verify_peer' => true, 'verify_peer_name' => true],
    ]);
    $body = @file_get_contents(JADE_API_URL, false, $ctx);
    $json = is_string($body) ? json_decode($body, true) : null;
    $data = is_array($json) ? $json : [];
    @file_put_contents(JADE_CACHE_FILE, json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
    return $data;
}

function jade_clean(string $text, int $limit = 0): string {
    $t = html_entity_decode(strip_tags(str_replace(['<br>', '<br/>', '<br />'], ' ', $text)), ENT_QUOTES, 'UTF-8');
    $t = preg_replace('/\s+/', ' ', trim((string)$t)) ?? '';
    if ($limit > 0) {
        if (function_exists('mb_strlen') && mb_strlen($t, 'UTF-8') > $limit) return mb_substr($t, 0, $limit - 1, 'UTF-8') . '…';
        if (strlen($t) > $limit) return substr($t, 0, $limit - 1) . '…';
    }
    return $t;
}

$raw = jade_fetch();
$list = (array)($raw['travels'] ?? $raw['data'] ?? (is_array($raw) ? $raw : []));
$tours = [];
$catSeen = [];
foreach ($list as $item) {
    if (!is_array($item)) continue;
    $name = trim((string)($item['name'] ?? ''));
    if ($name === '') continue;
    $img = trim((string)($item['img'] ?? $item['imgcdn'] ?? ''));
    $days = (int)($item['days'] ?? 0);
    $dest = (array)($item['cities'] ?? []);
    $destStr = $days > 0 ? $days . ' días' : 'Paquete';
    if ($dest) $destStr .= ' · ' . implode(', ', array_slice($dest, 0, 4));
    $cat = in_array((string)($item['type'] ?? ''), ['internacional','internacionales'], true) ? 'Internacional' : 'Viaje';
    $tours[] = [
        'name' => jade_clean($name, 60),
        'price' => (float)($item['price_from'] ?? $item['precio'] ?? 0),
        'image' => $img !== '' ? $img : 'https://i.imgur.com/kFvTS6h.jpeg',
        'desc' => jade_clean($destStr, 120),
        'meta' => $days > 0 ? $days . ' días' : 'Internacional',
        'cat' => $cat,
    ];
}
if (!$tours) {
    $tours = [[
        'name' => 'Agencia Jade',
        'price' => 0,
        'image' => 'https://i.imgur.com/kFvTS6h.jpeg',
        'desc' => 'Viajes internacionales y experiencias únicas.',
        'meta' => 'Cotiza tu viaje',
        'cat' => 'Bienvenida',
    ]];
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="refresh" content="900">
  <title><?= e(JADE_STORE) ?> | Pantalla</title>
  <style>
    :root{--bg:#050505;--card:#161616;--text:#fff;--muted:#d7d7d7;--line:#303030;--accent:#FFCA28;--secondary:#00C2CB}
    *{box-sizing:border-box}
    html,body{margin:0;padding:0;width:100%;height:100%;background:var(--bg);color:var(--text);font-family:Arial,sans-serif;overflow:hidden}
    body{cursor:none;background:#050505}
    body:hover{cursor:default}
    .layout{height:100vh;position:relative;padding-bottom:58px}
    header{height:90px;display:flex;justify-content:space-between;align-items:center;padding:0 26px;background:#000;border-bottom:5px solid var(--accent);box-shadow:0 10px 26px rgba(0,0,0,.8);position:relative;z-index:20}
    .brand{display:flex;align-items:center;gap:18px;min-width:0}
    .logo{height:62px;width:62px;object-fit:cover;border-radius:50%;border:3px solid var(--accent);background:#0b0b0b;display:grid;place-items:center;font-weight:950;color:var(--accent)}
    .shop-name{margin:0;font-size:1.8rem;text-transform:uppercase;letter-spacing:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
    .shop-desc{font-size:.88rem;color:var(--muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:56vw;text-transform:uppercase;font-weight:700}
    .header-tools{display:flex;align-items:center;gap:12px}
    .pill{height:44px;padding:0 16px;border-radius:999px;background:var(--accent);color:#000;font-size:.92rem;font-weight:900;display:flex;align-items:center;text-transform:uppercase}
    .clock{font-size:1.8rem;color:#fff;line-height:1;white-space:nowrap;font-weight:900}
    .main{height:calc(100vh - 148px);display:grid;grid-template-columns:32% 68%;min-height:0;position:relative;z-index:1}
    .hero{padding:16px 14px 14px 18px;border-right:1px solid rgba(255,255,255,.14);display:flex;flex-direction:column;gap:12px;min-height:0}
    .hero-stage{position:relative;flex:1;min-height:0;border-radius:22px;overflow:hidden;background:#0d0d0d;border:2px solid var(--accent);box-shadow:0 16px 36px rgba(0,0,0,.42)}
    .hero-media{position:absolute;inset:0;background:#fff;display:grid;place-items:center}
    .hero-media img{width:100%;height:100%;object-fit:cover;display:block}
    .hero-overlay{position:absolute;left:0;right:0;bottom:0;padding:24px 26px 28px;background:linear-gradient(180deg,rgba(0,0,0,.02),rgba(0,0,0,.76) 38%,rgba(0,0,0,.96))}
    .hero-spotlight{position:absolute;top:18px;left:18px;z-index:2;display:inline-flex;align-items:center;gap:8px;background:var(--accent);color:#000;padding:10px 14px;border-radius:999px;font-size:.9rem;font-weight:900;text-transform:uppercase}
    .hero-cat{display:inline-block;background:var(--secondary);color:#000;padding:7px 12px;border-radius:999px;font-size:.82rem;font-weight:900;text-transform:uppercase}
    .hero-name{margin:10px 0 6px;font-size:2rem;line-height:1.02;text-transform:uppercase}
    .hero-desc{font-size:.98rem;color:#eee;line-height:1.38;max-width:95%;max-height:4.2em;overflow:hidden;font-weight:700}
    .hero-price{margin:0 0 12px;font-size:3.4rem;font-weight:900;color:var(--secondary);line-height:.9}
    .hero-price:before{content:'$';font-size:1.8rem;color:var(--secondary);margin-right:5px}
    .hero-dots{display:flex;gap:8px}
    .hero-dot{width:12px;height:12px;border-radius:999px;background:rgba(255,255,255,.25);border:1px solid rgba(255,255,255,.4)}
    .hero-dot.active{background:var(--accent);border-color:var(--accent)}
    .menu-pane{padding:20px 24px 0;display:flex;flex-direction:column;min-height:0}
    .menu-head{display:flex;justify-content:space-between;align-items:flex-end;gap:16px;padding-bottom:14px}
    .menu-title{font-size:1.75rem;text-transform:uppercase;margin:0}
    .menu-subtitle{font-size:.9rem;color:var(--muted);font-weight:700;text-transform:uppercase}
    .grid-wrap{flex:1;overflow:hidden;position:relative}
    .scroll-track{will-change:transform;transform:translate3d(0,0,0)}
    .grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;padding-bottom:14px}
    .card{display:flex;background:var(--card);border-radius:16px;height:150px;border:1px solid #262626;transition:transform .45s ease, box-shadow .45s ease, border-color .45s ease;overflow:hidden;box-shadow:0 10px 24px rgba(0,0,0,.25)}
    .card.highlight{border-color:var(--accent);box-shadow:0 0 30px rgba(0,194,203,.3);transform:scale(1.03);background:#1f1f1f}
    .img-box{flex:0 0 150px;background:#fff}
    .img-box img{width:100%;height:100%;object-fit:cover;display:block}
    .info-box{flex:1;padding:12px;display:flex;flex-direction:column;justify-content:flex-start;min-width:0}
    .cat{color:var(--secondary);font-size:.76rem;font-weight:900;text-transform:uppercase;letter-spacing:0}
    .name{font-size:1.15rem;margin:2px 0 4px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;text-transform:uppercase}
    .desc{font-size:.86rem;color:#e5e5e5;line-height:1.28;height:2.55em;overflow:hidden;margin-top:6px}
    .price{font-size:1.55rem;font-weight:900;color:var(--secondary);white-space:nowrap;order:2}
    .price:before{content:'$';font-size:1rem;color:var(--secondary);margin-right:5px}
    .meta{display:inline-flex;width:max-content;margin-top:4px;background:var(--accent);color:#000;border-radius:999px;padding:4px 8px;font-size:.7rem;font-weight:900;text-transform:uppercase}
    footer{position:fixed;left:0;right:0;bottom:0;height:58px;background:var(--accent);color:#000;display:flex;align-items:center;overflow:hidden;white-space:nowrap;z-index:60;box-shadow:0 -8px 24px rgba(0,0,0,.38)}
    .ticker-label{height:100%;display:flex;align-items:center;padding:0 22px;background:#000;color:#fff;font-weight:900;text-transform:uppercase;letter-spacing:0;border-right:4px solid var(--accent);position:relative;z-index:2}
    .ticker-window{flex:1;min-width:0;overflow:hidden}
    .marquee-content{display:inline-block;font-weight:900;font-size:1.12rem;text-transform:uppercase;animation:marquee-animation 72s linear infinite;padding-left:100%}
    .loading{position:fixed;inset:0;background:#050505;display:flex;align-items:center;justify-content:center;z-index:100;font-size:2.2rem;color:#fff;text-transform:uppercase;font-weight:900}
    .hide{display:none}
    @keyframes marquee-animation{0%{transform:translateX(0)}100%{transform:translateX(-100%)}}
    @media (max-width:1600px){.grid{grid-template-columns:repeat(2,minmax(0,1fr))}.main{grid-template-columns:34% 66%}}
    @media (max-width:1280px){.layout{padding-bottom:54px}header{height:82px;padding:0 20px}.logo{height:54px;width:54px}.shop-name{font-size:1.5rem}.clock{font-size:1.45rem}.main{height:calc(100vh - 136px);grid-template-columns:30% 70%}.hero-name{font-size:1.7rem}.hero-desc{font-size:.9rem}.hero-price{font-size:2.8rem}.menu-pane{padding:14px 16px 0}.menu-title{font-size:1.45rem}.grid{gap:12px}.card{height:132px}.img-box{flex-basis:132px}.name{font-size:1.05rem}.desc{font-size:.82rem;height:2.55em}.price{font-size:1.35rem}footer{height:54px}.marquee-content{font-size:.98rem}.ticker-label{padding:0 16px}}
    @media (max-width:900px){body{overflow:auto}.layout{min-height:100vh;height:auto;overflow:auto}.main{height:auto;display:block}.hero{height:62vh;border-right:0}.menu-pane{height:72vh}.grid{grid-template-columns:1fr}.pill{display:none}}
  </style>
</head>
<body>
  <div id="loadingScreen" class="loading">Cargando tours...</div>
  <div id="layout" class="layout">
    <header>
      <div class="brand">
        <div class="logo">JADE</div>
        <div class="shop-copy">
          <h1 class="shop-name"><?= e(JADE_STORE) ?></h1>
          <div class="shop-desc"><?= count($tours) ?> experiencias en pantalla</div>
        </div>
      </div>
      <div class="header-tools">
        <div class="pill">Viajes · Internacional</div>
        <div id="liveClock" class="clock">00:00:00</div>
      </div>
    </header>
    <div class="main">
      <aside class="hero">
        <div class="hero-stage">
          <div class="hero-media"><img id="heroImage" src="<?= e($tours[0]['image']) ?>" alt=""></div>
          <div class="hero-spotlight">Experiencia en pantalla</div>
          <div class="hero-overlay">
            <div id="heroPrice" class="hero-price">0</div>
            <span id="heroCat" class="hero-cat">Tour</span>
            <h2 id="heroName" class="hero-name">Agencia Jade</h2>
            <div id="heroDesc" class="hero-desc">Viajes internacionales y experiencias..</div>
          </div>
        </div>
        <div id="heroDots" class="hero-dots"></div>
      </aside>
      <section class="menu-pane">
        <div class="menu-head">
          <div>
            <h2 id="menuTitle" class="menu-title">Paquetes internacionales</h2>
            <div id="menuSubtitle" class="menu-subtitle">Precios desde · Sujetos a disponibilidad</div>
          </div>
        </div>
        <div id="menuWrapper" class="grid-wrap">
          <div id="scrollTrack" class="scroll-track">
            <div id="menuGrid" class="grid"></div>
          </div>
        </div>
      </section>
    </div>
    <footer>
      <div class="ticker-label">Agencia Jade</div>
      <div class="ticker-window"><div id="promoBar" class="marquee-content"></div></div>
    </footer>
  </div>
  <script>
    (function(){
      var store = <?= json_encode(['products' => $tours], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
      var layout = document.getElementById('layout');
      var loading = document.getElementById('loadingScreen');
      var grid = document.getElementById('menuGrid');
      var scrollTrack = document.getElementById('scrollTrack');
      var heroImage = document.getElementById('heroImage');
      var heroName = document.getElementById('heroName');
      var heroDesc = document.getElementById('heroDesc');
      var heroCat = document.getElementById('heroCat');
      var heroPrice = document.getElementById('heroPrice');
      var heroDots = document.getElementById('heroDots');
      var promoBar = document.getElementById('promoBar');
      var clock = document.getElementById('liveClock');
      var products = Array.isArray(store.products) ? store.products : [];
      var heroIndex = 0;
      var scrollY = 0;
      var scrollSpeed = 0.22;
      var loopHeight = 0;
      var baseCards = [];
      var isPaused = false;
      var inactivityTimer = null;

      function safeText(v){ return String(v==null?'':v).replace(/[&<>"']/g,function(c){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c];}); }
      function fmt(n){ return Number(n||0).toLocaleString('es-MX',{minimumFractionDigits:0,maximumFractionDigits:0}); }
      function displayPrice(v){ return (Number(v||0)>0)?('$'+fmt(v)+' MXN'):'Precio por cotizar'; }

      function cardHtml(entry){
        var p=entry.product||{};
        var meta=p.meta?'<span class="meta">'+safeText(p.meta)+'</span>':'';
        return '<div class="card" data-origin-index="'+Number(entry.originIndex||0)+'">'+
          '<div class="img-box"><img src="'+safeText(p.image)+'" alt=""></div>'+
          '<div class="info-box">'+
            '<div class="price">'+displayPrice(p.price)+'</div>'+
            '<div><span class="cat">'+safeText(p.cat||'Tour')+'</span><h2 class="name">'+safeText(p.name||'Experiencia')+'</h2>'+meta+'</div>'+
            '<div class="desc">'+safeText(p.desc||'Disponible en Agencia Jade.')+'</div>'+
          '</div></div>';
      }

      function getRenderEntries(size){
        var source=products, limit=Math.min(source.length,size||18), entries=[];
        for(var i=0;i<limit;i++){var idx=(heroIndex+i)%source.length;entries.push({originIndex:idx,product:source[idx]});}
        return entries;
      }

      function buildCards(){
        if(!products.length){grid.innerHTML='<div class="card"><div class="info-box"><span class="cat">Agencia Jade</span><h2 class="name">Sin tours</h2></div></div>';return;}
        var entries=getRenderEntries(18),html='';
        for(var loop=0;loop<2;loop++){entries.forEach(function(en){html+=cardHtml(en);});}
        grid.innerHTML=html;
        baseCards=Array.prototype.slice.call(grid.querySelectorAll('.card'));
        window.setTimeout(function(){loopHeight=grid?Math.max(0,Math.floor(grid.scrollHeight/2)):0;},120);
      }

      function setHero(index){
        if(!products.length)return;
        heroIndex=((index%products.length)+products.length)%products.length;
        var p=products[heroIndex]||{};
        heroImage.src=p.image||'https://i.imgur.com/kFvTS6h.jpeg';
        heroName.textContent=p.name||'Agencia Jade';
        heroDesc.textContent=p.desc||'Viajes internacionales y experiencias..';
        heroCat.textContent=p.cat||'Tour';
        heroPrice.textContent=displayPrice(p.price);
        paintDots();syncHighlightedCard(heroIndex);
      }
      function paintDots(){
        var total=Math.min(products.length,6),html='';
        for(var i=0;i<total;i++)html+='<span class="hero-dot'+(i===(heroIndex%total)?' active':'')+'"></span>';
        heroDots.innerHTML=html;
      }
      function syncHighlightedCard(index){
        baseCards.forEach(function(c){c.classList.toggle('highlight',Number(c.getAttribute('data-origin-index')||-1)===index);});
      }
      function buildPromoBar(){
        var bits=['DANA TOURS RIVIERA MAYA','PRECIOS EN MXN'];
        products.slice(0,18).forEach(function(p){bits.push((p.name||'').toUpperCase()+(Number(p.price)>0?' '+displayPrice(p.price):''));});
        promoBar.textContent=' /// '+bits.join(' /// ')+' /// ';
      }
      function tickClock(){ var n=new Date(); clock.textContent=n.toLocaleTimeString('es-MX',{hour:'2-digit',minute:'2-digit',second:'2-digit'}); }
      function pauseTemporarily(){ isPaused=true; window.clearTimeout(inactivityTimer); inactivityTimer=window.setTimeout(function(){isPaused=false;},3000); }

      var wakeLock=null, wakeSupported='wakeLock' in navigator;
      function requestWakeLock(){ if(!wakeSupported)return; navigator.wakeLock.request('screen').then(function(l){wakeLock=l;l.addEventListener('release',function(){wakeLock=null;});}).catch(function(){wakeLock=null;}); }
      document.addEventListener('visibilitychange',function(){ if(document.visibilityState==='visible'&&!wakeLock)requestWakeLock(); });
      function startKeepAlive(){
        requestWakeLock();
        window.setInterval(function(){
          requestWakeLock();
          if(wakeSupported&&wakeLock)return;
          var idle=document.createElement('span');idle.style.cssText='position:fixed;left:1px;top:1px;width:1px;height:1px;opacity:0;pointer-events:none';document.body.appendChild(idle);document.body.removeChild(idle);
          if(clock)tickClock();
        },30000);
      }

      buildCards();
      buildPromoBar();
      setHero(0);
      tickClock();
      window.setInterval(tickClock,1000);
      startKeepAlive();
      window.setInterval(function(){setHero(heroIndex+1);buildCards();},6500);
      window.setInterval(function(){
        if(!baseCards.length||isPaused)return;
        var pick=Math.floor(Math.random()*Math.max(1,Math.floor(baseCards.length/2)));
        var idx=Number(baseCards[pick].getAttribute('data-origin-index')||0);
        setHero(idx);
      },4200);
      if(loading)loading.className='loading hide';
      document.addEventListener('mousemove',pauseTemporarily,{passive:true});
      document.addEventListener('mousedown',pauseTemporarily,{passive:true});
      document.addEventListener('touchstart',pauseTemporarily,{passive:true});
      window.addEventListener('resize',function(){loopHeight=grid?Math.max(0,Math.floor(grid.scrollHeight/2)):0;});
      function animateScroll(){
        if(!isPaused&&loopHeight>0){scrollY+=scrollSpeed;if(scrollY>=loopHeight)scrollY=0;scrollTrack.style.transform='translate3d(0,'+(-scrollY)+'px,0)';}
        window.requestAnimationFrame(animateScroll);
      }
      window.requestAnimationFrame(animateScroll);
    })();
  </script>
</body>
</html>
