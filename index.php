<?php
require __DIR__.'/lib.php';
try{$m=menu();}catch(Throwable $x){http_response_code(503);exit('Cardápio indisponível no momento. Tente novamente em instantes.');}
$cfg=$m['cfg'];
$h=$m['horarios'];
$f=null;
foreach([1,2,3,4,5,6,0] as $d){if(!empty($h[$d]['ab'])){$f=$h[$d];break;}}
$abre=$f?hfmt($f['ab']):'';
$fecha=$f?hfmt($f['fe']):'';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="color-scheme" content="dark">
<title>Ranulfo Lanches</title>
<link href="https://fonts.googleapis.com/css2?family=Anton&family=Manrope:wght@500;700;800&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
<style>
:root{--bg:#0f0f10;--s1:#18181a;--s2:#232326;--ac:#e0661e;--ac2:#ff8a40;--ink:#190c04;--tx:#f4f0ea;--mu:#a29b92;--ln:rgba(255,255,255,.1);--ok:#4cd964;--no:#ff5a4d;--hd:3.5rem;color-scheme:dark;box-sizing:border-box;padding-top:env(safe-area-inset-top,0px);padding-bottom:env(safe-area-inset-bottom,0px)}
*{box-sizing:border-box;-webkit-tap-highlight-color:transparent}
html{scroll-behavior:smooth;scroll-padding-top:9.5rem}
body{margin:0;background:var(--bg);color:var(--tx);font:500 1rem/1.4 Manrope,system-ui,sans-serif;padding-bottom:7rem;font-variant-numeric:tabular-nums}
body::before{content:"";position:fixed;inset:0 0 auto;height:env(safe-area-inset-top,0px);background:var(--bg);z-index:30}
button{font:inherit;color:inherit;cursor:pointer;border:0;background:none;padding:0}
.dsp,h1,h2{font-family:Anton,'Arial Narrow',Impact,sans-serif;font-weight:400;text-transform:uppercase}
.ic{width:1.25rem;height:1.25rem;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;flex:none}
.col{max-width:40rem;margin-inline:auto}
.top{position:sticky;top:env(safe-area-inset-top,0px);z-index:20;height:var(--hd);background:var(--bg);border-bottom:.0625rem solid var(--ln)}
.top .col{height:100%;display:flex;align-items:center;gap:.25rem;padding:0 .5rem 0 1rem}
.brand{flex:1;display:flex;align-items:baseline;gap:.45rem}
.brand b{font:400 1.7rem/1 Anton,sans-serif;text-transform:uppercase;letter-spacing:.01em}
.brand span{color:var(--mu);font-weight:700;font-size:.9rem}
.stt{display:flex;align-items:center;gap:.4rem;font-size:.82rem;font-weight:700;color:var(--mu);margin-right:.4rem}
.stt i{width:.5rem;height:.5rem;border-radius:50%;background:var(--no)}
.stt.on{color:var(--tx)}
.stt.on i{background:var(--ok)}
.hb{position:relative;width:2.75rem;height:2.75rem;display:grid;place-items:center;border-radius:.75rem;transition:background .2s}
.hb:hover{background:var(--s2)}
.hb:active{transform:scale(.92)}
.hb b{position:absolute;top:.15rem;right:.1rem;min-width:1.15rem;height:1.15rem;padding:0 .25rem;border-radius:1rem;background:var(--ac);color:var(--ink);font-size:.7rem;font-weight:800;display:none;place-items:center}
.hb b.on{display:grid}
#inf{display:none;padding:1rem;border-bottom:.0625rem solid var(--ln);color:var(--mu);font-size:.92rem}
#inf.on{display:block}
#inf p{margin:.2rem 0;display:flex;gap:.6rem;align-items:center}
#inf b{color:var(--tx)}
.hero{padding:2.2rem 1rem 1.6rem}
.hero h1{margin:0;font-size:clamp(4.2rem,24vw,7.5rem);line-height:.88;letter-spacing:-.005em}
.hero p{margin:1.1rem 0 1.4rem;max-width:19rem;color:var(--mu);font-size:1.05rem}
.cta{display:inline-flex;align-items:center;gap:.6rem;background:var(--ac);color:var(--ink);font-weight:800;padding:.85rem 1.3rem;border-radius:.75rem;transition:background .2s,transform .15s}
.cta .ic{transition:transform .2s}
.cta:hover{background:var(--ac2)}
.cta:hover .ic{transform:translateX(.2rem)}
.cta:active{transform:scale(.96)}
.facts{display:grid;grid-template-columns:repeat(3,1fr);margin:2rem 0 0;padding:1rem 0 0;border-top:.0625rem solid var(--ln);list-style:none;gap:.5rem}
.facts li{display:flex;flex-direction:column;gap:.35rem;font-size:.82rem;color:var(--mu)}
.facts .ic{color:var(--ac2)}
.facts b{color:var(--tx);font-size:.9rem}
.ctl{position:sticky;top:calc(env(safe-area-inset-top,0px) + var(--hd));z-index:15;background:var(--bg);border-bottom:.0625rem solid var(--ln)}
.sr{position:relative;margin:0 1rem}
.sr .ic{position:absolute;left:0;top:50%;transform:translateY(-50%);color:var(--mu);transition:color .2s}
.sr:focus-within .ic{color:var(--ac2)}
.sr input{width:100%;font:inherit;color:var(--tx);background:none;border:0;border-bottom:.0625rem solid var(--ln);padding:.85rem 0 .85rem 1.9rem;border-radius:0;transition:border-color .2s}
.sr input:focus{outline:0;border-color:var(--ac)}
.tabs{position:relative;display:flex;gap:1.4rem;overflow-x:auto;padding:0 1rem;scrollbar-width:none}
.tabs a{flex:none;color:var(--mu);text-decoration:none;font-weight:800;padding:.85rem 0;transition:color .2s}
.tabs a:hover,.tabs a.on{color:var(--tx)}
.ind{position:absolute;bottom:0;left:0;height:.18rem;background:var(--ac);transition:transform .3s cubic-bezier(.3,.8,.3,1),width .3s}
.sec h2{display:flex;align-items:baseline;justify-content:space-between;margin:2.4rem 1rem .4rem;font-size:2.3rem;line-height:1}
.sec h2 small{font:700 .85rem Manrope,sans-serif;color:var(--mu);text-transform:none}
.lead{margin:1rem;background:var(--ac);color:var(--ink);border-radius:1rem;padding:1.3rem;min-height:14rem;display:flex;flex-direction:column;overflow:hidden;position:relative}
.lead h3{margin:0;font:400 2.9rem/.95 Anton,sans-serif;text-transform:uppercase;max-width:14rem}
.lead p{margin:.7rem 0 0;max-width:15rem;font-weight:700;opacity:.8}
.lead img{position:absolute;right:0;top:0;width:45%;height:100%;object-fit:cover}
.lead .lf{margin-top:auto;padding-top:1.5rem;display:flex;align-items:center;justify-content:space-between;position:relative}
.lead .pr{font:400 2.1rem/1 Anton,sans-serif;color:var(--ink)}
.lead .ad{background:var(--ink);border-color:var(--ink);color:var(--ac2)}
.lead .ad:hover{background:#000}
.rw{display:flex;gap:.9rem;align-items:flex-start;padding:1.05rem 1rem;border-bottom:.0625rem solid var(--ln);transition:background .2s}
@media (hover:hover){.rw:hover{background:var(--s1)}}
.cod{flex:none;width:2.5rem;font:400 1.7rem/1 Anton,sans-serif;color:transparent;-webkit-text-stroke:.0625rem var(--mu);padding-top:.1rem}
.tx{flex:1;min-width:0}
.tx h3{margin:0;font-size:1.05rem;font-weight:800;line-height:1.2}
.tx p{margin:.3rem 0 0;font-size:.86rem;color:var(--mu);display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.pr{display:block;margin-top:.55rem;font:400 1.25rem/1 Anton,sans-serif;color:var(--ac2);letter-spacing:.02em}
.th{flex:none;width:4.8rem;height:4.8rem;border-radius:.75rem;object-fit:cover}
.ac{flex:none;align-self:flex-end}
.ad{width:2.7rem;height:2.7rem;display:grid;place-items:center;border:.125rem solid var(--ac);border-radius:.75rem;color:var(--ac2);font-weight:800;transition:background .2s,color .2s,transform .15s}
.ad:hover{background:var(--ac);color:var(--ink)}
.ad:active{transform:scale(.9)}
.ad.has{background:var(--ac);color:var(--ink)}
.ad.ok{background:var(--ok);border-color:var(--ok);color:var(--ink)}
.stp{display:flex;align-items:center;border:.125rem solid var(--ac);border-radius:.75rem;height:2.7rem}
.stp button{width:2.5rem;height:100%;display:grid;place-items:center;color:var(--ac2);transition:background .2s,transform .15s}
.stp button:hover{background:var(--s2)}
.stp button:active{transform:scale(.85)}
.stp b{min-width:1.4rem;text-align:center}
.empty{margin:2.5rem 1rem;color:var(--mu)}
.bar{position:fixed;left:1rem;right:1rem;bottom:calc(1rem + env(safe-area-inset-bottom,0px));z-index:25;max-width:38rem;margin-inline:auto;transform:translateY(8rem);transition:transform .4s cubic-bezier(.2,.9,.3,1.05)}
.bar.on{transform:none}
.bar button{width:100%;display:flex;align-items:center;gap:.7rem;background:var(--ac);color:var(--ink);padding:1rem 1.1rem;border-radius:.85rem;font-weight:800;transition:background .2s}
.bar button:hover{background:var(--ac2)}
.bar .l{flex:1;text-align:left}
.bar .t{font:400 1.25rem/1 Anton,sans-serif;letter-spacing:.02em}
.bar.bump button{animation:bp .3s}
@keyframes bp{40%{transform:scale(1.035)}}
.ov{position:fixed;inset:0;z-index:40;background:rgba(0,0,0,.7);opacity:0;pointer-events:none;transition:opacity .25s}
.ov.on{opacity:1;pointer-events:auto}
.sh{position:absolute;left:0;right:0;bottom:0;max-width:40rem;margin-inline:auto;max-height:92%;overflow-y:auto;background:var(--s1);border-radius:1.25rem 1.25rem 0 0;padding:1.4rem 1.1rem calc(1.2rem + env(safe-area-inset-bottom,0px));transform:translateY(100%);transition:transform .35s cubic-bezier(.2,.85,.25,1)}
.ov.on .sh{transform:none}
.cl{position:absolute;top:.8rem;right:.8rem;width:2.5rem;height:2.5rem;display:grid;place-items:center;border-radius:.75rem;color:var(--mu);transition:background .2s,color .2s}
.cl:hover{background:var(--s2);color:var(--tx)}
.sh h2{margin:0 2.5rem .3rem 0;font-size:2.4rem;line-height:1}
.sh .sub{margin:.2rem 0 0;color:var(--mu)}
.sh img.ph{width:100%;height:11rem;object-fit:cover;border-radius:.75rem;margin-bottom:1rem}
.sh h4{margin:1.6rem 0 .2rem;font-size:.9rem;color:var(--mu);font-weight:700}
.exr{display:flex;align-items:center;gap:.9rem;padding:.8rem 0;border-bottom:.0625rem solid var(--ln);cursor:pointer}
.exr span{flex:1;font-weight:700}
.exr em{font-style:normal;color:var(--ac2);font-weight:800;font-size:.92rem}
.exr input{appearance:none;flex:none;width:1.5rem;height:1.5rem;margin:0;border:.125rem solid var(--mu);border-radius:.4rem;display:grid;place-items:center;transition:background .15s,border-color .15s}
.exr:hover input{border-color:var(--ac2)}
.exr input:checked{background:var(--ac);border-color:var(--ac)}
.exr input:checked::after{content:"";width:.38rem;height:.72rem;border:solid var(--ink);border-width:0 .17rem .17rem 0;transform:rotate(45deg) translate(-.04rem,-.06rem)}
.fi{width:100%;font:inherit;color:var(--tx);background:none;border:0;border-bottom:.0625rem solid var(--ln);border-radius:0;padding:.7rem 0;transition:border-color .2s}
.fi:focus{outline:0;border-color:var(--ac)}
select.fi{background:var(--s1)}
textarea.fi{min-height:3.2rem;resize:none;field-sizing:content}
.lb{display:block;margin:1.3rem 0 .1rem;font-size:.82rem;font-weight:700;color:var(--mu)}
.row{display:flex;gap:.8rem;align-items:center;margin-top:1.6rem}
.big{flex:1;display:flex;align-items:center;justify-content:center;gap:.6rem;background:var(--ac);color:var(--ink);font-weight:800;height:2.9rem;padding:0 1rem;border-radius:.75rem;transition:background .2s,transform .15s}
.big:hover{background:var(--ac2)}
.big:active{transform:scale(.97)}
.rc{margin-top:1.2rem;border-top:.125rem dashed var(--ln)}
.rl{display:flex;gap:.8rem;align-items:center;padding:.9rem 0;border-bottom:.0625rem dashed var(--ln)}
.rl>div{flex:1;min-width:0;font-weight:800}
.rl small{display:block;color:var(--mu);font-weight:500;font-size:.84rem}
.rl .pr{margin:.4rem 0 0;font-size:1.05rem}
.rl .stp{height:2.2rem;border-width:.0625rem;border-color:var(--ln)}
.rl .stp button{width:2rem}
.tot{display:flex;justify-content:space-between;align-items:baseline;margin:1rem 0 0}
.tot b{font:400 2rem/1 Anton,sans-serif;color:var(--ac2);letter-spacing:.02em}
.opts{display:grid;grid-template-columns:1fr 1fr;gap:.6rem;margin-top:.6rem}
.opt{display:flex;flex-direction:column;align-items:flex-start;gap:.5rem;padding:.9rem;border:.0625rem solid var(--ln);border-radius:.75rem;font-weight:800;text-align:left;color:var(--mu);transition:border-color .2s,color .2s,background .2s}
.opt:hover{border-color:var(--mu)}
.opt.on{border:.125rem solid var(--ac);color:var(--tx);background:var(--s2);padding:calc(.9rem - .0625rem)}
.opt.on .ic{color:var(--ac2)}
.nt{margin:.8rem 0 0;font-size:.88rem;color:var(--mu);display:flex;gap:.6rem}
.nt .ic{width:1.1rem;height:1.1rem;margin-top:.1rem}
.nt.w{color:var(--ac2)}
.er{margin:.8rem 0 0;color:var(--no);font-weight:700;font-size:.9rem}
.ic.wa{fill:currentColor;stroke:none}
.rep{display:flex;align-items:center;gap:.8rem;margin:1.2rem 1rem 0;padding:.9rem 0;border-top:.0625rem solid var(--ln);border-bottom:.0625rem solid var(--ln)}
.rep div{flex:1;min-width:0;font-size:.86rem;color:var(--mu)}
.rep b{display:block;color:var(--tx);font-size:.95rem}
.rep span{display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.rep .cta{padding:.65rem 1rem}
.sg{display:flex;align-items:center;gap:.6rem;margin-top:1rem;padding:.7rem .4rem .7rem .9rem;border-left:.18rem solid var(--ac);background:var(--s2);border-radius:0 .75rem .75rem 0}
.sg div{flex:1;min-width:0;font-size:.88rem;color:var(--mu)}
.sg b{display:block;color:var(--tx)}
.sg .ad{width:2.4rem;height:2.4rem}
.sg .hb{width:2.2rem;height:2.2rem;color:var(--mu)}
.lk{display:block;margin-top:1.1rem;font-size:.84rem;font-weight:700;color:var(--mu);text-decoration:underline;text-underline-offset:.2rem;transition:color .2s}
.lk:hover{color:var(--tx)}
.cfl{display:flex;justify-content:space-between;gap:1rem;padding:.7rem 0;border-bottom:.0625rem dashed var(--ln);font-weight:800}
.cfl small{display:block;color:var(--mu);font-weight:500;font-size:.84rem}
.cfd{margin:.8rem 0 0;color:var(--mu);font-size:.9rem}
.big.xl{height:3.6rem;font-size:1.05rem}
.big.wa-b{background:#25d366}
.big.wa-b:hover{background:#3be27c}
.exr small{display:block;color:var(--mu);font-weight:500;font-size:.82rem}
.rcp{position:relative;max-width:21rem;margin:1.4rem auto 1.8rem;background:#f5f3ec;color:#1a1a1a;font:400 .78rem/1.5 'Space Mono',ui-monospace,monospace;padding:1.5rem 1.2rem 1.6rem;text-transform:uppercase;animation:pr .7s ease-out}
.rcp::after{content:"";position:absolute;left:0;right:0;bottom:-.45rem;height:.45rem;background:conic-gradient(from -45deg at 50% 100%,#f5f3ec 90deg,#0000 0) 0 0/.9rem 100% repeat-x}
@keyframes pr{from{clip-path:inset(0 0 100% 0)}to{clip-path:inset(0 0 -1rem 0)}}
.rcp h3{margin:0;text-align:center;font:700 1.3rem/1.1 'Space Mono',monospace;letter-spacing:.14em}
.rcp .c{margin:.4rem 0 0;text-align:center}
.rcp hr{border:0;border-top:.125rem dashed #8a867c;margin:.85rem 0}
.rcp .kv{display:flex;justify-content:space-between;gap:1rem;margin:0}
.rcp .kv b{font-weight:700;text-align:right}
.rcp .kv.t{font-size:1rem;font-weight:700;margin-top:.3rem}
.rcp .r3{display:grid;grid-template-columns:1.6rem 1fr auto;gap:.5rem;margin-top:.4rem}
.rcp .r3.h{margin-top:0;font-weight:700}
.rcp .r2{padding-left:2.1rem;color:#5a574f}
.rcp .bc{display:block;width:100%;height:2.6rem;margin:1rem 0 .7rem}
.facts a{display:flex;flex-direction:column;gap:.35rem;color:inherit;text-decoration:none}
.facts a:hover b{color:var(--ac2)}
.facts a:active{opacity:.7}
a.cta{text-decoration:none}
#inf .mp{margin-top:.8rem}
.av{padding:.7rem 1rem;background:var(--ac);color:var(--ink);font-weight:800;text-align:center}
.esg{font-size:.85rem;font-weight:800;color:var(--mu)}
.lead .esg{color:var(--ink)}
.lk.cp{display:inline;margin:0 0 0 .5rem}
:focus-visible{outline:.15rem solid var(--ac2);outline-offset:.15rem;border-radius:.4rem}
@media (prefers-reduced-motion:reduce){*{transition:none!important;animation:none!important;scroll-behavior:auto!important}}
</style>
</head>
<body>
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
<symbol id="i-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></symbol>
<symbol id="i-plus" viewBox="0 0 24 24"><path d="M5 12h14"/><path d="M12 5v14"/></symbol>
<symbol id="i-minus" viewBox="0 0 24 24"><path d="M5 12h14"/></symbol>
<symbol id="i-bag" viewBox="0 0 24 24"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></symbol>
<symbol id="i-x" viewBox="0 0 24 24"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></symbol>
<symbol id="i-info" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></symbol>
<symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></symbol>
<symbol id="i-pin" viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></symbol>
<symbol id="i-check" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></symbol>
<symbol id="i-truck" viewBox="0 0 24 24"><path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/></symbol>
<symbol id="i-arrow" viewBox="0 0 24 24"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></symbol>
<symbol id="i-chat" viewBox="0 0 24 24"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></symbol>
<symbol id="i-wa" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></symbol>
</svg>

<header class="top"><div class="col">
<div class="brand"><b>Ranulfo</b><span>lanches</span></div>
<span class="stt" id="stt"><i></i><span id="stx"></span></span>
<button class="hb" id="ib" aria-label="Informações da loja"><svg class="ic"><use href="#i-info"/></svg></button>
<button class="hb" id="hb" aria-label="Ver pedido"><svg class="ic"><use href="#i-bag"/></svg><b id="hc"></b></button>
</div></header>
<div class="av" id="av" hidden></div>
<div class="col"><div id="inf">
<p><svg class="ic"><use href="#i-pin"/></svg><b><?= e($cfg['endereco']) ?></b></p>
<p><svg class="ic"><use href="#i-clock"/></svg><?= e(horas_txt($h)) ?></p>
<p><svg class="ic"><use href="#i-truck"/></svg>Entrega por Uber Entrega</p>
<a class="cta mp" href="<?= e($cfg['mapa']) ?>" target="_blank" rel="noopener">Abrir no mapa <svg class="ic"><use href="#i-arrow"/></svg></a>
</div></div>

<main class="col">
<section class="hero">
<h1>Fome<br>de noite?</h1>
<p>Lanches, porções e pastéis. Monte o pedido aqui e finalize no WhatsApp.</p>
<button class="cta" id="go">Ver cardápio <svg class="ic"><use href="#i-arrow"/></svg></button>
<ul class="facts">
<li><svg class="ic"><use href="#i-clock"/></svg><span><b>Abre às <?= e($abre) ?></b><br>até <?= e($fecha) ?></span></li>
<li><svg class="ic"><use href="#i-truck"/></svg><span><b>Entrega</b><br>via Uber</span></li>
<li><a href="<?= e($cfg['mapa']) ?>" target="_blank" rel="noopener"><svg class="ic"><use href="#i-pin"/></svg><span><b>Retirada</b><br>ver no mapa</span></a></li>
</ul>
</section>
<div class="ctl">
<div class="sr"><svg class="ic"><use href="#i-search"/></svg><input id="q" type="search" placeholder="Buscar no cardápio" aria-label="Buscar no cardápio" autocomplete="off"></div>
<nav class="tabs" id="tabs"></nav>
</div>
<div id="home"></div>
<div id="res" hidden></div>
</main>

<div class="bar" id="bar"><button id="open"><svg class="ic"><use href="#i-bag"/></svg><span class="l" id="bl"></span><span class="t" id="sum"></span></button></div>

<div class="ov" id="op"><div class="sh">
<button class="cl" data-close aria-label="Fechar"><svg class="ic"><use href="#i-x"/></svg></button>
<div id="oph"></div>
<h2 id="opt"></h2>
<p class="sub" id="opd"></p>
<span class="pr" id="opp"></span>
<h4>Maionese caseira</h4>
<div class="exr"><span>Quer maionese caseira?<small id="omh"></small></span><div class="stp"><button data-om="-1" aria-label="Menos maionese"><svg class="ic"><use href="#i-minus"/></svg></button><b id="om">0</b><button data-om="1" aria-label="Mais maionese"><svg class="ic"><use href="#i-plus"/></svg></button></div></div>
<h4>Adicionais</h4>
<div id="opl"></div>
<label class="lb" for="opn">Tirar algum ingrediente?</label>
<input class="fi" id="opn" placeholder="Ex.: sem cebola">
<div class="row"><div class="stp"><button data-oq="-1" aria-label="Menos"><svg class="ic"><use href="#i-minus"/></svg></button><b id="oq">1</b><button data-oq="1" aria-label="Mais"><svg class="ic"><use href="#i-plus"/></svg></button></div><button class="big" id="opb"></button></div>
</div></div>

<div class="ov" id="sh"><div class="sh">
<button class="cl" data-close aria-label="Fechar"><svg class="ic"><use href="#i-x"/></svg></button>
<h2>Seu pedido</h2>
<div class="rc" id="lines"></div>
<div id="sg"></div>
<div class="tot"><span>Subtotal</span><b id="sub"></b></div>
<span class="lb">Como você quer receber?</span>
<div class="opts">
<button class="opt on" data-t="Retirada"><svg class="ic"><use href="#i-bag"/></svg>Retirada</button>
<button class="opt" data-t="Entrega"><svg class="ic"><use href="#i-truck"/></svg>Entrega</button>
</div>
<p class="nt"><svg class="ic"><use href="#i-info"/></svg><span id="info"></span></p>
<label class="lb" for="nome">Seu nome</label>
<input class="fi" id="nome" autocomplete="name">
<div id="endbox" hidden><label class="lb" for="end">Endereço de entrega</label><textarea class="fi" id="end" placeholder="Rua, número, bairro e ponto de referência" autocomplete="street-address"></textarea></div>
<label class="lb" for="pag">Pagamento</label>
<select class="fi" id="pag"></select>
<label class="lb" for="obs">Observações gerais</label>
<textarea class="fi" id="obs"></textarea>
<p class="nt w" id="aviso" hidden><svg class="ic"><use href="#i-clock"/></svg><span>Estamos fechados agora. Seu pedido será visto quando abrirmos.</span></p>
<p class="er" id="er" role="alert" hidden></p>
<div class="row"><button class="big" id="send">Revisar e confirmar <svg class="ic"><use href="#i-arrow"/></svg></button></div>
<button class="lk" id="fg" hidden>Esquecer meus dados neste aparelho</button>
</div></div>

<div class="ov" id="cf"><div class="sh">
<button class="cl" data-close aria-label="Fechar"><svg class="ic"><use href="#i-x"/></svg></button>
<h2>Confirme seu pedido</h2>
<div id="rcp"></div>
<p class="nt w" id="cfa" hidden><svg class="ic"><use href="#i-clock"/></svg><span>Estamos fechados agora. Seu pedido será visto quando abrirmos.</span></p>
<div class="row"><button class="big xl wa-b" id="cok"><svg class="ic wa"><use href="#i-wa"/></svg>Clique aqui para confirmar o pedido</button></div>
<p class="nt" id="cfs" hidden><svg class="ic"><use href="#i-info"/></svg><span>Agora é só enviar a mensagem no WhatsApp. Se ele não abriu, toque no botão de novo.</span></p>
<button class="lk" id="cb">Voltar e editar o pedido</button>
<button class="lk" id="cn" hidden>Fazer um novo pedido</button>
</div></div>

<script>
const DATA=<?= json_encode($m,JSON_UNESCAPED_UNICODE|JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT) ?>;
const CFG=DATA.cfg;
const WA=CFG.whatsapp;
const CATS=DATA.cats.map(c=>[c.slug,c.nome]);
const toMin=t=>{const p=t.split(':');return +p[0]*60+ +p[1]};
const SCH={S:[],E:[]};
DATA.horarios.forEach((h,i)=>{if(h&&h.ab){const a=toMin(h.ab);let f=toMin(h.fe);if(f<=a)f+=1440;SCH.S[i]=a;SCH.E[i]=f}else{SCH.S[i]=null;SCH.E[i]=null}});
const items=[],ex=[];
DATA.items.forEach(r=>items.push({id:items.length,cat:r.cat,pers:+r.pers,name:r.nome,desc:r.descricao,price:+r.preco,cod:r.codigo,foto:r.foto,pop:+r.destaque,esg:+r.esgotado}));
DATA.extras.forEach(e=>ex.push({name:e.nome,price:+e.preco}));
const lines=[];
let tipo='Retirada',cur=null,cq=1,cm=0,sugS={m:0,b:0},saved=null,pend='',pcode='';
const SUG={bebidas:CFG.sug_bebida};
const MAIO={name:'Maionese caseira',free:CFG.maio_gratis,price:CFG.maio_preco,max:CFG.maio_max};
const KEY='rl1';
const $=id=>document.getElementById(id);
const money=n=>'R$ '+n.toFixed(2).replace('.',',');
const esc=s=>s.replace(/[&<>"]/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]));
const norm=s=>s.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'');
const lp=l=>items[l.id].price+l.x.reduce((s,i)=>s+ex[i].price,0)+Math.max(0,(l.m||0)-MAIO.free)*MAIO.price;
const xs=l=>[...l.x.map(i=>ex[i].name),...(l.m?[l.m+'x '+MAIO.name]:[])];
const total=()=>lines.reduce((s,l)=>s+lp(l)*l.q,0);
const count=()=>lines.reduce((s,l)=>s+l.q,0);
const qty=id=>lines.filter(l=>l.id===id).reduce((s,l)=>s+l.q,0);
const ic=n=>`<svg class="ic"><use href="#i-${n}"/></svg>`;

const Photo=(i,c)=>i.foto?`<img class="${c}" src="${esc(i.foto)}" alt="${esc(i.name)}" loading="lazy">`:'';
const Slot=i=>`<span data-c="${i.id}"></span>`;
const Row=i=>`<article class="rw">${i.cod?`<span class="cod" aria-hidden="true">${String(i.cod).padStart(2,'0')}</span>`:''}<div class="tx"><h3>${esc(i.name)}</h3>${i.desc?`<p>${esc(i.desc)}</p>`:''}<span class="pr">${money(i.price)}</span></div>${Photo(i,'th')}<div class="ac">${Slot(i)}</div></article>`;
const Lead=i=>`<article class="lead">${Photo(i,'')}<h3>${esc(i.name)}</h3><p>${esc(i.desc||'')}</p><div class="lf"><span class="pr">${money(i.price)}</span>${Slot(i)}</div></article>`;
const Tab=([k,n])=>`<a href="#${k}" data-k="${k}">${n}</a>`;
const Section=([k,n])=>{const l=items.filter(i=>i.cat===k);if(!l.length)return '';return `<section class="sec" id="${k}"><h2>${n}<small>${l.length} itens</small></h2>${l.map(Row).join('')}</section>`};
const Extra=(e,i)=>`<label class="exr"><input type="checkbox" value="${i}"><span>${esc(e.name)}</span><em>+ ${money(e.price)}</em></label>`;
const Stepper=(v,k,q)=>`<span class="stp"><button data-a="-" data-${k}="${v}" aria-label="Menos">${ic('minus')}</button><b>${q}</b><button data-a="+" data-${k}="${v}" aria-label="Mais">${ic('plus')}</button></span>`;
const Line=(l,n)=>{const it=items[l.id],e=xs(l);return `<div class="rl"><div>${esc(it.name)}${e.length?`<small>com ${esc(e.join(', ').toLowerCase())}</small>`:''}${l.note?`<small>${esc(l.note)}</small>`:''}<span class="pr">${money(lp(l)*l.q)}</span></div>${Stepper(n,'n',l.q)}</div>`};

function ctl(id){
const q=qty(id),it=items[id];
if(it.esg)return '<span class="esg">Esgotado</span>';
if(it.pers)return `<button class="ad${q?' has':''}" data-o="${id}" aria-label="Personalizar ${esc(it.name)}">${q||ic('plus')}</button>`;
return q?Stepper(id,'i',q):`<button class="ad" data-a="+" data-i="${id}" aria-label="Adicionar ${esc(it.name)}">${ic('plus')}</button>`;
}
function drawCtl(){document.querySelectorAll('[data-c]').forEach(e=>e.innerHTML=ctl(+e.dataset.c))}
function drawHome(){
const pop=items.filter(i=>i.pop).sort((a,b)=>b.pop-a.pop);
const T=(pop.length?[['pop','Destaques']]:[]).concat(CATS.filter(c=>items.some(i=>i.cat===c[0])));
$('tabs').innerHTML=T.map(Tab).join('')+'<span class="ind" id="ind"></span>';
$('home').innerHTML='<div id="rep"></div>'+(pop.length?`<section class="sec" id="pop"><h2>Destaques</h2>${Lead(pop[0])}${pop.slice(1).map(Row).join('')}</section>`:'')+CATS.map(Section).join('');
drawCtl();
drawRep();
spy();
}
function mark(k){
const t=$('tabs');
t.querySelectorAll('a').forEach(a=>a.classList.toggle('on',a.dataset.k===k));
const a=t.querySelector('a.on');
if(!a)return;
const d=$('ind');d.style.width=a.offsetWidth+'px';d.style.transform=`translateX(${a.offsetLeft}px)`;
t.scrollTo({left:a.offsetLeft-16,behavior:'smooth'});
}
function spy(){
const io=new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting)mark(e.target.id)}),{rootMargin:'-30% 0px -60% 0px'});
document.querySelectorAll('#home section').forEach(s=>io.observe(s));
const fs=document.querySelector('#home section');if(fs)mark(fs.id);
}
function search(v){
const q=norm(v.trim());
$('home').hidden=$('tabs').hidden=!!q;
$('res').hidden=!q;
if(!q)return;
const r=items.filter(i=>norm(i.name+' '+(i.desc||'')).includes(q));
$('res').innerHTML=r.length?`<section class="sec"><h2>Resultados<small>${r.length}</small></h2>${r.map(Row).join('')}</section>`:'<p class="empty">Nenhum item encontrado. Tente outra palavra.</p>';
drawCtl();
}
function drawBar(){
const c=count();
$('bar').classList.toggle('on',c>0);
$('bl').textContent='Ver pedido ('+c+(c===1?' item)':' itens)');
$('sum').textContent=money(total());
$('hc').textContent=c;$('hc').classList.toggle('on',c>0);
}
function bump(){const b=$('bar');b.classList.remove('bump');void b.offsetWidth;b.classList.add('bump')}
function flash(el){if(!el)return;el.classList.add('ok');el.innerHTML=ic('check')}
const show=(id,on)=>$(id).classList.toggle('on',on);
function drawLines(){
$('lines').innerHTML=lines.length?lines.map(Line).join(''):'<p class="empty">Seu pedido está vazio.</p>';
$('sub').textContent=money(total());
$('sg').innerHTML=Sug();
}
function refresh(){
drawCtl();drawBar();drawRep();
if($('sh').classList.contains('on')){drawLines();if(!lines.length)show('sh',false)}
}
function add(id,x,note,q,m=0){
const k=x.join(',');
const f=lines.find(l=>l.id===id&&l.x.join(',')===k&&l.note===note&&(l.m||0)===m);
if(f)f.q+=q;else lines.push({id,x,note,q,m});
bump();
}
function change(n,d){
lines[n].q+=d;
if(lines[n].q<=0)lines.splice(n,1);
refresh();
}
function opState(){
const x=[...document.querySelectorAll('#opl input:checked')].map(e=>+e.value);
const u=items[cur].price+x.reduce((s,i)=>s+ex[i].price,0)+Math.max(0,cm-MAIO.free)*MAIO.price;
$('oq').textContent=cq;
$('om').textContent=cm;
$('opp').textContent=money(u);
$('opb').textContent='Adicionar · '+money(u*cq);
return x;
}
function openOp(id){
cur=id;cq=1;cm=0;
const it=items[id];
$('oph').innerHTML=Photo(it,'ph');
$('opt').textContent=it.name;
$('opd').textContent=it.desc||'';
$('omh').textContent=MAIO.free+' por lanche, sem custo. A partir da '+(MAIO.free+1)+'ª, + '+money(MAIO.price)+' cada.';
$('opl').innerHTML=ex.map(Extra).join('');
$('opn').value='';
opState();
show('op',true);
}
function drawTipo(){
document.querySelectorAll('.opt').forEach(b=>b.classList.toggle('on',b.dataset.t===tipo));
const e=tipo==='Entrega';
$('endbox').hidden=!e;
$('pag').innerHTML=(e?['Pix']:['Pix','Dinheiro','Cartão']).map(x=>`<option>${x}</option>`).join('');
$('info').innerHTML=e?'Entrega por Uber Entrega. Passamos o valor da taxa no WhatsApp e o pagamento é só por Pix.'+(CFG.pix?` Chave Pix: <b>${esc(CFG.pix)}</b><button class="lk cp" data-cp>Copiar</button>`:''):'Retire no balcão. Avisamos pelo WhatsApp quando estiver pronto.';
}
function load(){
try{saved=JSON.parse(localStorage.getItem(KEY))}catch(e){saved=null}
if(saved&&saved.tipo)tipo=saved.tipo;
}
function saveOrder(){
saved={nome:$('nome').value.trim(),end:$('end').value.trim(),tipo,pag:$('pag').value,last:lines.map(l=>({n:items[l.id].name,x:l.x.map(i=>ex[i].name),note:l.note,q:l.q,m:l.m||0}))};
try{localStorage.setItem(KEY,JSON.stringify(saved))}catch(e){}
}
function forget(){
saved=null;
try{localStorage.removeItem(KEY)}catch(e){}
$('nome').value='';$('end').value='';
$('fg').hidden=true;
drawRep();
}
function fill(){
$('fg').hidden=!saved;
if(!saved)return;
if(!$('nome').value)$('nome').value=saved.nome||'';
if(!$('end').value)$('end').value=saved.end||'';
if([...$('pag').options].some(o=>o.value===saved.pag))$('pag').value=saved.pag;
}
function lastLines(){
if(!saved||!saved.last)return [];
return saved.last.map(o=>{
const it=items.find(i=>i.name===o.n);
const x=o.x.map(n=>ex.findIndex(e=>e.name===n));
return it&&!x.some(i=>i<0)?{id:it.id,x,note:o.note||'',q:o.q,m:o.m||0}:null;
}).filter(Boolean);
}
function drawRep(){
const l=lastLines();
$('rep').innerHTML=l.length&&!lines.length?`<div class="rep"><div><b>Pedir de novo?</b><span>${esc(l.map(o=>o.q+'x '+items[o.id].name).join(', '))}</span></div><button class="cta" id="rp">Repetir</button></div>`:'';
}
function merge(){
const o=[];
lines.forEach(l=>{const f=o.find(r=>r.id===l.id&&r.x.join()===l.x.join()&&r.note===l.note&&(r.m||0)===(l.m||0));if(f)f.q+=l.q;else o.push(l)});
lines.length=0;lines.push(...o);
}
function acceptSug(k){
sugS[k]=1;
if(k==='m'){lines.forEach(l=>{if(items[l.id].pers&&!l.m)l.m=MAIO.free});merge()}
else{const it=items.find(i=>i.name===SUG.bebidas);if(it)add(it.id,[],'',1)}
refresh();
}
function Sg(k,t,sub){
return `<div class="sg"><div><b>${t}</b>${sub}</div><button class="ad" data-s="${k}" aria-label="${esc(t)}">${ic('plus')}</button><button class="hb" data-sx="${k}" aria-label="Dispensar sugestão">${ic('x')}</button></div>`;
}
function Sug(){
if(!lines.some(l=>items[l.id].pers))return '';
if(!sugS.m&&lines.some(l=>items[l.id].pers&&!l.m))return Sg('m','Quer maionese caseira?',MAIO.free+' por lanche, sem custo');
const it=items.find(i=>i.name===SUG.bebidas);
if(!sugS.b&&it&&!lines.some(l=>items[l.id].cat==='bebidas'))return Sg('b','Vai uma bebida?',esc(it.name)+' · '+money(it.price));
return '';
}
function Receipt(){
const dt=new Intl.DateTimeFormat('pt-BR',{timeZone:'America/Campo_Grande',dateStyle:'short',timeStyle:'short'}).format(new Date());
const rows=lines.map(l=>{const e=xs(l);return `<div class="r3"><span>${l.q}</span><span>${esc(items[l.id].name)}</span><span>${money(lp(l)*l.q)}</span></div>${e.length?`<div class="r2">+ ${esc(e.join(', '))}</div>`:''}${l.note?`<div class="r2">obs: ${esc(l.note)}</div>`:''}`}).join('');
let x=0,b='';
for(const c of pcode+'RANULFO'+pcode){const n=c.charCodeAt(0);for(let k=0;k<4;k++){const w=((n>>k)&1)+1;if(k%2===0)b+=`<rect x="${x}" width="${w}" height="40"/>`;x+=w+1}}
const ent=tipo==='Entrega';
return `<div class="rcp"><h3>Ranulfo Lanches</h3><p class="c">${esc(CFG.endereco)}</p><hr><p class="kv"><span>Pedido</span><b>#${pcode}</b></p><p class="kv"><span>Data</span><b>${dt}</b></p><p class="kv"><span>Cliente</span><b>${esc($('nome').value.trim())}</b></p><p class="kv"><span>Tipo</span><b>${tipo}</b></p>${ent?`<p class="kv"><span>Endereço</span><b>${esc($('end').value.trim())}</b></p>`:''}<hr><div class="r3 h"><span>Qtd</span><span>Item</span><span>Valor</span></div>${rows}<hr><p class="kv"><span>Itens</span><b>${count()}</b></p><p class="kv t"><span>Subtotal</span><b>${money(total())}</b></p>${ent?'<p class="kv"><span>Taxa Uber</span><b>a informar</b></p>':''}<p class="kv"><span>Pagamento</span><b>${esc($('pag').value)}</b></p><hr><svg class="bc" viewBox="0 0 ${x} 40" preserveAspectRatio="none" aria-hidden="true"><g fill="#111">${b}</g></svg><p class="c">Obrigado pela preferência!</p></div>`;
}
function review(){
if(CFG.pausado){fail(CFG.pausa_msg,'nome');return}
pcode=Date.now().toString(36).slice(-4).toUpperCase();
const m=send();
if(!m)return;
pend=m;
$('rcp').innerHTML=Receipt();
$('cfa').hidden=isOpen();
$('cfa').querySelector('span').textContent=closedMsg();
$('cfs').hidden=true;$('cn').hidden=true;
show('sh',false);show('cf',true);
}
function confirmOrder(){
saveOrder();
const u='https://wa.me/'+WA+'?text='+encodeURIComponent(pend);
window.open(u,'_blank')||(location.href=u);
$('cfs').hidden=false;$('cn').hidden=false;
}
function nextOpen(){
const p=new Intl.DateTimeFormat('en-US',{timeZone:'America/Campo_Grande',weekday:'short',hour:'numeric',minute:'numeric',hour12:false}).formatToParts(new Date());
const g=t=>p.find(x=>x.type===t).value;
const d=['Sun','Mon','Tue','Wed','Thu','Fri','Sat'].indexOf(g('weekday'));
const m=(+g('hour')%24)*60+ +g('minute');
const S=SCH.S;
const N=['domingo','segunda','terça','quarta','quinta','sexta','sábado'];
for(let k=0;k<8;k++){const e=(d+k)%7;if(S[e]!==null&&(k>0||m<S[e]))return (k===0?'hoje':k===1?'amanhã':N[e])+' às '+Math.floor(S[e]/60)+'h'+(S[e]%60?String(S[e]%60).padStart(2,'0'):'')}
return '';
}
const closedMsg=()=>CFG.pausado?CFG.pausa_msg:'Estamos fechados agora. Abrimos '+nextOpen()+'. Seu pedido será visto quando abrirmos.';
function isOpen(){
if(CFG.pausado)return false;
const p=new Intl.DateTimeFormat('en-US',{timeZone:'America/Campo_Grande',weekday:'short',hour:'numeric',minute:'numeric',hour12:false}).formatToParts(new Date());
const g=t=>p.find(x=>x.type===t).value;
const d=['Sun','Mon','Tue','Wed','Thu','Fri','Sat'].indexOf(g('weekday'));
const m=(+g('hour')%24)*60+ +g('minute');
const S=SCH.S;
const E=SCH.E;
const pv=(d+6)%7;
return (S[d]!==null&&m>=S[d]&&m<Math.min(E[d],1440))||(E[pv]>1440&&m<E[pv]-1440);
}
function drawStatus(){
const o=isOpen();
$('stt').classList.toggle('on',o);
$('stx').textContent=CFG.pausado?'Pausado':o?'Aberto':'Fechado';
$('aviso').hidden=o;
$('aviso').querySelector('span').textContent=closedMsg();
}
function fail(t,f){const e=$('er');e.textContent=t;e.hidden=false;$(f).focus()}
function send(){
if(!lines.length)return;
$('er').hidden=true;
const nome=$('nome').value.trim(),end=$('end').value.trim();
if(!nome)return fail('Escreva seu nome.','nome');
if(tipo==='Entrega'&&!end)return fail('Escreva o endereço de entrega.','end');
const l=lines.map(l=>`${l.q}x ${items[l.id].name}`+(xs(l).length?` (+ ${xs(l).join(', ')})`:'')+(l.note?` [${l.note}]`:'')+` - ${money(lp(l)*l.q)}`);
let m=`*Pedido #${pcode} - Ranulfo Lanches*\n\n${l.join('\n')}\n\n*Subtotal:* ${money(total())}\n*Tipo:* ${tipo}`;
if(tipo==='Entrega')m+=` (taxa da Uber Entrega a informar)\n*Endereço:* ${end}`;
m+=`\n*Nome:* ${nome}\n*Pagamento:* ${$('pag').value}`;
const o=$('obs').value.trim();
if(o)m+=`\n*Obs:* ${o}`;
return m;
}
document.addEventListener('click',e=>{
const t=e.target;
const a=t.closest('[data-a]');
if(a){
const d=a.dataset.a==='+'?1:-1;
if(a.dataset.n!==undefined)change(+a.dataset.n,d);
else{
const id=+a.dataset.i;
const n=lines.findIndex(l=>l.id===id&&!l.x.length&&!l.note);
if(n<0){add(id,[],'',1);flash(a);setTimeout(refresh,450)}else change(n,d);
}
}
const o=t.closest('[data-o]');
if(o)openOp(+o.dataset.o);
const oq=t.closest('[data-oq]');
if(oq){cq=Math.max(1,cq+ +oq.dataset.oq);opState()}
const tp=t.closest('[data-t]');
if(tp){tipo=tp.dataset.t;drawTipo()}
if(t.closest('#rp')){lastLines().forEach(l=>add(l.id,l.x,l.note,l.q,l.m));refresh();openCart()}
const sg=t.closest('[data-s]');
if(sg)acceptSug(sg.dataset.s);
const sx=t.closest('[data-sx]');
if(sx){sugS[sx.dataset.sx]=1;drawLines()}
const om=t.closest('[data-om]');
if(om){cm=Math.max(0,Math.min(MAIO.max,cm+ +om.dataset.om));opState()}
const cp=t.closest('[data-cp]');
if(cp){try{navigator.clipboard.writeText(CFG.pix);cp.textContent='Copiado'}catch(x){}}
if(t.closest('[data-close]')||t.classList.contains('ov'))document.querySelectorAll('.ov').forEach(v=>v.classList.remove('on'));
});
$('opl').addEventListener('change',opState);
$('opb').onclick=()=>{add(cur,opState(),$('opn').value.trim(),cq,cm);show('op',false);refresh()};
const openCart=()=>{drawLines();drawTipo();fill();show('sh',true)};
$('open').onclick=openCart;
$('hb').onclick=openCart;
$('send').onclick=review;
$('cok').onclick=confirmOrder;
$('cb').onclick=()=>{show('cf',false);show('sh',true)};
$('cn').onclick=()=>{lines.length=0;sugS.m=sugS.b=0;show('cf',false);refresh()};
$('fg').onclick=forget;
$('ib').onclick=()=>$('inf').classList.toggle('on');
$('go').onclick=()=>{const fs=document.querySelector('#home section');if(fs)fs.scrollIntoView()};
$('q').oninput=e=>search(e.target.value);
window.addEventListener('resize',()=>{const a=$('tabs').querySelector('a.on');if(a)mark(a.dataset.k)});
load();
const bn=CFG.pausado?CFG.pausa_msg:CFG.aviso;
if(bn){$('av').textContent=bn;$('av').hidden=false}
drawStatus();
drawHome();
drawBar();
setInterval(drawStatus,60000);
</script>
</body>
</html>
