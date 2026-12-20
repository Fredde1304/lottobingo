<?php header('Cache-Control: no-cache'); header('Content-Type: text/html; charset=utf-8'); ?>
<!DOCTYPE html>
<html lang="de">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Lotto-Bingo</title>
<link rel="icon" type="image/svg+xml" href="logo.svg?v=3">
<link rel="icon" type="image/png" sizes="192x192" href="icon-192.png?v=3">
<link rel="apple-touch-icon" href="apple-touch-icon.png?v=3">
<link rel="manifest" href="manifest.webmanifest?v=3">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-title" content="Lotto-Bingo">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
<meta name="theme-color" content="#4338CA">
<style>
:root{box-sizing:border-box;padding-top:env(safe-area-inset-top,0px);padding-bottom:env(safe-area-inset-bottom,0px);
--bg:#f6f7f9;--card:#fff;--tx:#1b1f24;--mut:#6a737d;--line:#dde1e6;--acc:#2457d6;--acc-tx:#fff;--ok:#0a5bc4;--bad:#b54a00}
@media (prefers-color-scheme:dark){:root:not([data-theme="light"]){--bg:#14171a;--card:#1e2226;--tx:#e8eaed;--mut:#9aa3ad;--line:#333a41;--acc:#6f95ff;--acc-tx:#0b1220;--ok:#7cb6ff;--bad:#ffa45c}}
:root[data-theme="dark"]{--bg:#14171a;--card:#1e2226;--tx:#e8eaed;--mut:#9aa3ad;--line:#333a41;--acc:#6f95ff;--acc-tx:#0b1220;--ok:#7cb6ff;--bad:#ffa45c}
html{scroll-padding-top:env(safe-area-inset-top,0px)}
*,*::before,*::after{box-sizing:inherit}
body{margin:0;background:var(--bg);color:var(--tx);font:16px/1.45 system-ui,-apple-system,"Segoe UI",sans-serif}
main{max-width:680px;margin:0 auto;padding:16px}
h1{font-size:1.4rem;margin:0 0 4px}h2{font-size:1.05rem;margin:0 0 10px}
.brand{display:flex;align-items:center;gap:12px;margin:0 0 6px}.brand img{width:52px;height:52px;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,.18)}.brand h1{margin:0}
.sub{color:var(--mut);margin:0 0 16px}
.card{background:var(--card);border:1px solid var(--line);border-radius:12px;padding:14px;margin-bottom:14px}
button,select,input{font:inherit;color:inherit}
button{background:var(--acc);color:var(--acc-tx);border:0;border-radius:8px;padding:9px 14px;cursor:pointer}
button.sec{background:transparent;color:var(--tx);border:1px solid var(--line)}
button.del{background:transparent;color:var(--bad);border:1px solid var(--line);padding:5px 10px}
button:disabled{opacity:.45;cursor:not-allowed}
select,input[type=text]{background:var(--bg);border:1px solid var(--line);border-radius:8px;padding:9px;width:100%}
.row{display:flex;gap:8px;flex-wrap:wrap;align-items:center}.row>input{flex:1;min-width:140px;width:auto}
.grid{display:grid;grid-template-columns:repeat(7,1fr);gap:5px;margin:10px 0}
.grid button{background:var(--bg);color:var(--tx);border:1px solid var(--line);padding:8px 0}
.grid button.on{background:var(--acc);color:var(--acc-tx);border-color:var(--acc)}
.nums{display:flex;gap:3px;flex-wrap:nowrap;max-width:360px}
.grid div{background:var(--bg);color:var(--tx);border:1px solid var(--line);border-radius:8px;padding:8px 0;text-align:center}
.grid div.on{background:var(--acc);color:var(--acc-tx);border-color:var(--acc)}
@media (prefers-color-scheme:dark){:root:not([data-theme="light"]) .nums b{background:#000;color:#fff;border-color:#6b7380}}:root[data-theme="dark"] .nums b{background:#000;color:#fff;border-color:#6b7380}
.nums b.hit{background:#0b63ce;color:#fff;border-color:#08408a;box-shadow:inset 0 0 0 1px #fff}
.nums b.miss{background:#fff;color:#000;border-color:#8a939c}
@media (prefers-color-scheme:dark){:root:not([data-theme="light"]) .nums b.miss{background:#000;color:#fff;border-color:#6b7380}}
:root[data-theme="dark"] .nums b.miss{background:#000;color:#fff;border-color:#6b7380}
@media (prefers-color-scheme:dark){:root:not([data-theme="light"]) .nums b.hit{background:#1f78ff;color:#fff;border-color:#9cc6ff;box-shadow:none}}
:root[data-theme="dark"] .nums b.hit{background:#1f78ff;color:#fff;border-color:#9cc6ff;box-shadow:none}
.pl.bingo{animation:bingo 1s ease-in-out infinite;border-radius:10px;padding-left:8px;padding-right:8px}
@keyframes bingo{0%,100%{background:transparent;box-shadow:none}50%{background:#d6e6ff;box-shadow:0 0 0 2px #0b63ce}}
@media (prefers-color-scheme:dark){:root:not([data-theme="light"]) .pl.bingo{animation-name:bingod}}
:root[data-theme="dark"] .pl.bingo{animation-name:bingod}
@keyframes bingod{0%,100%{background:transparent;box-shadow:none}50%{background:#16305a;box-shadow:0 0 0 2px #7cb6ff}}
@media (prefers-reduced-motion:reduce){.pl.bingo{animation:none;background:#d6e6ff}}
.nums b{background:#fff;color:#000;border:1px solid #8a939c;border-radius:999px;flex:1 1 0;min-width:1.55rem;max-width:2.3rem;text-align:center;padding:2px 0;font-size:.88rem;font-weight:700;line-height:1.35}
.pl{display:flex;justify-content:space-between;gap:8px;align-items:center;padding:9px 0;border-top:1px solid var(--line)}
.pl:first-of-type{border-top:0}
.in{color:var(--ok);font-weight:600}.out{color:var(--mut)}.pend{color:var(--mut)}
.top{display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:14px}
.err{color:var(--bad);margin:8px 0 0}
input[type=password],input[type=datetime-local],input[type=date]{background:var(--bg);border:1px solid var(--line);border-radius:8px;padding:9px}
.msg{color:var(--mut);font-size:.9rem}
.pt{width:100%;border-collapse:collapse;font-size:.88rem}.pt th,.pt td{padding:6px 3px;border-top:1px solid var(--line);text-align:right;white-space:nowrap}.pt td:first-child,.pt th:first-child{width:1.6rem;text-align:center;padding:6px 0}.pt td:nth-child(2){max-width:7rem;overflow:hidden;text-overflow:ellipsis}.pt th:nth-child(2),.pt td:nth-child(2){text-align:left;white-space:normal}.pt th{color:var(--mut);font-weight:600;border-top:0;font-size:.85rem}
.pt tr.me td{font-weight:700}.hl{color:var(--ok);font-weight:700;margin-left:6px}
.prow{display:flex;align-items:center;gap:10px;padding:10px 0;border-top:1px solid var(--line)}.pn{flex:1 1 auto;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}.ps{flex:0 0 auto;font-size:.85rem;text-align:right}
.badge{display:inline-block;font-size:.72rem;font-weight:700;padding:1px 7px;border-radius:999px;background:var(--acc);color:var(--acc-tx);vertical-align:1px}
button.pen{background:transparent;color:var(--tx);border:1px solid var(--line);border-radius:999px;width:36px;height:36px;padding:0;font-size:1.05rem;flex:0 0 auto}
.admsw{display:inline-flex;align-items:center;gap:5px;margin-left:10px;padding:3px 10px;border:1px solid var(--line);border-radius:999px;background:var(--card);color:var(--tx);font-size:.85rem;font-weight:600;cursor:pointer;vertical-align:middle}.admsw input{width:17px;height:17px;margin:0}
main input[type=text],main input[type=password]{font-size:16px}
@media (max-width:440px){.drow{grid-template-columns:1.9rem auto minmax(0,1fr) auto !important}.drow .dd{padding-left:10px !important;width:auto !important;font-size:.88rem}.drow .nums{margin-left:10px !important}button.trash{padding:4px !important}}
.sdot{display:inline-block;width:10px;height:10px;border-radius:50%;margin-right:7px;vertical-align:1px;box-sizing:border-box}
.sdot.on{background:#16a34a;box-shadow:0 0 0 3px rgba(22,163,74,.22)}.sdot.off{background:#dc2626;box-shadow:0 0 0 3px rgba(220,38,38,.2)}
body.loginview .brand,body.loginview #sub{display:none}
body.loginview{background:
  radial-gradient(1100px 600px at 10% -10%,rgba(99,102,241,.28),transparent 60%),
  radial-gradient(900px 600px at 110% 20%,rgba(6,182,212,.22),transparent 60%),
  radial-gradient(800px 500px at 50% 120%,rgba(67,56,202,.18),transparent 60%),
  linear-gradient(180deg,#f7f8ff 0%,#eef3fb 100%);background-attachment:fixed;min-height:100vh}
@media (prefers-color-scheme:dark){:root:not([data-theme="light"]) body.loginview{background:
  radial-gradient(1100px 600px at 10% -10%,rgba(99,102,241,.35),transparent 60%),
  radial-gradient(900px 600px at 110% 20%,rgba(6,182,212,.22),transparent 60%),
  radial-gradient(800px 500px at 50% 120%,rgba(67,56,202,.30),transparent 60%),
  linear-gradient(180deg,#0f1222 0%,#0b0f19 100%);background-attachment:fixed}}
body.loginview::before,body.loginview::after{content:"";position:fixed;border-radius:50%;pointer-events:none;z-index:0}
body.loginview::before{width:220px;height:220px;left:-70px;bottom:8%;background:radial-gradient(circle at 35% 35%,#fde68a,#f59e0b);opacity:.18;filter:blur(2px)}
body.loginview::after{width:140px;height:140px;right:-40px;top:12%;background:radial-gradient(circle at 35% 35%,#a5f3fc,#06b6d4);opacity:.22;filter:blur(2px)}
body.loginview main{position:relative;z-index:1}
.login .lcard{background:rgba(255,255,255,.65);border:1px solid rgba(255,255,255,.8);border-radius:22px;padding:22px;box-shadow:0 20px 50px rgba(30,41,90,.12);-webkit-backdrop-filter:blur(14px);backdrop-filter:blur(14px)}
@media (prefers-color-scheme:dark){:root:not([data-theme="light"]) .login .lcard{background:rgba(30,34,48,.6);border-color:rgba(255,255,255,.08);box-shadow:0 20px 50px rgba(0,0,0,.4)}}
.login{min-height:calc(100vh - 60px);min-height:calc(100dvh - 60px);display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;padding:24px 0}
.llogo{width:132px;height:132px;border-radius:30px;box-shadow:0 14px 34px rgba(67,56,202,.35);margin-bottom:22px}
.ltitle{font-size:2.1rem;font-weight:800;margin:0;letter-spacing:-.02em}.lsub{color:var(--mut);margin:4px 0 30px;font-weight:600}
.login .lcard{width:100%;max-width:340px;display:flex;flex-direction:column;gap:12px}
.login .lcard input{width:100%;padding:15px 16px;border-radius:14px;border:1px solid var(--line);background:var(--card);color:var(--tx);font-size:16px;box-shadow:0 1px 2px rgba(0,0,0,.04)}
.login .lcard input:focus{outline:none;border-color:var(--acc);box-shadow:0 0 0 3px rgba(36,87,214,.18)}
.login .lbtn{width:100%;padding:15px;border-radius:14px;font-size:1.05rem;font-weight:700;background:linear-gradient(135deg,#4338CA,#06B6D4);color:#fff;margin-top:4px;box-shadow:0 8px 20px rgba(67,56,202,.3)}
.lerr{color:var(--bad);margin:0;font-size:.92rem}
.tabs{display:flex;gap:6px;flex-wrap:nowrap;overflow-x:auto;-webkit-overflow-scrolling:touch;scrollbar-width:none;margin:0 -2px 14px;padding:6px 2px;position:sticky;top:0;z-index:20;background:var(--bg)}
.tabs::-webkit-scrollbar{display:none}.tabs button{flex:0 0 auto;border-radius:999px;padding:8px 15px;font-weight:600;white-space:nowrap}
.tabs.sub{position:static;margin-top:-6px}
.admbar{display:flex;align-items:center;gap:6px;margin:-6px 0 14px;padding:6px 8px;border:1px dashed #b7791f;border-radius:14px;background:rgba(245,158,11,.08)}
.admlab{font-size:.8rem;font-weight:700;color:#b7791f;margin-right:4px;white-space:nowrap}
.admbar button{border-radius:999px;padding:6px 14px;font-size:.92rem;font-weight:600;background:transparent;color:var(--tx);border:1px solid #d6a756}
.admbar button:not(.sec){background:#b7791f;border-color:#b7791f;color:#fff}
@media (prefers-color-scheme:dark){:root:not([data-theme="light"]) .admbar{border-color:#e0a84a;background:rgba(245,158,11,.10)}:root:not([data-theme="light"]) .admlab{color:#f2c46d}:root:not([data-theme="light"]) .admbar button:not(.sec){background:#d99a2b;border-color:#d99a2b;color:#1b1200}}.tabs.sub button{padding:6px 13px;font-size:.92rem}
.stickybar{position:sticky;bottom:0;z-index:10;background:var(--card);padding:10px 0 calc(10px + env(safe-area-inset-bottom,0px));margin-top:6px;border-top:1px solid var(--line)}
.seg{display:flex;background:var(--bg);border:1px solid var(--line);border-radius:12px;padding:3px;gap:3px;margin:2px 0 8px}
.seg button{flex:1 1 0;background:transparent;color:var(--tx);border-radius:9px;padding:8px 4px;font-size:.86rem;font-weight:600;white-space:nowrap}.seg button.on{background:var(--acc);color:var(--acc-tx)}.seg button:disabled{opacity:.45;cursor:not-allowed}.seg button.on:disabled{opacity:1}
.sh{font-size:.95rem;margin:18px 0 8px}
.ob{display:grid;grid-template-columns:1fr 1fr;gap:8px}.ob>div{background:var(--bg);border-radius:10px;padding:10px}.ob h4{margin:0 0 6px;font-size:.8rem;color:var(--mut);font-weight:600}
.ob .it{display:flex;justify-content:space-between;gap:6px;font-weight:600;padding:3px 0;font-size:.92rem}
.addpay{display:grid;grid-template-columns:1fr auto 1fr;gap:8px;align-items:center}.addpay .arr{font-size:1.2rem;color:var(--mut)}
.tr.mine{background:var(--bg);border-radius:8px;padding-left:8px;padding-right:8px}
.rel{display:flex;justify-content:space-between;align-items:center;gap:10px;margin-top:16px;padding:10px 12px;border-radius:10px;background:var(--bg);border:1px dashed var(--line)}.rel.on{border-style:solid}
.modal{position:fixed;inset:0;z-index:40;background:rgba(10,14,30,.5);-webkit-backdrop-filter:blur(3px);backdrop-filter:blur(3px);display:flex;align-items:flex-start;justify-content:center;padding:calc(env(safe-area-inset-top,0px) + 18px) 10px 18px;overflow-y:auto}.modal.anim{animation:mfade .15s ease-out}
.mbox{position:relative;width:100%;max-width:480px}.modal.anim .mbox{animation:mpop .18s ease-out}.mbox .card{margin:0;box-shadow:0 20px 50px rgba(0,0,0,.3)}.mbox .card h2{padding-right:40px}
.mclose{position:absolute;top:10px;right:10px;z-index:2;width:34px;height:34px;padding:0;border-radius:999px;background:var(--bg);color:var(--tx);border:1px solid var(--line);font-size:1rem}
@keyframes mfade{from{opacity:0}to{opacity:1}}@keyframes mpop{from{transform:translateY(10px) scale(.98);opacity:0}to{transform:none;opacity:1}}
body.modalopen{overflow:hidden}
.srcb{display:block;font-size:.68rem;font-weight:600;line-height:1.2;margin-top:2px;white-space:nowrap}.srcb.ok{color:var(--ok)}.srcb.warn{color:var(--bad)}.srcb.none{color:var(--mut);font-weight:500}
.rldraws{margin:8px 0 4px}.rldraws .drow{margin-bottom:6px}
.admbox.tight{padding:4px 2px;margin:0 -10px}.aped.ins{width:1.45rem !important;height:1.45rem !important;font-size:.95rem !important;border-radius:6px !important;border-width:1.5px !important;margin-right:5px;vertical-align:middle}td.nm .aped.ins{display:flex;margin:0 0 2px}
button.aped{all:unset;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;width:2rem;height:2rem;border-radius:8px;border:2px dashed #d6a756;background:rgba(245,158,11,.08);color:#b7791f;font-size:1.35rem;line-height:1;flex:none;box-sizing:border-box;-webkit-tap-highlight-color:transparent}button.aped:active{background:rgba(245,158,11,.2)}
.ddbtn{all:unset;cursor:pointer;display:block;font:inherit;color:inherit;text-align:left;-webkit-tap-highlight-color:transparent}.ddbtn:active{opacity:.6}
.drow.pend .pinfo{font-size:.9rem;line-height:1.3}
button.rbtn{width:40px;height:40px;padding:0;border-radius:999px;background:var(--acc);color:var(--acc-tx);display:inline-flex;align-items:center;justify-content:center;margin-left:6px;box-shadow:0 4px 12px rgba(36,87,214,.3)}
button.rbtn.spin svg{animation:spin .8s linear infinite}button.rbtn:disabled{opacity:.8}
.chk{font-size:.85rem;font-weight:600}.pst{display:inline-block;font-size:.78rem;margin-top:2px}.chk.run{color:var(--acc)}.chk.ok{color:var(--ok)}
.drow.pend.flash{animation:pflash 1.2s ease-out}@keyframes pflash{0%{box-shadow:0 0 0 0 rgba(36,87,214,.5)}100%{box-shadow:0 0 0 12px rgba(36,87,214,0)}}.aodr .drow{grid-template-columns:2rem minmax(0,1fr) auto !important;row-gap:4px}.aodr .drow .dn{grid-row:1/3;font-size:1.1rem}.aodr .drow .dd{grid-column:2;grid-row:1;padding-left:2px !important;width:auto !important}.aodr .drow .nums{grid-column:2;grid-row:2;margin-left:2px !important;flex-wrap:nowrap}.aodr .drow .trash{grid-column:3;grid-row:1/3}
.rl .pl{flex-wrap:wrap}
.drow.pend .dn{opacity:.55}.drow.pend{background:repeating-linear-gradient(135deg,transparent 0 8px,rgba(36,87,214,.05) 8px 16px);border-radius:8px}
.ovt tr.g1 td,.pt tr.g1 td{background:#f3d56b;color:#3b2a00}
.ovt tr.g2 td,.pt tr.g2 td{background:#d5dbe1;color:#1f2937}
@media (prefers-color-scheme:dark){:root:not([data-theme="light"]) .ovt tr.g1 td,:root:not([data-theme="light"]) .pt tr.g1 td{background:#8a6a12;color:#fff}:root:not([data-theme="light"]) .ovt tr.g2 td,:root:not([data-theme="light"]) .pt tr.g2 td{background:#4b5563;color:#fff}}
.ovt tr.bingo td{animation:none !important}
.archbar{display:flex;align-items:center;gap:12px;margin:0 0 12px;padding:12px 14px;border-radius:14px;background:#4b5563;color:#fff;box-shadow:0 6px 18px rgba(0,0,0,.15)}
.archbar .ai{font-size:1.6rem;line-height:1}.archbar .at{flex:1;line-height:1.3}.archbar .at span{opacity:.85;font-size:.9rem}
.archbar button{background:#fff;color:#1f2937;font-weight:700;border-radius:999px;padding:8px 12px;white-space:nowrap}
.archchip{flex:0 0 auto;align-self:center;font-size:.8rem;font-weight:700;color:#fff;background:#6b7280;border-radius:999px;padding:5px 10px}
body.archview{background:#eceef1}
@media (prefers-color-scheme:dark){:root:not([data-theme="light"]) body.archview{background:#1b1e22}}
body.archview .tabs{background:transparent;-webkit-backdrop-filter:blur(6px);backdrop-filter:blur(6px)}
button.logout{padding:7px 12px;font-size:.88rem;border-radius:999px}.hello{font-size:1.05rem}
.card.rejoin{border-color:var(--acc);border-width:2px}
.tl{margin-top:14px;padding:12px 12px 8px;border-radius:12px;background:var(--bg)}
.tlh{display:flex;justify-content:space-between;align-items:baseline;gap:8px;margin-bottom:6px}.tlh b{font-size:.9rem;text-align:right}
.tl input[type=range]{-webkit-appearance:none;appearance:none;width:100%;height:48px;margin:0;background:transparent;touch-action:none;cursor:pointer;--p:100%}
.tl input[type=range]::-webkit-slider-runnable-track{height:10px;border-radius:999px;background:linear-gradient(90deg,var(--acc) 0 var(--p),var(--line) var(--p) 100%)}
.tl input[type=range]::-webkit-slider-thumb{-webkit-appearance:none;width:34px;height:34px;margin-top:-12px;border-radius:50%;background:var(--acc);border:4px solid #fff;box-shadow:0 3px 10px rgba(0,0,0,.3)}
.tl input[type=range]::-moz-range-track{height:10px;border-radius:999px;background:var(--line)}
.tl input[type=range]::-moz-range-progress{height:10px;border-radius:999px;background:var(--acc)}
.tl input[type=range]::-moz-range-thumb{width:28px;height:28px;border-radius:50%;background:var(--acc);border:4px solid #fff;box-shadow:0 3px 10px rgba(0,0,0,.3)}
.tlt{display:flex;justify-content:space-between;font-size:.75rem;color:var(--mut)}
button.rndbtn{border-radius:999px;padding:7px 14px;font-weight:600}
#hdrR{position:relative}
button.hamb{width:42px;height:42px;padding:0;border-radius:12px;background:var(--card);border:1px solid var(--line);display:inline-flex;flex-direction:column;align-items:center;justify-content:center;gap:4px;box-shadow:var(--sh) !important}
button.hamb.hasnew{position:relative}button.hamb.hasnew::after{content:"";position:absolute;top:6px;right:6px;width:9px;height:9px;border-radius:50%;background:#e0322b;border:2px solid var(--card)}
.newdot{display:inline-block;margin-left:6px;font-size:.66rem;font-weight:800;color:#fff;background:#e0322b;border-radius:999px;padding:1px 7px;vertical-align:1px}
.famenew .fnl{padding:4px 0;font-size:.92rem}
button.hamb span{display:block;width:18px;height:2px;border-radius:2px;background:var(--tx);transition:transform .2s,opacity .2s}
button.hamb.on span:nth-child(1){transform:translateY(6px) rotate(45deg)}button.hamb.on span:nth-child(2){opacity:0}button.hamb.on span:nth-child(3){transform:translateY(-6px) rotate(-45deg)}
.menu{position:absolute;left:0;top:50px;z-index:45;min-width:190px;background:var(--card);border:1px solid var(--line);border-radius:14px;box-shadow:0 14px 34px rgba(16,24,40,.18);padding:6px;display:flex;flex-direction:column;gap:2px;animation:mpop .15s ease-out}
.menu button{background:transparent !important;color:var(--tx);text-align:left;border-radius:10px;padding:11px 12px;box-shadow:none !important;font-weight:600}
.menu button:hover{background:var(--bg) !important}
.hsub{color:var(--mut);font-weight:500}
.sitbadge{margin-top:8px;padding:10px 12px;border-radius:12px;background:#fff4e0;color:#7a4300;border:2px solid #f0a33a;font-weight:700}
@media (prefers-color-scheme:dark){:root:not([data-theme="light"]) .sitbadge{background:#3a2a10;color:#ffd08a;border-color:#d98a1e}}
.pghead{display:flex;align-items:center;gap:12px;margin:4px 0 16px}.pghead h1{font-size:1.4rem;margin:0}
.rselw{display:inline-flex;align-items:center;gap:8px;max-width:100%;vertical-align:middle}
.rsell{font-size:.78rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--mut)}
#rsel{-webkit-appearance:none;appearance:none;width:auto;max-width:100%;padding:9px 40px 9px 14px;border:2px solid var(--acc);border-radius:12px;background:var(--card) url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24'><path fill='none' stroke='%234338ca' stroke-width='3' stroke-linecap='round' stroke-linejoin='round' d='M6 9l6 6 6-6'/></svg>") no-repeat right 12px center/14px;font-weight:700;color:var(--tx);cursor:pointer;box-shadow:0 2px 8px rgba(67,56,202,.15)}
#rsel:focus{outline:none;box-shadow:0 0 0 3px rgba(67,56,202,.2)}
@media (prefers-color-scheme:dark){:root:not([data-theme="light"]) #rsel{background-image:url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24'><path fill='none' stroke='%238b8fff' stroke-width='3' stroke-linecap='round' stroke-linejoin='round' d='M6 9l6 6 6-6'/></svg>")}}
.drawer-bg{position:fixed;inset:0;z-index:60;background:rgba(10,14,30,.45);-webkit-backdrop-filter:blur(2px);backdrop-filter:blur(2px)}
.drawer{position:fixed;top:0;left:0;bottom:0;z-index:61;width:min(300px,84vw);background:var(--card);box-shadow:8px 0 30px rgba(0,0,0,.25);padding:calc(env(safe-area-inset-top,0px) + 14px) 12px calc(env(safe-area-inset-bottom,0px) + 14px);display:flex;flex-direction:column;gap:4px;overflow-y:auto}
.drawer-bg.anim{animation:mfade .2s ease-out}.drawer.anim{animation:dslide .22s ease-out}
@keyframes dslide{from{transform:translateX(-100%)}to{transform:none}}
.dhead{display:flex;align-items:center;gap:10px;padding:4px 4px 14px;margin-bottom:6px;border-bottom:1px solid var(--line)}.dhead img{border-radius:10px}.dhead div{flex:1;line-height:1.25}
button.dclose{width:36px;height:36px;padding:0;border-radius:999px;background:var(--bg) !important;color:var(--tx);border:1px solid var(--line);box-shadow:none !important}
button.ditem{display:flex !important;align-items:center}
.ict{display:inline-flex;align-items:center;justify-content:center;flex:0 0 auto;width:34px;height:34px;border-radius:10px;margin-right:12px;background:rgba(var(--icc),.14);color:rgb(var(--icc))}
.ict .ic{width:20px;height:20px;stroke-width:2.2}
.dadmh .ict{width:auto;height:auto;background:none;margin-right:6px;color:inherit}.dadmh .ic{width:14px;height:14px}
.ic-home{--icc:79,110,200}.ic-arch{--icc:176,130,60}.ic-nums{--icc:40,150,140}.ic-user{--icc:130,100,190}.ic-bell{--icc:200,95,110}
.ic-users{--icc:176,130,60}.ic-rounds{--icc:176,130,60}.ic-money{--icc:176,130,60}.ic-logout{--icc:120,128,140}.ic-badge{--icc:212,150,30}.ic-chart{--icc:176,130,60}
.bil{width:100%;border-collapse:collapse;font-size:.82rem;table-layout:auto}.bil th{font-size:.72rem;text-transform:uppercase;letter-spacing:.04em;color:var(--mut);text-align:right;padding:6px 4px;border-bottom:1px solid var(--line)}.bil th:nth-child(2){text-align:left}
.bil td{padding:8px 4px;border-bottom:1px solid var(--line);text-align:right;white-space:nowrap}.bil td.nm{text-align:left;font-weight:700;white-space:normal}.bil td.rk{color:var(--mut);width:1.6rem;text-align:left}
.bil td.bnet{font-weight:800;font-size:.95rem}.bil td.bnet.pos{color:var(--ok)}.bil td.bnet.neg{color:var(--bad)}.bil tr.mine td.nm{color:var(--acc)}
.bilsum{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin-bottom:6px}.bilsum div{background:var(--bg);border-radius:12px;padding:10px;text-align:center}.bilsum span{display:block;font-size:.72rem;color:var(--mut);text-transform:uppercase;letter-spacing:.04em}.bilsum b{font-size:1.05rem}
.bild summary{cursor:pointer;color:var(--acc);font-weight:600;font-size:.85rem;margin-top:10px}.bild table{margin-top:6px}
.bdg-hero{display:flex;align-items:center;gap:14px;background:linear-gradient(135deg,rgba(246,196,69,.18),rgba(212,135,15,.06))}
.bdg-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(148px,1fr));gap:12px}
.bdg{background:var(--bg);border:1px solid var(--line);border-radius:16px;padding:12px 10px 14px;text-align:center;display:flex;flex-direction:column;align-items:center;gap:4px}
.bdg.mine{border-color:#e0a82e;box-shadow:0 0 0 2px rgba(224,168,46,.35)}
.bdg .medal-svg{filter:drop-shadow(0 3px 6px rgba(0,0,0,.18));margin-bottom:2px}
.bdg-t{font-weight:800;font-size:.95rem}.bdg-w{font-weight:700;color:var(--acc);font-size:.92rem;line-height:1.25}
.bdg-d{font-size:.8rem;color:var(--mut);line-height:1.3}.bdg-me{margin-top:4px;font-size:.75rem;font-weight:800;color:#b7790f}
@media (prefers-color-scheme:dark){:root:not([data-theme="light"]) .ict{background:rgba(var(--icc),.2);color:rgba(var(--icc),1);filter:brightness(1.35)}}
button.ditem{display:block;width:100%;text-align:left;background:transparent !important;color:var(--tx);border-radius:12px;padding:13px 14px;font-weight:650;font-size:1rem;box-shadow:none !important}
button.ditem.on{background:var(--bg) !important;color:var(--acc)}
.dsep{height:1px;background:var(--line);margin:8px 4px}
body.drawopen{overflow:hidden}
.dadmin{margin-top:10px;padding:8px;border-radius:14px;background:rgba(245,158,11,.12);border:1px solid rgba(180,120,20,.35)}
.dadmh{font-size:.78rem;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:#a16207;padding:4px 8px 6px}
button.ditem.adm.on{background:#b7791f !important;color:#fff}
.dsw{display:flex;flex-wrap:wrap;align-items:center;gap:8px;padding:10px 10px 4px;font-weight:650;font-size:.92rem;cursor:pointer}.dsw input{width:20px;height:20px;margin:0}.dsw .msg{flex-basis:100%;margin-left:28px;font-size:.78rem;font-weight:500}
.admhead{margin:-4px 0 12px;padding:10px 14px;border-radius:12px;background:rgba(245,158,11,.14);border:1px solid rgba(180,120,20,.35);color:#8a5a00;font-weight:800;font-size:1.35rem;letter-spacing:-.01em}
@media (prefers-color-scheme:dark){:root:not([data-theme="light"]) .dadmh{color:#f2c46d}:root:not([data-theme="light"]) .admhead{color:#f2c46d}}
.pbig{display:flex;flex-direction:column;align-items:center;gap:4px;padding:18px 12px;border-radius:14px;border:2px solid var(--line);background:var(--bg);text-align:center}
.pbig .pico{font-size:2.6rem;line-height:1}.pbig .ptxt{font-size:1.2rem;font-weight:800}.pbig .psub{font-size:.85rem;color:var(--mut)}
.pbig.on{border-color:#16a34a;background:rgba(22,163,74,.12)}.pbig.on .ptxt{color:#16a34a}.pbig.off .pico{opacity:.6}
button.pbtn{display:block;width:100%;margin-top:14px;padding:16px;font-size:1.15rem;font-weight:800;border-radius:14px}
.pstat{display:inline-flex;align-items:center;justify-content:center;width:20px;height:20px;border-radius:50%;font-size:.72rem;font-weight:800;margin-left:6px;vertical-align:middle}.pstat.on{background:#16a34a;color:#fff}.pstat.off{background:var(--line);color:var(--mut)}
.rlg{font-size:.74rem;font-weight:700;color:var(--mut);text-transform:uppercase;letter-spacing:.05em;margin:4px 0 6px}
.rl{background:var(--bg);border:1px solid var(--line);border-radius:12px;padding:10px 12px;margin-bottom:8px}
.rlh{display:flex;align-items:center;justify-content:space-between;gap:8px}.rlh b{font-size:1rem}
.rlm{font-size:.82rem;color:var(--mut);margin-top:2px}
.rla{display:flex;flex-wrap:wrap;gap:6px;margin-top:8px}.rla button.sm{padding:6px 10px;font-size:.84rem;border-radius:9px}
.rlg+.rl{margin-top:0}.rl+.rlg{margin-top:14px}
.card.newrow{padding:10px 12px}
.nrwarn{background:rgba(245,158,11,.14);border:1px solid rgba(180,120,20,.4);border-radius:10px;padding:9px 12px;margin:0 0 12px;font-size:.9rem}
.zr{display:flex;align-items:center;gap:10px;padding:8px 4px;border-top:1px solid var(--line)}
.zrm{flex:1;min-width:0;display:flex;flex-direction:column;gap:1px}.zrn{font-weight:600;overflow-wrap:anywhere}.zrs{font-size:.74rem;color:var(--mut)}
.zr .amt{white-space:nowrap;font-variant-numeric:tabular-nums}.zr.done .zrn,.zr.done .amt{color:var(--mut);font-weight:500}.zr.mine .zrn{color:var(--acc)}
.zchk{display:inline-flex;flex:0 0 auto}.zchk input{-webkit-appearance:none;appearance:none;width:26px;height:26px;margin:0;border:2px solid var(--line);border-radius:50%;background:var(--card);display:grid;place-content:center;cursor:pointer}
.zchk input:checked{background:#16a34a;border-color:#16a34a}.zchk input:checked::after{content:"✓";color:#fff;font-weight:800;font-size:.85rem;line-height:1}
.zlh{font-size:.74rem;font-weight:700;color:var(--mut);text-transform:uppercase;letter-spacing:.05em;margin:6px 0 2px}
.zpaid{margin-top:8px}.zpaid summary{cursor:pointer;font-size:.74rem;font-weight:700;color:var(--mut);text-transform:uppercase;letter-spacing:.05em;padding:6px 0}
.admbox{margin-top:12px;border:2px dashed #d6a756;border-radius:12px;padding:12px;background:linear-gradient(180deg,rgba(245,158,11,.07),rgba(245,158,11,.02))}
.admbox .aotag{margin:0 0 10px}.admbox button[data-act="lottosug"]{border:1px solid #d6a756}
button.admtrash{color:#b7791f !important}
@media (prefers-color-scheme:dark){:root:not([data-theme="light"]) .admbox{border-color:#a8792a}:root:not([data-theme="light"]) button.admtrash{color:#f2c46d !important}}
.abrhead{position:sticky;top:0;z-index:15;padding:10px 12px;box-shadow:0 6px 16px rgba(0,0,0,.12)}
.abrnav{display:flex;align-items:center;gap:10px}.abrarr{flex:0 0 auto;width:42px;height:42px;padding:0;font-size:1.5rem;line-height:1;border-radius:12px}
.abrt{flex:1;min-width:0;text-align:center;display:flex;flex-direction:column;align-items:center;gap:2px}.abrt b{font-size:1.12rem;line-height:1.25}
.abrchips{display:flex;gap:6px;flex-wrap:wrap;justify-content:center;margin-top:3px}
.abrst{font-size:.74rem;font-weight:700;border-radius:999px;padding:2px 9px;border:1px solid var(--line)}.abrst.live{color:#0a7a3e;border-color:rgba(10,122,62,.35);background:rgba(10,122,62,.1)}.abrst.done{color:var(--mut)}.abrst.rel{color:var(--ok)}.abrst.hid{color:#8a5a00;background:rgba(245,158,11,.14);border-color:rgba(180,120,20,.3)}
.card.abrhead.hlive,.card.abrhead.hdone{color:#fff !important;border:2px solid transparent !important}.card.abrhead.hlive{background:#2f6b4a !important;border-color:#265a3d !important}.card.abrhead.hdone{background:#8b2f2f !important;border-color:#742626 !important}
.abrhead.hlive .rsell,.abrhead.hdone .rsell,.abrhead.hlive .msg,.abrhead.hdone .msg,.abrhead.hlive b,.abrhead.hdone b{color:#fff !important}
.abrhead.hlive .abrst,.abrhead.hdone .abrst{color:#fff !important;background:rgba(255,255,255,.18) !important;border-color:rgba(255,255,255,.45) !important}
.abrhead.hlive .abrarr,.abrhead.hdone .abrarr{background:rgba(255,255,255,.2) !important;color:#fff !important;border-color:rgba(255,255,255,.5) !important}.abrhead.hlive .abrarr:disabled,.abrhead.hdone .abrarr:disabled{opacity:.4}
.abrhead.hlive .abrpick,.abrhead.hdone .abrpick{border-top-color:rgba(255,255,255,.35)}.abrhead.hlive select,.abrhead.hdone select{background:#fff;color:#1b1f24;border-color:#fff}
.abre{display:flex;align-items:center;justify-content:space-between;gap:4px}.abre b{white-space:nowrap}.abre button.pen{width:28px;height:28px;font-size:.85rem}
.abrpick{display:flex;align-items:center;gap:8px;margin-top:10px;padding-top:10px;border-top:1px solid var(--line)}.abrpick select{flex:1;min-width:0}
.abrstats{display:grid;grid-template-columns:repeat(3,1fr);gap:8px}.abrsv{background:var(--bg);border:1px solid var(--line);border-radius:10px;padding:8px 10px;display:flex;flex-direction:column;gap:2px}.abrsv span{font-size:.74rem;color:var(--mut);font-weight:600}.abrsv b{font-size:1.05rem}.abrsv.main{grid-column:1/-1}.abrsv.main .big{font-size:1.9rem;margin:0}
.abrbil{margin-top:10px}.abrbil summary{cursor:pointer;font-weight:600;color:var(--acc);padding:4px 0}
.abrstep{display:flex;align-items:center;gap:8px}.abrstep>span:first-child{flex:0 0 auto;width:22px;height:22px;border-radius:50%;background:var(--acc);color:var(--acc-tx);font-size:.78rem;display:inline-flex;align-items:center;justify-content:center}
@media (prefers-color-scheme:dark){:root:not([data-theme="light"]) .abrst.live{color:#5fd38f}:root:not([data-theme="light"]) .abrst.hid{color:#f2c46d}}
#abrSel{-webkit-appearance:none;appearance:none;padding:9px 40px 9px 14px;border:2px solid #b7791f;border-radius:12px;font-weight:700;background:var(--card) url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24'><path fill='none' stroke='%23b7791f' stroke-width='3' stroke-linecap='round' stroke-linejoin='round' d='M6 9l6 6 6-6'/></svg>") no-repeat right 12px center/14px;max-width:100%}
button.admbtn{border-color:#d6a756;color:#8a5a00;font-weight:700}
@media (prefers-color-scheme:dark){:root:not([data-theme="light"]) button.admbtn{color:#f2c46d}}
.card.adminonly{border:2px dashed #d6a756;background:linear-gradient(180deg,rgba(245,158,11,.07),rgba(245,158,11,.02)),var(--card)}
.card.adminonly h2::before{background:linear-gradient(180deg,#d99a2b,#b7791f)}
.aotag{display:inline-block;font-size:.74rem;font-weight:800;color:#8a5a00;background:rgba(245,158,11,.18);border:1px solid rgba(180,120,20,.35);border-radius:999px;padding:3px 10px;margin:-4px 0 12px}
@media (prefers-color-scheme:dark){:root:not([data-theme="light"]) .aotag{color:#f2c46d}:root:not([data-theme="light"]) .card.adminonly{border-color:#a8792a}}
.nextinfo{margin-top:8px;padding:8px 12px;border-radius:12px;background:#fff8ec;color:#7a4300;border:1px solid #f0c27a;font-weight:650;font-size:.92rem}
@media (prefers-color-scheme:dark){:root:not([data-theme="light"]) .nextinfo{background:#2e2312;color:#ffd08a;border-color:#a8792a}}
button.archcard{display:block;width:100%;text-align:left;background:var(--card) !important;color:var(--tx);border:1px solid var(--line);border-radius:18px;padding:14px 16px;margin-bottom:12px;box-shadow:var(--sh) !important;font-weight:400}
button.archcard:active{transform:scale(.99)}
.ach{display:flex;justify-content:space-between;align-items:center;font-size:1.05rem}.achev{font-size:1.6rem;line-height:1;color:var(--mut)}
.acm{color:var(--mut);font-size:.86rem;margin:4px 0 8px}
.acw{display:flex;align-items:flex-start;gap:8px;font-size:.95rem;margin-top:4px}.acw .medal{flex-shrink:0}.acn{min-width:0;line-height:1.5}
.medal{display:inline-flex;align-items:center;justify-content:center;width:22px;height:22px;border-radius:50%;font-size:.75rem;font-weight:800;flex:0 0 auto}
.medal.g{background:#f3d56b;color:#3b2a00}.medal.s{background:#d5dbe1;color:#1f2937}
.rtitle{font-size:1.1rem}
.tr.done{opacity:1 !important;background:#e6f6ea;border:1.5px solid #7cc893;border-radius:12px;padding:10px 10px !important;margin:6px 0}
.tr.done .amt{text-decoration:none !important;color:#166534}
.paidchip{display:inline-block;background:#16a34a;color:#fff;font-weight:800;font-size:.78rem;border-radius:999px;padding:2px 9px;letter-spacing:.02em}
@media (prefers-color-scheme:dark){:root:not([data-theme="light"]) .tr.done{background:#12331f;border-color:#2f8a50}:root:not([data-theme="light"]) .tr.done .amt{color:#86efac}}
.ovt tr.notin td{opacity:.6}
.hrow{display:flex;align-items:center;gap:12px}
.paybox{margin-top:8px}.paybox .msg{font-size:.78rem;margin-top:4px}
a.paybtn{display:inline-block;background:#0070ba;color:#fff;font-weight:800;text-decoration:none;border-radius:999px;padding:8px 14px;margin-right:6px;box-shadow:0 3px 10px rgba(0,112,186,.3)}
button.copybtn{padding:7px 12px;border-radius:999px;font-size:.85rem}
.ppl{font-size:.78rem;color:var(--mut);margin-top:2px;overflow:hidden;text-overflow:ellipsis}
.pushchip{display:inline-block;vertical-align:1px;font-size:.7rem;font-weight:800;border-radius:6px;padding:1px 5px;margin-left:2px}.pushchip.on{background:rgba(22,163,74,.16);color:#16a34a}.pushchip.off{opacity:.45}
.pic{flex:0 0 auto;display:flex;align-items:center;gap:3px;padding-left:2px;margin-right:-4px}.pic .ppchip,.pic .pushchip{vertical-align:0;margin:0}.pic .pushchip{width:30px;padding:1px 0;text-align:center;white-space:nowrap;box-sizing:border-box}
.pic .ppchip{width:20px;height:20px;padding:0;display:inline-flex;align-items:center;justify-content:center;font-size:.8rem;font-weight:900;border-radius:5px;box-sizing:border-box}
.pic .ppchip.off::after{left:-1px;right:-1px;transform:rotate(-45deg)}
.ppchip{display:inline-block;vertical-align:1px;font-size:.66rem;font-weight:800;font-style:italic;letter-spacing:.01em;color:#fff;background:#0070ba;border-radius:6px;padding:2px 6px}
.ppchip.off{position:relative;background:#b3bac2;color:#eef1f4}
.ppchip.off::after{content:"";position:absolute;left:-2px;right:-2px;top:50%;height:2px;background:#e0322b;border-radius:1px;transform:rotate(-14deg)}
.paysteps{margin:8px 0 0;padding-left:20px;font-size:.84rem;color:var(--mut);line-height:1.5}.paysteps b{color:var(--tx)}
.hist{padding:10px 0;border-top:1px solid var(--line)}.hist:first-of-type{border-top:0}
.hh{display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:6px}
.hcnt{font-weight:800;font-size:.9rem;background:var(--bg);border:1px solid var(--line);border-radius:999px;padding:2px 10px;white-space:nowrap}
.hcnt.g{background:#f3d56b;color:#3b2a00;border-color:transparent}.hcnt.s{background:#d5dbe1;color:#1f2937;border-color:transparent}
.fl{margin:12px 0 5px;font-weight:650;font-size:.9rem}.req{font-size:.7rem;font-weight:800;color:#fff;background:var(--acc);border-radius:999px;padding:1px 7px;margin-left:4px;vertical-align:1px}
.optsep{margin:18px 0 2px;padding-top:10px;border-top:1px dashed var(--line);font-size:.75rem;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:var(--mut)}
.drow{display:grid;grid-template-columns:2.2rem auto minmax(0,1fr) auto;align-items:center;column-gap:0;padding:9px 2px;border-top:1px solid var(--line)}.drow:first-of-type{border-top:0}
.dn{font-size:1.6rem;font-weight:800;line-height:1;text-align:right;color:var(--acc)}.dd{font-weight:700;font-size:.95rem;text-align:left;padding-left:30px;box-sizing:content-box;width:3.2rem;white-space:nowrap}.drow .nums{margin-left:30px}
.drow .nums{max-width:none;gap:4px;justify-content:flex-start}.drow .nums b{flex:0 0 1.8rem;width:1.8rem;min-width:0;max-width:none;background:#0b63ce;color:#fff;border-color:#08408a;font-size:.92rem;padding:3px 0}
@media (prefers-color-scheme:dark){:root:not([data-theme="light"]) .drow .nums b{background:#1f78ff;color:#fff;border-color:#9cc6ff}}:root[data-theme="dark"] .drow .nums b{background:#1f78ff;color:#fff;border-color:#9cc6ff}
button.trash{background:transparent;border:0;color:#d32f2f;padding:6px;margin-left:6px;line-height:0;border-radius:8px}button.trash:hover{background:rgba(211,47,47,.1)}
@media (prefers-color-scheme:dark){:root:not([data-theme="light"]) button.trash{color:#ff6b6b}}:root[data-theme="dark"] button.trash{color:#ff6b6b}
button.trash.admtrash{border:2px dashed #d6a756 !important;background:rgba(245,158,11,.08) !important;padding:4px !important}button.trash.admtrash:hover{background:rgba(245,158,11,.18) !important}
@media (prefers-color-scheme:dark){:root:not([data-theme="light"]) button.trash.admtrash{border-color:#a8792a !important}}:root[data-theme="dark"] button.trash.admtrash{border-color:#a8792a !important}
.ovt{width:100%;border-collapse:collapse}.ovt td{padding:7px 0;border-top:1px solid var(--line);vertical-align:middle}.ovt tr:first-child td{border-top:0}
.ovt td.nm{font-weight:700;padding-right:8px;white-space:nowrap;max-width:6.5rem;overflow:hidden;text-overflow:ellipsis;width:1%}
.ovt .nums{gap:3px;max-width:none;width:100%;justify-content:flex-start}.ovt .nums b{flex:1 1 0;width:auto;min-width:0;max-width:2.4rem;font-size:.95rem;padding:4px 0}
@media (max-width:440px){main{padding:10px}.card{padding:12px}.ovt .nums{gap:2px}.ovt .nums b{font-size:.9rem;padding:3px 0}.ovt td.nm{padding-right:6px}}
.ovt tr.bingo td{animation:bingo 1s ease-in-out infinite}
@media (prefers-color-scheme:dark){:root:not([data-theme="light"]) .ovt tr.bingo td{animation-name:bingod}}
:root[data-theme="dark"] .ovt tr.bingo td{animation-name:bingod}
.pl.ov{justify-content:flex-start;gap:8px}.pl.ov .nm{flex:0 0 auto;max-width:30%;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}.pl.ov .nums{flex:1 1 auto;justify-content:flex-end;max-width:none;gap:2px}.pl.ov .nums b{min-width:1.3rem;max-width:2rem;font-size:.8rem;padding:2px 0}.pos{color:var(--ok);font-weight:600}.neg{color:var(--bad);font-weight:600}
.big{font-size:2rem;font-weight:700;margin:2px 0}.tr{display:flex;justify-content:space-between;align-items:center;gap:8px;padding:9px 0;border-top:1px solid var(--line)}.tr.done{opacity:.55}.tr.done .amt{text-decoration:line-through}
.tr label{display:flex;align-items:center;gap:6px;color:var(--mut);font-size:.9rem;cursor:pointer}.tr input{width:20px;height:20px}
#ptr{position:fixed;left:50%;top:calc(env(safe-area-inset-top,0px) + 6px);transform:translate(-50%,-70px);background:var(--card);color:var(--tx);border:1px solid var(--line);border-radius:999px;padding:7px 14px;font-size:.9rem;box-shadow:0 2px 10px rgba(0,0,0,.15);z-index:60;pointer-events:none;opacity:0;transition:opacity .15s}
#ptr .ic{display:inline-block;margin-right:6px;transition:transform .15s}#ptr.go .ic{transform:rotate(180deg)}#ptr.load .ic{animation:spin .8s linear infinite}
@keyframes spin{to{transform:rotate(360deg)}}
#cpOld,#cpNew,#cpNew2{width:100%;background:var(--bg);border:1px solid var(--line);border-radius:8px;padding:9px}

/* =================== Feinschliff-Design (überschreibt Grundstil) =================== */
:root{--bg:#f2f4fa;--card:#ffffff;--tx:#151a2d;--mut:#667085;--line:#e3e7f0;--acc:#4338ca;--acc-tx:#fff;--acc2:#0891b2;--ok:#1d4ed8;--bad:#b45309;
  --sh:0 1px 2px rgba(16,24,40,.05),0 6px 20px rgba(16,24,40,.06)}
@media (prefers-color-scheme:dark){:root:not([data-theme="light"]){--bg:#0f1220;--card:#181c2e;--tx:#e8eaf3;--mut:#9aa3b8;--line:#2a3048;--acc:#8b8fff;--acc-tx:#0d1030;--acc2:#22d3ee;--ok:#93c5fd;--bad:#fbbf24;--sh:0 1px 2px rgba(0,0,0,.4),0 8px 24px rgba(0,0,0,.35)}}
:root[data-theme="dark"]{--bg:#0f1220;--card:#181c2e;--tx:#e8eaf3;--mut:#9aa3b8;--line:#2a3048;--acc:#8b8fff;--acc-tx:#0d1030;--acc2:#22d3ee;--ok:#93c5fd;--bad:#fbbf24;--sh:0 1px 2px rgba(0,0,0,.4),0 8px 24px rgba(0,0,0,.35)}
body{background:var(--bg)}
/* Karten */
.card{border:1px solid var(--line);border-radius:18px;padding:16px;margin-bottom:16px;box-shadow:var(--sh)}
.card h2{display:flex;align-items:center;gap:9px;font-size:1.06rem;font-weight:750;letter-spacing:-.01em;margin:0 0 12px}
.card h2::before{content:"";flex:0 0 auto;width:5px;height:18px;border-radius:99px;background:linear-gradient(180deg,var(--acc),var(--acc2))}
.mbox .card h2::before,.login h2::before{display:none}
/* Kopfbereich */
.brand h1{font-weight:800;letter-spacing:-.02em}
.hello{display:inline-block;margin:2px 0 4px;font-size:1.08rem}
/* Buttons */
button{border-radius:12px;padding:10px 16px;font-weight:600;transition:transform .05s ease,filter .15s ease}
button:active{transform:scale(.97)}
button:not(.sec):not(.del):not(.trash):not(.pen):not(.mclose):not(.rbtn){box-shadow:0 2px 8px rgba(67,56,202,.22)}
button.sec{background:var(--card);border:1px solid var(--line);color:var(--tx)}
button.del{border-radius:12px}
/* Reiter */
.tabs{background:var(--bg);padding:8px 2px}
.tabs button{background:var(--card);color:var(--tx);border:1px solid var(--line);box-shadow:none !important}
.tabs button:not(.sec){background:linear-gradient(135deg,var(--acc),var(--acc2));color:#fff;border-color:transparent;box-shadow:0 4px 12px rgba(67,56,202,.28) !important}
.admbar{border-style:solid;border-width:1px;border-color:rgba(180,120,20,.35);background:rgba(245,158,11,.09);border-radius:16px;padding:6px 8px}
.admbar button{box-shadow:none !important}
/* Zahlenfeld zum Tippen */
.grid{gap:6px}
.grid button{border-radius:12px;padding:10px 0;font-weight:650;box-shadow:none !important;background:var(--card)}
.grid button.on{background:linear-gradient(135deg,var(--acc),var(--acc2));color:#fff;border-color:transparent}
/* Spieler-Übersicht: ruhige Zebra-Zeilen */
.ovt td{padding:9px 0;border-top:1px solid var(--line)}
.ovt tr:nth-child(even):not(.g1):not(.g2) td{background:rgba(67,56,202,.035)}
.ovt td.nm{padding-left:6px}
/* Ziehungen */
.drow{border-top:1px solid var(--line);border-radius:0}
.drow:nth-of-type(even):not(.pend){background:rgba(67,56,202,.035)}
.dn{background:linear-gradient(135deg,var(--acc),var(--acc2));-webkit-background-clip:text;background-clip:text;color:transparent}
/* Pott */
.big{background:linear-gradient(135deg,var(--acc),var(--acc2));-webkit-background-clip:text;background-clip:text;color:transparent;font-weight:800}
.pt th{text-transform:uppercase;font-size:.72rem;letter-spacing:.04em}
.pt tr:nth-child(even):not(.g1):not(.g2) td{background:rgba(67,56,202,.035)}
.seg{border-radius:14px}.seg button{box-shadow:none !important}.seg button.on{background:linear-gradient(135deg,var(--acc),var(--acc2));color:#fff}
.tr{padding:10px 4px}
/* Eingabefelder */
select,input[type=text],input[type=password],input[type=datetime-local],input[type=date]{border-radius:12px;background:var(--card);border:1px solid var(--line)}
select:focus,input[type=text]:focus,input[type=password]:focus{outline:none;border-color:var(--acc);box-shadow:0 0 0 3px rgba(67,56,202,.15)}
/* Spielerverwaltung */
.prow{padding:12px 2px}
.badge{background:linear-gradient(135deg,var(--acc),var(--acc2))}
/* Statuspunkte bleiben rot/grün wie gewünscht, zusätzlich mit klarer Kontur */
.sdot{box-shadow:0 0 0 2px var(--card) !important;outline:1px solid rgba(0,0,0,.08)}

/* Übersicht: Breiten für schmale Handys optimiert */
.ovt td.nm{width:1%;white-space:nowrap;padding:8px 6px 8px 4px !important;font-size:.95rem}
.ovt td.nm .sdot{width:9px;height:9px;margin-right:6px;vertical-align:middle}
.ovt td.nm .nmt{display:inline-block;max-width:6.5rem;overflow:hidden;text-overflow:ellipsis;vertical-align:middle}
.ovt td:last-child{padding-right:0}
.ovt .nums{gap:3px}
.ovt .nums b{font-size:.92rem;padding:5px 0;min-width:0}
@media (max-width:430px){
  .ovt td.nm{font-size:.88rem;padding-right:5px !important}
  .ovt td.nm .nmt{max-width:4.4rem}
  .ovt td.nm .sdot{width:8px;height:8px;margin-right:4px}
  .ovt .nums{gap:2px}
  .ovt .nums b{font-size:.84rem;padding:5px 0;border-radius:8px}
}
@media (max-width:380px){.ovt td.nm .nmt{max-width:3.6rem}.ovt .nums b{font-size:.8rem}}

/* Einheitliche Zahlenkugeln: Spielerzahlen und Ziehungen gleich groß und gleich geformt */
:root{--ball:1.9rem;--ballfs:.92rem;--ballr:9px}
@media (max-width:430px){:root{--ball:1.4rem;--ballfs:.82rem;--ballr:7px}}
@media (max-width:380px){:root{--ball:1.32rem;--ballfs:.78rem;--ballr:6px}}
html body .nums{gap:3px !important;justify-content:flex-start !important;flex-wrap:nowrap !important;max-width:none !important}
@media (max-width:430px){html body .nums{gap:2px !important}}
html body .nums b{flex:0 0 var(--ball) !important;width:var(--ball) !important;min-width:0 !important;max-width:none !important;height:calc(var(--ball) + 2px) !important;line-height:calc(var(--ball) + 0px) !important;padding:0 !important;font-size:var(--ballfs) !important;border-radius:var(--ballr) !important;font-weight:700;display:inline-flex;align-items:center;justify-content:center}
.drow .nums b{box-shadow:inset 0 0 0 1px #fff}
@media (prefers-color-scheme:dark){:root:not([data-theme="light"]) .drow .nums b{box-shadow:none}}

/* Namen vollständig zeigen: lange Namen brechen in eine zweite Zeile um statt „…“ */
.ovt td.nm{white-space:normal !important;line-height:1.2}
.ovt td.nm .nmt{display:inline !important;max-width:none !important;overflow:visible !important;text-overflow:clip !important;overflow-wrap:normal;word-break:normal}

/* Übersicht: Status über dem Namen, Zahlen so breit wie möglich */
.ovt td.nm{vertical-align:middle}
.ovt td.nm .ost{display:flex;align-items:center;gap:4px;font-size:.68rem;font-weight:600;color:var(--mut);line-height:1;margin-bottom:3px;white-space:nowrap}
.ovt td.nm .ost .sdot{width:7px !important;height:7px !important;margin:0 !important}
.ovt td.nm .nmt{font-weight:700;display:block !important}
@media (max-width:480px){:root{--ball:clamp(1.25rem,calc((100vw - 152px) / 10),2.1rem);--ballfs:clamp(.76rem,calc((100vw - 152px) / 28),.95rem);--ballr:7px}}

/* Ziehungen: feste Spalten, damit Datum und Zahlen immer exakt untereinander stehen */
.drow{grid-template-columns:2.3rem 6rem minmax(0,1fr) auto !important}
.drow .dn{font-size:1.3rem;white-space:nowrap}
.drow .dd{width:auto !important;padding-left:6px !important;box-sizing:border-box;overflow:hidden}
.drow .nums{margin-left:4px !important}
.aodr .drow{grid-template-columns:2rem minmax(0,1fr) auto !important}
/* ===================== Optik-Update ===================== */
/* bessere Lesbarkeit für graue Hinweistexte */
:root:not([data-theme="dark"]){--mut:#5a6270}
/* einheitliche Trefferfarbe: gezogene Zahlen im Raster wie Treffer-Kugeln */
:root{--hit:#0b63ce;--hit-tx:#fff;--mine:#f59e0b}
@media (prefers-color-scheme:dark){:root:not([data-theme="light"]){--hit:#1f78ff}}
:root[data-theme="dark"]{--hit:#1f78ff}
.grid div.on{background:var(--hit) !important;color:var(--hit-tx) !important;border-color:var(--hit) !important}
.grid div.mine{box-shadow:inset 0 0 0 3px var(--mine);font-weight:800}
.grid div.on.mine{box-shadow:inset 0 0 0 3px var(--mine),inset 0 0 0 5px #fff}
.glegend{display:flex;align-items:center;gap:6px;flex-wrap:wrap;margin:2px 0 0}
.gl{display:inline-block;width:16px;height:16px;border-radius:5px;vertical-align:-3px;border:1px solid var(--line);background:var(--bg)}
.gl.on{background:var(--hit);border-color:var(--hit)}.gl.mine{box-shadow:inset 0 0 0 3px var(--mine)}

/* Spielerliste: Name oben, Zahlen darunter über die volle Breite -> größere Kugeln, Namen ohne Umbruch */
.ovt,.ovt tbody{display:block}
.ovt tr{display:block;padding:8px 8px 9px;border-top:1px solid var(--line);border-radius:10px}
.ovt tr:first-child{border-top:0}
.ovt td{display:block;border:0 !important;padding:0 !important;background:transparent !important}
.ovt td.nm{width:auto !important;max-width:none !important;white-space:nowrap !important;font-size:1rem !important;margin-bottom:5px;display:flex;align-items:center;gap:6px}
.ovt td.nm .nmt{display:inline !important;overflow:hidden;text-overflow:ellipsis}
.ovt{--ball:clamp(1.5rem,calc((min(100vw,680px) - 112px) / 10),2.5rem);--ballfs:clamp(.85rem,calc(var(--ball) * .5),1.15rem);--ballr:50%}
.ovt .nums{gap:4px !important;justify-content:space-between !important}
.ovt tr.g1{background:#f3d56b;color:#3b2a00}.ovt tr.g2{background:#d5dbe1;color:#1f2937}
@media (prefers-color-scheme:dark){:root:not([data-theme="light"]) .ovt tr.g1{background:#8a6a12;color:#fff}:root:not([data-theme="light"]) .ovt tr.g2{background:#4b5563;color:#fff}}
:root[data-theme="dark"] .ovt tr.g1{background:#8a6a12;color:#fff}:root[data-theme="dark"] .ovt tr.g2{background:#4b5563;color:#fff}
.ovt tr.me{box-shadow:inset 4px 0 0 var(--acc)}
.ovt tr.me:not(.g1):not(.g2){background:color-mix(in srgb,var(--acc) 9%,transparent)}
.du{font-weight:500;color:var(--mut);font-size:.85em}
/* Online-Anzeige: nur noch ein grüner Punkt, wenn jemand gerade online ist */
.ovt td.nm .ost{order:2;margin:0 !important;font-size:0 !important}
.ovt td.nm .ost:not(.on){display:none !important}
.ovt td.nm .ost .sdot{width:9px !important;height:9px !important}

/* Karte "Dein Stand" */
.mystand{border:2px solid var(--acc)}
.mybig{--ball:clamp(2.2rem,calc((min(100vw,680px) - 120px) / 5.6),3.2rem);--ballfs:calc(var(--ball) * .45);--ballr:50%}
.mybig .nums{display:grid !important;grid-template-columns:repeat(5,var(--ball));justify-content:space-between;gap:10px 4px;max-width:420px;margin:4px auto 0}
.mysum{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin-top:14px;text-align:center}
.mysum div{background:var(--bg);border-radius:12px;padding:10px 4px}
.mysum b{display:block;font-size:1.7rem;line-height:1.1;color:var(--acc)}
.mysum span{display:block;font-size:.8rem;color:var(--mut);margin-top:2px}

/* Anmeldeseite: Knopf für größere Schrift */
.lbig{display:block;margin:14px auto 0;background:transparent;border:1px solid var(--line);color:var(--tx);border-radius:999px;padding:10px 18px}
.vseg{display:flex;gap:6px;flex-wrap:wrap;margin-top:8px}.vseg button{flex:1 1 0;min-width:80px}

/* ===== Darstellung "Groß" und "Einfach" ===== */
html[data-view=big],html[data-view=simple]{font-size:19px}
html[data-view=big] body,html[data-view=simple] body{font-size:1rem;line-height:1.5}
html[data-view=big]:not([data-theme="dark"]),html[data-view=simple]:not([data-theme="dark"]){--mut:#3d4450;--line:#c9ced6}
@media (prefers-color-scheme:dark){html[data-view=big]:not([data-theme="light"]),html[data-view=simple]:not([data-theme="light"]){--mut:#c8cedb}}
html[data-view=big] .msg,html[data-view=simple] .msg{font-size:.95rem !important}
html[data-view=big] button,html[data-view=simple] button{min-height:48px;font-size:1rem}
html[data-view=big] .grid button,html[data-view=simple] .grid button,html[data-view=big] .grid div,html[data-view=simple] .grid div{min-height:44px;font-size:1.05rem;font-weight:700;display:flex;align-items:center;justify-content:center}
html[data-view=big] input,html[data-view=simple] input{font-size:1.05rem !important;padding:12px !important}
html[data-view=big] .ovt,html[data-view=simple] .ovt{--ball:clamp(1.6rem,calc((min(100vw,680px) - 100px) / 10),2.6rem);--ballfs:calc(var(--ball) * .52)}
html[data-view=big] .ovt td.nm,html[data-view=simple] .ovt td.nm{font-size:1.1rem !important}
html[data-view=big] h2,html[data-view=simple] h2{font-size:1.2rem}
/* Einfach: Details ausblenden */
html[data-view=simple] .tl,html[data-view=simple] .srcb,html[data-view=simple] .srcnote,html[data-view=simple] .ovt td.nm .ost{display:none !important}
html[data-view=simple] .card{padding:16px}
/* Ziehungsliste: größere Kugeln */
.drow{--ball:clamp(1.45rem,calc((min(100vw,680px) - 200px) / 6 - 3px),2.3rem);--ballfs:calc(var(--ball) * .5)}
html[data-view=big] .drow,html[data-view=simple] .drow{--ball:clamp(1.5rem,calc((min(100vw,680px) - 215px) / 6 - 3px),2.4rem)}
/* Spielerliste: Kugeln teilen sich die Breite – passen in jeder Schriftgröße in eine Zeile */
html body .ovt .nums b{flex:1 1 0 !important;width:auto !important;max-width:2.6rem !important;height:auto !important;aspect-ratio:1/1;line-height:1 !important}
</style>
</head>
<body>
<main>
  <div class="brand"><img src="logo.svg?v=3" alt="" width="52" height="52"><h1>Lotto-Bingo <span style="font-size:.7em;font-weight:600;color:var(--mut);white-space:nowrap">10 aus 49</span></h1></div>
  <p class="sub" id="sub" style="display:none">Lade …</p>
  <div id="app"></div>
  <div id="ptr"><span class="ic">↓</span><span class="tx">Zum Aktualisieren ziehen</span></div>
</main>
<script>
// Datenanbindung an api.php auf dem eigenen Webspace (ersetzt die Claude-Datenbank).
// Anmeldung (Schlüssel) für alle Anfragen an api.php – wird von der Seite gesetzt
var LB_AUTH=null;
function makeDb(){
  var API="api.php",data={},sig="",subs=[],etag="";
  function clone(v){return v===undefined?undefined:JSON.parse(JSON.stringify(v))}
  function col(n){return (data&&data[n])||{}}
  function snapCol(n,order){
    var c=col(n),docs=Object.keys(c).map(function(id){var v=c[id];return{id:id,data:function(){return clone(v)}}});
    if(order)docs.sort(function(a,b){var x=c[a.id][order],y=c[b.id][order];return x<y?-1:x>y?1:0});
    return{docs:docs};
  }
  function snapDoc(p){var q=p.split("/"),v=col(q[0])[q[1]];return{exists:v!==undefined,data:function(){return clone(v)}}}
  function load(){
    var h={},tk=LB_AUTH&&LB_AUTH.token?LB_AUTH.token:"";
    if(tk)h["X-LB-Token"]=tk;
    // nur neu laden, wenn sich seit dem letzten Abruf etwas geändert hat (Server antwortet sonst mit 304)
    if(etag&&etag.indexOf(tk+"|")===0)h["If-None-Match"]=etag.slice(tk.length+1);
    return fetch(API,{cache:"no-store",headers:h}).then(function(r){if(r.status===304)return null;if(!r.ok)throw new Error("Server antwortet mit Fehler "+r.status);var et=r.headers.get("ETag");etag=et?tk+"|"+et:"";return r.json()}).then(function(d){
      if(d===null)return;
      var s=JSON.stringify(d);if(s!==sig){sig=s;data=(d&&typeof d==="object"&&!Array.isArray(d))?d:{};subs.forEach(function(f){f()})}
    });
  }
  function send(o){
    if(LB_AUTH&&!o.auth)o=Object.assign({auth:{role:LB_AUTH.role,id:LB_AUTH.id,token:LB_AUTH.token}},o);
    return fetch(API,{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(o)}).then(function(r){
      return r.json().catch(function(){return{}}).then(function(j){
        if(!r.ok||!j.ok)throw new Error(j.error||("Server antwortet mit Fehler "+r.status));
        return load().then(function(){return j});
      });
    });
  }
  function listen(f){subs.push(f);f();return function(){subs=subs.filter(function(x){return x!==f})}}
  function docRef(p){return{
    set:function(v){return send({op:"set",path:p,data:v})},
    update:function(v){return send({op:"update",path:p,data:v})},
    delete:function(){return send({op:"delete",path:p})},
    onSnapshot:function(cb){return listen(function(){cb(snapDoc(p))})}
  }}
  function colRef(n,order){return{
    orderBy:function(k){return colRef(n,k)},
    add:function(v){return send({op:"add",path:n,data:v}).then(function(j){var r=docRef(n+"/"+j.id);r.id=j.id;return r})},
    onSnapshot:function(cb){return listen(function(){cb(snapCol(n,order))})}
  }}
  return load().then(function(){
    setInterval(function(){if(!document.hidden)load().catch(function(){})},4000);
    document.addEventListener("visibilitychange",function(){if(!document.hidden)load().catch(function(){})});
    return{collection:function(n){return colRef(n)},doc:docRef,reload:load};
  });
}
</script>
<script>
(function(){
  var PICK=10, MAX=49, DRAW=6, ADMIN="fredde", HASH="9e94eecac93dbbd7dff7af2ccc539c4dfa6b4678d4387917e2be18aa52e6328c";
  var S={aoR:null,aosel:[],aoDate:"",players:[],loaded:false,tips:{},round:1,deadline:null,drawn:[],view:null,tab:"start",choosing:false,dlTxt:"",newOpen:false,nrDate:"",editRound:null,erTxt:"",nrTxt:"",ended:false,ptab:"ueb",active:true,rdraws:[],dsel:[],ddate:today(),names:{},draws:[],sess:null,sel:[],picking:false,admin:true,err:"",ln:"",lpw:"",nameTxt:"",pwTxt:"",rnTxt:null,aedit:null,asel:[],redit:null,raddSel:"",pedit:null,peName:"",pePw:"",apw:null,pwl:null,pot:{},paid:{},plan:{},rel:{},plF:"",plT:"",plA:"",online:{},onNow:0,cpOpen:false,cpOld:"",cpNew:"",cpNew2:""};
  var db=null,timer=null,ADMINP={id:"admin",name:"Fredde"},dbErr="";
  function allP(){return [ADMINP].concat(S.players)}
  try{S.sess=JSON.parse(localStorage.getItem("sess")||"null")}catch(e){}
  LB_AUTH=S.sess;
  try{var lv0=localStorage.getItem("lbview");if(lv0)document.documentElement.setAttribute("data-view",lv0)}catch(e){}
  S.asPlayer=false;try{sessionStorage.removeItem("asPlayer")}catch(e){}
  S.tab="start";S.ptab="ueb";S.view=null;
  // nur nach "Herunterziehen zum Aktualisieren" den vorherigen Reiter wiederherstellen (einmalig)
  try{var vt=JSON.parse(sessionStorage.getItem("view")||"null");sessionStorage.removeItem("view");if(vt&&vt.t&&Date.now()-vt.t<15000){S.tab=vt.tab||S.tab;S.ptab=vt.ptab||S.ptab}}catch(e){}

  function esc(t){var d=document.createElement("div");d.textContent=t==null?"":String(t);return d.innerHTML}
  function nums(a,hit){return '<span class="nums">'+a.map(function(n){return "<b"+(hit?(hit.indexOf(n)>-1?' class="hit"':' class="miss"'):"")+">"+n+"</b>"}).join("")+"</span>"}
  function tipOf(id){return S.tips[id]||null}
  function okN(a){return !!a&&a.length>0&&a.length<=PICK}
  function oldNums(id){
    var t=tipOf(id);
    if(t&&t.round!==S.round&&okN(t.numbers))return t.numbers;
    if(t&&okN(t.prev))return t.prev;
    var pl=allP().filter(function(p){return p.id===id})[0],nm=pl?pl.name.trim().toLowerCase():"",best=null;
    S.draws.forEach(function(d){
      if(d.round===S.round||!d.results)return;
      d.results.forEach(function(x){
        if((x.id===id||(!x.id&&nm&&x.name&&x.name.trim().toLowerCase()===nm))&&okN(x.numbers)&&(!best||rsort(d,best.d)<0))best={d:d,n:x.numbers};
      });
    });
    return best?best.n:null;
  }
  function joined(id){var t=tipOf(id);return S.active&&!!t&&t.round===S.round&&t.numbers.length===PICK}
  function hitList(nn,dr){var t=nn.filter(function(x){return dr.indexOf(x)>-1});return t.length?'<span class="hl">✓ '+t.join(" · ")+"</span>":""}
  // Spieler hat "Aussetzen" gedrückt (gilt über Rundenwechsel hinweg, bis er wieder Zahlen abgibt)
  function sitting(t){return !!t&&t.round!==S.round&&(t.sitout===true||t.out!=null)}
  function hits(nn,dr){return nn.filter(function(x){return dr.indexOf(x)>-1}).length}
  function locked(){return S.ended||(!!S.deadline&&Date.now()>S.deadline)}
  function meP(){return S.sess&&S.sess.role==="player"?S.players.filter(function(x){return x.id===S.sess.id})[0]||null:null}
  function isAdmin(){return !S.asPlayer&&realAdmin()}
  function realAdmin(){if(!S.sess)return false;if(S.sess.role==="admin")return true;var p=meP();return !!(p&&p.isAdmin===true)}
  function canDraw(){return isAdmin()}
  function bingoWinners(){return allP().filter(function(p){return joined(p.id)&&hits(tipOf(p.id).numbers,S.drawn)===PICK})}
  function bingoMsg(w){return "BINGO! "+w.map(function(p){return p.name}).join(" und ")+(w.length>1?" haben":" hat")+" alle "+PICK+" Zahlen getroffen. Die Runde wurde automatisch beendet. Unter „Runden“ kannst du sie bei Bedarf wieder starten."}
  function rname(n){return S.names[n]||"Runde "+n}
  function fmt(ms){return new Date(ms).toLocaleString("de-DE",{weekday:"short",day:"2-digit",month:"2-digit",hour:"2-digit",minute:"2-digit"})+" Uhr"}
  function today(){var d=new Date();return d.getFullYear()+"-"+pad(d.getMonth()+1)+"-"+pad(d.getDate())}
  function fdate(x){if(!x)return "ohne Datum";var q=x.split("-");return new Date(+q[0],+q[1]-1,+q[2]).toLocaleDateString("de-DE",{weekday:"short",day:"2-digit",month:"2-digit",year:"numeric"})}
  function union(l){var u=[];l.forEach(function(d){d.numbers.forEach(function(n){if(u.indexOf(n)<0)u.push(n)})});return u.sort(function(a,b){return a-b})}
  function pad(n){return (n<10?"0":"")+n}
  function toInput(ms){var d=new Date(ms);return d.getFullYear()+"-"+pad(d.getMonth()+1)+"-"+pad(d.getDate())+"T"+pad(d.getHours())+":"+pad(d.getMinutes())}
  function nrName(v){var q=String(v||"").slice(0,10).split("-");return q.length===3?"Runde ab "+q[2]+"."+q[1]+"."+q[0]:""}
  function nextSunday19(){var d=new Date();d.setHours(19,25,0,0);while(d.getDay()!==6||d.getTime()<=Date.now())d.setDate(d.getDate()+1);return d.getTime()}
  function sha(t){return crypto.subtle.digest("SHA-256",new TextEncoder().encode(t)).then(function(b){return Array.from(new Uint8Array(b)).map(function(x){return x.toString(16).padStart(2,"0")}).join("")})}
  function phash(name,pw){return sha("tg2:"+name.trim().toLowerCase()+":"+pw)}
  function setSess(v){S.sess=v;LB_AUTH=v;S.menuOpen=false;S.profileOpen=false;S.numsOpen=false;S.pushOpen=false;S.badgeOpen=false;S.manOpen=false;document.body.classList.remove("modalopen");S.tab="start";S.ptab="ueb";S.view=null;S.newOpen=false;S.editRound=null;S.pedit=null;S.aedit=null;S.redit=null;S.asPlayer=false;try{sessionStorage.removeItem("asPlayer")}catch(e){}if(v)setTimeout(function(){ping()},0);S.apw=null;S.pwl=null;S.cpOpen=false;S.cpOld=S.cpNew=S.cpNew2="";S.aedit=null;S.asel=[];S.redit=null;S.err="";S.choosing=false;S.picking=false;S.sel=[];try{if(v)localStorage.setItem("sess",JSON.stringify(v));else localStorage.removeItem("sess")}catch(e){}render()}
  function saveRound(patch){var o=Object.assign({n:S.round,deadline:S.deadline,draws:S.rdraws,active:S.active,ended:S.ended},S.rE?{e:S.rE}:{},patch);return db.doc("config/round").set(o)}
  function setNames(n,name){var m=Object.assign({},S.names);m[n]=name;return db.doc("config/names").set({m:m})}
  function dlg(o){return new Promise(function(res){if(document.getElementById("dlgW")){res(o.input?null:false);return}var w=document.createElement("div");w.id="dlgW";w.style.cssText="position:fixed;inset:0;background:rgba(0,0,0,.45);display:flex;align-items:center;justify-content:center;padding:16px;z-index:50";w.innerHTML='<div class="card" style="max-width:420px;width:100%;margin:0"><p>'+esc(o.msg)+"</p>"+(o.input?'<input type="'+(o.pw?"password":"text")+'" id="dlgIn" value="'+esc(o.def||"")+'">':"")+'<div class="row" style="margin-top:12px"><button id="dlgOk">'+(o.ok||"OK")+"</button>"+(o.cancel?'<button class="sec" id="dlgNo">'+(o.no||"Abbrechen")+'</button>':"")+"</div></div>";document.body.appendChild(w);var inp=w.querySelector("#dlgIn");if(inp){inp.focus();inp.onkeydown=function(e){if(e.key==="Enter")w.querySelector("#dlgOk").click()}}function done(v){w.remove();res(v)}w.querySelector("#dlgOk").onclick=function(){done(o.input?inp.value:true)};var n=w.querySelector("#dlgNo");if(n)n.onclick=function(){done(o.input?null:false)}})}
  function note(m){return dlg({msg:m})}
  function fail(e){note("Das hat nicht geklappt: "+((e&&e.message)||e))}
  function post(o){return fetch("api.php",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(o)}).then(function(r){return r.json().catch(function(){return{}}).then(function(j){if(!r.ok||!j.ok){var er=new Error(j.error||("Server antwortet mit Fehler "+r.status));er.status=r.status;throw er}return j})})}
  function myId(){return S.sess?(S.sess.role==="admin"?"admin":S.sess.id):null}
  function ping(off){var id=myId();if(!id)return Promise.resolve();return post({op:"ping",id:id,token:(S.sess&&S.sess.token)||"",off:!!off}).catch(function(){})}
  function pingOff(){var id=myId();if(!id)return;var body=JSON.stringify({op:"ping",id:id,token:(S.sess&&S.sess.token)||"",off:true});try{if(navigator.sendBeacon&&navigator.sendBeacon("api.php",new Blob([body],{type:"text/plain"})))return}catch(e){}try{fetch("api.php",{method:"POST",headers:{"Content-Type":"application/json"},body:body,keepalive:true})}catch(e){}}
  var ICONS={chart:'<path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/>',badge:'<circle cx="12" cy="15" r="6"/><path d="M8.5 10.2 6 3h4l2 4.5L14 3h4l-2.5 7.2"/><path d="m12 12.5.9 1.8 2 .3-1.4 1.4.3 2-1.8-.9-1.8.9.3-2-1.4-1.4 2-.3z"/>',home:'<path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/><path d="M10 21v-6h4v6"/>',arch:'<rect x="3" y="4" width="18" height="5" rx="1"/><path d="M5 9v11h14V9"/><path d="M10 13h4"/>',nums:'<path d="M4 9h16M4 15h16M10 3 8 21M16 3l-2 18"/>',user:'<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/>',bell:'<path d="M6 16v-5a6 6 0 0 1 12 0v5l2 2H4z"/><path d="M10 20a2 2 0 0 0 4 0"/>',users:'<circle cx="9" cy="8" r="3.5"/><path d="M2 20c0-3.5 3-5.5 7-5.5s7 2 7 5.5"/><path d="M16 4.5a3.5 3.5 0 0 1 0 7"/><path d="M18 14.5c2.5.5 4 2.5 4 5.5"/>',rounds:'<path d="M20 12a8 8 0 0 1-14.5 4.6"/><path d="M4 12A8 8 0 0 1 18.5 7.4"/><path d="M19 3v4.5h-4.5"/><path d="M5 21v-4.5h4.5"/>',money:'<rect x="2.5" y="6" width="19" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/><path d="M6 9h.01M18 15h.01"/>',logout:'<path d="M14 4h4a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-4"/><path d="M10 16l-4-4 4-4"/><path d="M6 12h10"/>',gear:'<circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M4.9 4.9l2.1 2.1M17 17l2.1 2.1M2 12h3M19 12h3M4.9 19.1 7 17M17 7l2.1-2.1"/>'};
  function ic(n){return '<span class="ict ic-'+n+'"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'+(ICONS[n]||"")+"</svg></span>"}
  // Mitteilungs-Status: zuletzt bekannten Stand sofort zeigen (aus dem Gerätespeicher), im Hintergrund aktualisieren
  try{S.pushIds=JSON.parse(localStorage.getItem("pushIds")||"null")}catch(e){}
  function loadPushList(){if(!isAdmin()||S.pushLoading)return;S.pushLoading=true;adminPost({op:"pushlist"}).then(function(j){var n=j.subs||{};try{localStorage.setItem("pushIds",JSON.stringify(n))}catch(e){}if(JSON.stringify(n)!==JSON.stringify(S.pushIds||{})||!S.pushIds){S.pushIds=n;render(true)}}).catch(function(){}).then(function(){S.pushLoading=false})}
  function pushChip(id){if(!S.pushIds)return "";var x=S.pushIds[id];if(!x)return ' <span class="pushchip off" title="Mitteilungen aus">🔕</span>';var ad=x.n-x.ios;return ' <span class="pushchip on" title="Mitteilungen an – '+x.n+" Gerät"+(x.n===1?"":"e")+(x.ios?" ("+x.ios+" Apple"+(ad?", "+ad+" andere":"")+")":"")+'">🔔'+(x.n>1?" "+x.n:"")+"</span>"}
  function loadOnline(){return post({op:"online"}).then(function(j){var o=j.online||{},sg=JSON.stringify(o);if(sg!==S.onSig){S.onSig=sg;S.online=o;S.onNow=j.now;S.onDelta=Date.now()/1000-j.now;render()}}).catch(function(){})}
  function isOnline(id){var o=S.online[id];if(!o)return false;var now=Date.now()/1000-(S.onDelta||0);return !o.off&&now-o.t<13}
  function ostat(id){if(!id)return "";var on=isOnline(id);return '<div class="ost'+(on?" on":"")+'">'+sdot(id)+"<span>"+(on?"online":"offline")+"</span></div>"}
  function sdot(id){var on=isOnline(id);return '<span class="sdot '+(on?"on":"off")+'" title="'+(on?"online":"offline")+'" aria-label="'+(on?"online":"offline")+'"></span>'}
  function onStat(id){
    var o=S.online[id];if(!o)return '<span class="pend">noch nie</span>';
    var now=Date.now()/1000-(S.onDelta||0);
    if(!o.off&&now-o.t<13)return '<span class="in">● online</span>';
    var d=new Date(o.t*1000),td=new Date(),yd=new Date();yd.setDate(yd.getDate()-1);
    var day=d.toDateString()===td.toDateString()?"heute":d.toDateString()===yd.toDateString()?"gestern":d.toLocaleDateString("de-DE",{day:"2-digit",month:"2-digit",year:"2-digit"});
    return '<span class="pend">'+day+", "+d.toLocaleTimeString("de-DE",{hour:"2-digit",minute:"2-digit"})+' Uhr</span>';
  }
  function getApw(){
    if(S.apw)return Promise.resolve(S.apw);
    return dlg({msg:"Bitte gib zur Bestätigung dein Admin-Passwort ein:",input:true,pw:true,cancel:true,ok:"OK"}).then(function(x){if(!x)throw new Error("abgebrochen");S.apw=x;return x});
  }
  function saveToken(id,tok){if(S.sess&&myId()===id){S.sess.token=tok;try{localStorage.setItem("sess",JSON.stringify(S.sess))}catch(e){}}}
  function fetchToken(id,pw){return post({op:"login",id:id,pw:pw}).then(function(j){saveToken(id,j.token);return j.token})}
  function loadPw(){return;if(!isAdmin()||S.pwLoading)return;S.pwLoading=true;adminPost({op:"pwlist"}).then(function(j){S.pwErr=null;var n=j.pw||{};if(JSON.stringify(n)!==JSON.stringify(S.pwl)){S.pwl=n;render()}}).catch(function(e){if(e&&e.message!=="abgebrochen"){S.pwErr=e.message;render()}}).then(function(){S.pwLoading=false})}
  function getAuth(){
    if(!S.sess)return Promise.reject(new Error("Nicht angemeldet."));
    var pl=S.sess.role==="player",id=myId(),base=pl?{role:"player",id:id}:{role:"admin"};
    if(S.sess.token)return Promise.resolve(Object.assign({token:S.sess.token},base));
    if(!pl&&S.apw)return fetchToken("admin",S.apw).catch(function(){}).then(function(){return Object.assign({pw:S.apw},base)});
    // nur einmalig für Anmeldungen von vor dem Update
    return dlg({msg:"Bitte gib einmalig dein Passwort ein:",input:true,pw:true,cancel:true,ok:"OK"}).then(function(x){if(!x)throw new Error("abgebrochen");if(!pl)S.apw=x;return fetchToken(id,x).then(function(t){return Object.assign({token:t},base)},function(){return Object.assign({pw:x},base)})});
  }
  function adminPost(o){
    return getAuth().then(function(au){return post(Object.assign({auth:au},o))}).catch(function(e){if(e&&e.status===403){S.apw=null;if(S.sess&&S.sess.token)saveToken(myId(),null)}throw e});
  }
  function setPwAdmin(id,pw){
    return adminPost({op:"setpw",id:id,newpw:pw}).then(function(){if(id==="admin"&&S.sess&&S.sess.role==="admin")S.apw=pw;if(S.pwl)S.pwl[id]=pw;return db.reload()});
  }

  // Abgleich einer eingetragenen Ziehung mit den Quellen
  function placeCls(hitsList){ // liefert Funktion h -> "g1"/"g2"/""
    var u=hitsList.filter(function(x){return x>0}).sort(function(a,b){return b-a}).filter(function(x,i,a){return a.indexOf(x)===i});
    var top=u[0],sec=u[1];
    return function(h){return h>0&&h===top?"g1":h>0&&h===sec?"g2":""};
  }
  // Abgleich einer Ziehung mit den Quellen: gespeicherte Bestätigung + aktueller Abruf
  var SRCN={lottobayern:"LOTTO Bayern",lottohessen:"LOTTO Hessen",lottode:"LOTTO.de"};
  function srcBadge(d){
    if(!d||!d.date)return "";
    var key=d.numbers.slice().sort(function(a,b){return a-b}).join(","),res={};
    if(d.src)Object.keys(d.src).forEach(function(id){if(SRCN[id])res[id]=d.src[id]===true});
    (S.lottoSrc||[]).forEach(function(x){if(!SRCN[x.id])return;var n=x.draws&&x.draws[d.date];if(n)res[x.id]=n.join(",")===key});
    var ids=Object.keys(res);if(!ids.length)return '<span class="srcb none" title="Noch von keiner Quelle bestätigt">–</span>';
    var same=ids.filter(function(id){return res[id]}),ok=same.length===ids.length;
    return '<span class="srcb '+(ok?"ok":"warn")+'" title="Bestätigt von: '+esc(same.map(function(id){return SRCN[id]}).join(", ")||"keiner")+'">'+(ok?"✓ ":"⚠ ")+same.length+"/"+ids.length+"</span>";
  }
  // Tipp auf Datum/Quellenanzeige: wer hat die Zahlen wann abgerufen bzw. eingetragen
  function byInfo(d){
    if(!d||!d.date)return "";
    var m;
    if(d.by){
      var who=d.by==="admin"?(ADMINP.name||"Admin"):pname(d.by);
      var t=d.at?new Date(d.at).toLocaleDateString("de-DE",{day:"2-digit",month:"2-digit",year:"numeric"})+" um "+new Date(d.at).toLocaleTimeString("de-DE",{hour:"2-digit",minute:"2-digit"})+" Uhr":"";
      m=(d.by==="cron"?"Automatisch vom Server abgerufen":(d.man?"Manuell eingetragen von ":"Abgerufen von ")+who)+(t?" am "+t:"")+".";
    }else m="Für diese Ziehung ist nicht gespeichert, wer die Zahlen abgerufen hat (eingetragen vor dem Update).";
    return esc(m).replace(/"/g,"&quot;");
  }
  function loadSources(){if(!S.sess)return;post({op:"lotto"}).then(function(j){if(j.sources){S.lottoSrc=j.sources;render()}}).catch(function(){})}
  function pendingDraw(){
    if(!S.active||S.ended)return null;
    var d=new Date(),m=d.getHours()*60+d.getMinutes(),k=null;
    if(d.getDay()===6&&m>=19*60+25)k=ymd(d);
    else if(d.getDay()===0&&m<6*60){var y=new Date(d);y.setDate(y.getDate()-1);k=ymd(y)}
    if(!k||freeSaturdays().indexOf(k)<0)return null;
    return k;
  }
  function drawsListHtml(list,adm){
    var pk=list===S.rdraws?pendingDraw():null,ph="";
    if(pk){var q=pk.split("-"),lc=S.lastCheck?new Date(S.lastCheck).toLocaleTimeString("de-DE",{hour:"2-digit",minute:"2-digit",second:"2-digit"})+" Uhr":"noch keine";
      var fl=S.checkFlash&&Date.now()-S.checkFlash<4000;
      var cmp=lottoCompare(pk),srcs=S.lottoSrc||[],info="";
      if(cmp.groups.length===1)info='<span class="chk ok">Zahlen gefunden – werden gleich eingetragen</span><br>';
      else if(cmp.groups.length>1)info='<span class="chk" style="color:var(--bad)">Quellen melden unterschiedliche Zahlen – bitte von einem Admin prüfen lassen</span><br>';
      var lerr=srcs.filter(function(x){return x.id==="lottode"&&x.err})[0];
      
      var st=S.checking?'<span class="chk run">Frage Quellen ab …</span>':(info+(fl&&!cmp.groups.length?'<span class="chk ok">✓ Gerade abgefragt – noch keine Zahlen</span>':'<span class="msg">Letzte Abfrage: '+lc+"</span>"));
      var ref='<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path fill="currentColor" d="M17.65 6.35A7.95 7.95 0 0 0 12 4a8 8 0 1 0 7.75 10h-2.08A6 6 0 1 1 12 6c1.66 0 3.14.69 4.22 1.78L13 11h7V4l-2.35 2.35z"/></svg>';
      ph='<div class="drow pend'+(fl?" flash":"")+'"><div class="dn">'+(list.length+1)+'.</div><div class="dd">'+q[2]+"."+q[1]+"."+q[0]+'</div><div class="pinfo"><b>Zahlen noch nicht da</b><br>'+st+'</div><button class="rbtn'+(S.checking?" spin":"")+'" data-act="pendcheck" title="Jetzt abfragen" aria-label="Zahlen jetzt abfragen"'+(S.checking?" disabled":"")+">"+ref+"</button></div>";}
    if(!list.length)return ph||'<p class="msg">Noch keine Ziehung.</p>';
    var r=list.map(function(x,i){return{x:x,i:i}}).sort(function(a,b){return (a.x.date||"")<(b.x.date||"")?1:(a.x.date||"")>(b.x.date||"")?-1:b.i-a.i}),h="";
    var sd=function(x){if(!x)return "–";var q=x.split("-");return q[2]+"."+q[1]+"."+q[0]};
    var bin='<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path fill="currentColor" d="M9 3h6l1 2h4v2H4V5h4l1-2zm-3 6h12l-1 12H7L6 9zm4 2v8h2v-8h-2zm4 0v8h2v-8h-2z"/></svg>';
    h+=ph;
    r.forEach(function(o,pos){h+='<div class="drow"><div class="dn">'+(r.length-pos)+'.</div><div class="dd">'+(o.x.date?'<button class="ddbtn" data-act="dinfo" data-msg="'+byInfo(o.x)+'" title="Wer hat die Zahlen abgerufen?">'+sd(o.x.date)+srcBadge(o.x)+"</button>":sd(o.x.date))+"</div>"+nums(o.x.numbers)+(adm?'<button class="trash admtrash" data-act="ddel" data-i="'+o.i+'" title="Ziehung löschen" aria-label="Ziehung vom '+fdate(o.x.date)+' löschen">'+bin+"</button>":"")+"</div>"});
    return h;
  }
  function drawSugHtml(){
    var h="";
    (S.lottoOpen||[]).forEach(function(d){
      if(freeSaturdays().indexOf(d)<0)return;var c=lottoCompare(d);if(!c.groups.length)return;
      var conflict=c.groups.length>1;
      h+='<div style="background:var(--bg);border-radius:8px;padding:10px;margin-bottom:8px"><b>'+fdate(d)+'</b>'+(conflict?' <span class="neg">– Quellen widersprechen sich!</span>':"");
      c.groups.forEach(function(g,k){h+='<div class="tr" style="border-top:'+(k?"1px solid var(--line)":"0")+'"><span>'+nums(g.n)+'<br><span class="msg"><b>'+g.by.length+' von '+c.total+' Quellen</b> melden diese Zahlen ('+g.by.map(esc).join(", ")+')</span></span><button data-act="lottosug" data-d="'+d+'" data-k="'+k+'">Übernehmen</button></div>'});
      h+="</div>";
    });
    return h;
  }
  // Runden zeitlich sortieren (nachgetragene alte Runden landen an der richtigen Stelle)
  var IMPORTS=[
    {name:"Runde 14.03.2026 – 06.06.2026",p:[["9f220skwzdfjepbg0b6a","Uwe",[4,5,7,8,13,14,20,31,48,49]],["zq2n0ah0zl7k242vhxne","Sabine",[1,8,12,19,28,33,35,40,44,48]],["628ef3d38929366da7a6","Kathi",[7,8,9,21,23,26,27,29,31,49]],["admin","Frederik",[2,5,9,13,20,22,31,39,41,47]],["bedf7d75a07a51f763b6","Elena",[3,7,12,17,22,26,34,39,44,48]],["89d74c6eaa047f0a8995","KlausGabi",[6,7,16,17,23,30,33,42,45,49]],["aaf3abdbff78adba8ce4","Stefanie",[1,2,5,6,7,16,24,34,37,49]],["47af65c511c2f24399ba","Horst",[8,10,15,19,26,28,31,33,45,49]],["c41e289d66dccd4f3f11","Maximilian",[7,12,17,19,23,28,31,34,42,48]],["ed7cc30a7e270933be56","Jacqueline",[1,3,12,15,19,24,33,37,40,41]],["b06effwzuxluolhc36c4","Ingrid",[1,3,6,13,17,19,23,26,35,47]]],d:[["2026-03-14",[19,20,28,32,44,45]],["2026-03-21",[2,7,19,24,29,43]],["2026-03-28",[5,20,24,33,34,42]],["2026-04-04",[6,15,18,23,28,48]],["2026-04-11",[17,23,32,33,34,46]],["2026-04-18",[18,28,34,37,44,48]],["2026-04-25",[6,12,15,20,35,49]],["2026-05-02",[1,5,9,20,21,32]],["2026-05-09",[2,3,12,36,39,43]],["2026-05-16",[7,11,20,23,27,30]],["2026-05-23",[2,6,8,11,14,39]],["2026-05-30",[3,10,14,27,41,48]],["2026-06-06",[8,16,17,23,30,32]]]},
    {name:"Runde 29.11.2025 – 07.03.2026",p:[["9f220skwzdfjepbg0b6a","Uwe",[4,5,7,8,13,14,20,31,48,49]],["zq2n0ah0zl7k242vhxne","Sabine",[1,8,12,19,28,33,35,40,44,48]],["628ef3d38929366da7a6","Kathi",[7,8,9,21,23,26,27,29,31,49]],["admin","Frederik",[2,5,9,13,20,22,31,39,41,47]],["bedf7d75a07a51f763b6","Elena",[3,7,12,17,22,26,34,39,44,48]],["89d74c6eaa047f0a8995","KlausGabi",[6,7,16,17,23,30,33,42,45,49]],["aaf3abdbff78adba8ce4","Stefanie",[1,2,5,6,7,16,24,34,37,49]],["47af65c511c2f24399ba","Horst",[8,10,15,19,26,28,31,33,45,49]],["1b88fd70a445c6559a43","Ina",[5,7,8,11,21,25,26,30,33,42]],["c41e289d66dccd4f3f11","Maximilian",[7,12,17,19,23,28,31,34,42,48]],["ed7cc30a7e270933be56","Jacqueline",[1,3,12,15,19,24,33,37,40,41]],["b06effwzuxluolhc36c4","Ingrid",[1,3,6,13,17,19,23,26,35,47]]],d:[["2025-11-29",[1,13,16,22,25,44]],["2025-12-06",[15,26,27,33,35,37]],["2025-12-13",[6,11,21,32,37,45]],["2025-12-20",[12,23,32,33,40,42]],["2025-12-27",[7,10,27,28,38,46]],["2026-01-03",[3,8,11,12,16,46]],["2026-01-10",[1,4,7,9,13,29]],["2026-01-17",[12,21,22,37,46,49]],["2026-01-24",[1,7,28,32,47,49]],["2026-01-31",[8,19,30,37,38,49]],["2026-02-07",[7,11,20,25,28,49]],["2026-02-14",[3,9,19,20,40,43]],["2026-02-21",[2,8,9,29,39,44]],["2026-02-28",[1,6,19,33,44,45]],["2026-03-07",[5,16,20,38,39,41]]]},
    {name:"Runde 23.08.2025 – 22.11.2025",p:[["9f220skwzdfjepbg0b6a","Uwe",[4,5,7,8,13,14,20,31,48,49]],["zq2n0ah0zl7k242vhxne","Sabine",[1,8,12,19,28,33,35,40,44,48]],["628ef3d38929366da7a6","Kathi",[7,8,9,21,23,26,27,29,31,49]],["admin","Frederik",[2,5,9,13,20,22,31,39,41,47]],["bedf7d75a07a51f763b6","Elena",[3,7,12,17,22,26,34,39,44,48]],["89d74c6eaa047f0a8995","KlausGabi",[6,7,16,17,23,30,33,42,45,49]],["aaf3abdbff78adba8ce4","Stefanie",[1,2,5,6,7,16,24,34,37,49]],["47af65c511c2f24399ba","Horst",[8,10,15,19,26,28,31,33,45,49]],["1b88fd70a445c6559a43","Ina",[5,7,8,11,21,25,26,30,33,42]],["c41e289d66dccd4f3f11","Maximilian",[7,12,17,19,23,28,31,34,42,48]],["ed7cc30a7e270933be56","Jacqueline",[1,3,12,15,19,24,33,37,40,41]],["b06effwzuxluolhc36c4","Ingrid",[1,3,6,13,17,19,23,26,35,47]]],d:[["2025-08-23",[3,9,13,21,23,27]],["2025-08-30",[5,11,13,39,42,48]],["2025-09-06",[2,4,16,29,44,45]],["2025-09-13",[2,8,15,23,25,43]],["2025-09-20",[6,13,15,19,43,44]],["2025-09-27",[8,11,14,20,36,38]],["2025-10-04",[2,11,12,23,29,37]],["2025-10-11",[13,17,22,23,28,36]],["2025-10-18",[2,18,25,42,44,47]],["2025-10-25",[16,17,23,30,39,42]],["2025-11-01",[7,18,28,29,35,38]],["2025-11-08",[2,10,16,26,39,44]],["2025-11-15",[6,9,12,13,32,39]],["2025-11-22",[15,18,21,29,32,33]]]},
    {name:"Runde 31.05.2025 – 16.08.2025",p:[["9f220skwzdfjepbg0b6a","Uwe",[4,5,7,8,13,14,20,31,48,49]],["zq2n0ah0zl7k242vhxne","Sabine",[1,8,12,19,28,33,35,40,44,48]],["628ef3d38929366da7a6","Kathi",[7,8,9,21,23,26,27,29,31,49]],["admin","Frederik",[2,5,9,13,20,22,31,39,41,47]],["bedf7d75a07a51f763b6","Elena",[3,7,12,17,22,26,34,39,44,48]],["89d74c6eaa047f0a8995","KlausGabi",[6,7,16,17,23,30,33,42,45,49]],["aaf3abdbff78adba8ce4","Stefanie",[1,2,5,6,7,16,24,34,37,49]],["47af65c511c2f24399ba","Horst",[8,10,15,19,26,28,31,33,45,49]],["1b88fd70a445c6559a43","Ina",[5,7,8,11,21,25,26,30,33,42]],["c41e289d66dccd4f3f11","Maximilian",[7,12,17,19,23,28,31,34,42,48]],["ed7cc30a7e270933be56","Jacqueline",[1,3,12,15,19,24,33,37,40,41]],["b06effwzuxluolhc36c4","Ingrid",[1,3,6,13,17,19,23,26,35,47]]],d:[["2025-05-31",[1,13,14,20,21,36]],["2025-06-07",[13,17,23,25,40,46]],["2025-06-14",[3,19,24,28,30,39]],["2025-06-21",[7,12,16,19,30,36]],["2025-06-28",[7,10,11,20,23,37]],["2025-07-05",[1,8,29,37,42,44]],["2025-07-12",[10,20,23,26,31,44]],["2025-07-19",[4,6,12,35,36,40]],["2025-07-26",[6,7,17,28,37,42]],["2025-08-02",[9,14,17,20,27,48]],["2025-08-09",[1,6,8,20,22,46]],["2025-08-16",[10,21,33,35,36,44]]]},
    {name:"Runde 11.01.2025 – 24.05.2025",p:[["9f220skwzdfjepbg0b6a","Uwe",[4,5,7,8,13,14,20,31,48,49]],["zq2n0ah0zl7k242vhxne","Sabine",[1,8,12,19,28,33,35,40,44,48]],["628ef3d38929366da7a6","Kathi",[7,8,9,21,23,26,27,29,31,49]],["admin","Frederik",[2,5,9,13,20,22,31,39,41,47]],["bedf7d75a07a51f763b6","Elena",[3,7,12,17,22,26,34,39,44,48]],["89d74c6eaa047f0a8995","KlausGabi",[6,7,16,17,23,30,33,42,45,49]],["aaf3abdbff78adba8ce4","Stefanie",[1,2,5,6,7,16,24,34,37,49]],["47af65c511c2f24399ba","Horst",[1,4,7,15,22,24,25,30,35,36]],["1b88fd70a445c6559a43","Ina",[1,5,7,8,21,26,29,30,33,48]],["c41e289d66dccd4f3f11","Maximilian",[7,12,17,19,23,28,31,34,42,48]],["ed7cc30a7e270933be56","Jacqueline",[1,3,12,15,19,24,33,37,40,41]]],d:[["2025-01-11",[10,22,26,27,30,33]],["2025-01-18",[3,12,16,20,26,33]],["2025-01-25",[10,11,25,36,48,49]],["2025-02-01",[8,9,11,22,25,27]],["2025-02-08",[13,16,20,27,47,49]],["2025-02-15",[2,18,23,29,43,48]],["2025-02-22",[6,8,12,26,28,34]],["2025-03-01",[11,25,26,30,36,44]],["2025-03-08",[13,25,26,27,41,44]],["2025-03-15",[6,11,30,35,36,47]],["2025-03-22",[11,20,28,30,35,41]],["2025-03-29",[18,25,31,39,46,47]],["2025-04-05",[10,12,21,35,40,41]],["2025-04-12",[14,15,18,20,29,36]],["2025-04-19",[12,20,31,37,41,47]],["2025-04-26",[4,9,13,26,41,44]],["2025-05-03",[20,25,28,37,44,48]],["2025-05-10",[17,23,32,34,46,48]],["2025-05-17",[4,12,15,21,34,36]],["2025-05-24",[5,10,11,12,33,35]]]},
    {name:"Runde 05.10.2024 – 04.01.2025",p:[["9f220skwzdfjepbg0b6a","Uwe",[4,5,7,8,13,14,20,31,48,49]],["zq2n0ah0zl7k242vhxne","Sabine",[1,8,12,19,28,33,35,40,44,48]],["628ef3d38929366da7a6","Kathi",[7,8,9,21,23,26,27,29,31,49]],["admin","Frederik",[2,5,9,13,20,22,31,39,41,47]],["bedf7d75a07a51f763b6","Elena",[3,7,12,17,22,26,34,39,44,48]],["89d74c6eaa047f0a8995","KlausGabi",[6,7,16,17,23,30,33,42,45,49]],["aaf3abdbff78adba8ce4","Stefanie",[1,2,5,6,7,16,24,34,37,49]],["47af65c511c2f24399ba","Horst",[1,4,7,15,22,24,25,30,35,36]],["1b88fd70a445c6559a43","Ina",[1,5,7,8,21,26,29,30,33,48]],["c41e289d66dccd4f3f11","Maximilian",[7,12,17,19,23,28,31,34,42,48]],["ed7cc30a7e270933be56","Jacqueline",[1,4,12,22,25,30,37,39,40,44]]],d:[["2024-10-05",[5,10,12,28,40,44]],["2024-10-12",[5,14,15,33,40,44]],["2024-10-19",[1,8,19,31,41,43]],["2024-10-26",[5,8,16,21,43,49]],["2024-11-02",[8,9,17,20,37,40]],["2024-11-09",[2,18,33,39,40,47]],["2024-11-16",[11,14,15,19,39,40]],["2024-11-23",[3,8,17,26,42,44]],["2024-11-30",[7,13,33,37,38,42]],["2024-12-07",[6,15,19,30,32,37]],["2024-12-14",[1,4,9,14,27,44]],["2024-12-21",[3,6,8,34,39,44]],["2024-12-28",[7,13,18,28,40,44]],["2025-01-04",[2,6,24,30,36,45]]]},
    {name:"Runde 11.05.2024 – 28.09.2024",p:[["9f220skwzdfjepbg0b6a","Uwe",[4,5,7,8,13,14,20,31,48,49]],["zq2n0ah0zl7k242vhxne","Sabine",[1,8,12,19,28,33,35,40,44,48]],["628ef3d38929366da7a6","Kathi",[7,8,9,21,23,26,27,29,31,49]],["admin","Frederik",[2,5,9,13,20,22,31,39,41,47]],["bedf7d75a07a51f763b6","Elena",[3,7,12,17,22,26,34,39,44,48]],["89d74c6eaa047f0a8995","KlausGabi",[6,7,16,17,23,30,33,42,45,49]],["aaf3abdbff78adba8ce4","Stefanie",[1,2,5,6,7,16,24,34,37,49]],["47af65c511c2f24399ba","Horst",[1,4,7,15,22,24,25,30,35,36]],["1b88fd70a445c6559a43","Ina",[3,5,7,9,11,22,26,29,37,41]],["c41e289d66dccd4f3f11","Maximilian",[7,12,17,19,23,28,31,34,42,48]],["ed7cc30a7e270933be56","Jacqueline",[1,4,12,22,25,30,37,39,44,48]]],d:[["2024-05-11",[5,22,25,29,30,36]],["2024-05-18",[1,2,28,36,43,49]],["2024-05-25",[8,15,24,32,38,41]],["2024-06-01",[8,9,10,27,35,41]],["2024-06-08",[5,10,15,22,31,40]],["2024-06-15",[3,16,30,31,38,49]],["2024-06-22",[8,9,11,21,25,30]],["2024-06-29",[11,15,16,19,30,35]],["2024-07-06",[1,6,13,29,35,49]],["2024-07-13",[9,10,17,25,37,42]],["2024-07-20",[5,8,19,29,30,35]],["2024-07-27",[4,20,23,25,27,34]],["2024-08-03",[1,10,12,14,31,44]],["2024-08-10",[5,14,19,20,26,43]],["2024-08-17",[2,27,35,40,45,46]],["2024-08-24",[4,12,24,26,29,47]],["2024-08-31",[6,11,21,24,44,48]],["2024-09-07",[5,8,14,26,32,43]],["2024-09-14",[2,10,14,23,25,31]],["2024-09-21",[11,18,28,30,43,46]],["2024-09-28",[6,16,17,26,30,33]]]},
    {name:"Runde 17.02.2024 – 04.05.2024",p:[["9f220skwzdfjepbg0b6a","Uwe",[4,5,7,8,13,14,20,31,48,49]],["zq2n0ah0zl7k242vhxne","Sabine",[1,8,12,19,28,33,35,40,44,48]],["628ef3d38929366da7a6","Kathi",[7,8,9,21,23,26,27,29,31,49]],["admin","Frederik",[2,5,9,13,20,22,31,39,41,47]],["bedf7d75a07a51f763b6","Elena",[3,7,12,17,22,26,34,39,44,48]],["89d74c6eaa047f0a8995","KlausGabi",[6,7,16,17,23,30,33,42,45,49]],["aaf3abdbff78adba8ce4","Stefanie",[1,2,5,6,7,16,24,34,37,49]],["47af65c511c2f24399ba","Horst",[1,4,7,15,22,24,25,30,35,36]],["1b88fd70a445c6559a43","Ina",[3,5,7,9,11,22,26,29,37,41]],["c41e289d66dccd4f3f11","Maximilian",[7,12,17,19,23,28,31,34,42,48]],["b06effwzuxluolhc36c4","Ingrid",[1,8,12,19,23,26,38,39,42,47]],["ed7cc30a7e270933be56","Jacqueline",[1,4,13,16,24,28,30,36,41,47]]],d:[["2024-02-17",[8,23,31,34,36,40]],["2024-02-24",[2,21,28,34,40,49]],["2024-03-02",[6,8,18,26,33,37]],["2024-03-09",[1,5,10,20,41,48]],["2024-03-16",[5,16,19,25,40,48]],["2024-03-23",[1,4,21,32,38,40]],["2024-03-30",[5,10,16,21,27,33]],["2024-04-06",[7,11,13,20,35,41]],["2024-04-13",[3,6,10,32,33,47]],["2024-04-20",[7,17,28,35,44,49]],["2024-04-27",[8,27,43,45,46,48]],["2024-05-04",[9,10,27,29,38,47]]]},
    {name:"Runde 16.12.2023 – 10.02.2024",p:[["9f220skwzdfjepbg0b6a","Uwe",[4,5,7,8,13,14,20,31,48,49]],["zq2n0ah0zl7k242vhxne","Sabine",[1,8,12,19,28,33,35,40,44,48]],["628ef3d38929366da7a6","Kathi",[7,8,9,21,23,26,27,29,31,49]],["admin","Frederik",[2,5,9,13,20,22,31,39,41,47]],["bedf7d75a07a51f763b6","Elena",[3,7,12,17,22,26,34,39,44,48]],["89d74c6eaa047f0a8995","KlausGabi",[6,7,16,17,23,30,33,42,45,49]],["aaf3abdbff78adba8ce4","Stefanie",[1,2,5,6,7,16,24,34,37,49]],["47af65c511c2f24399ba","Horst",[1,4,7,15,22,24,25,30,35,36]],["1b88fd70a445c6559a43","Ina",[3,5,7,9,11,22,26,29,37,41]],["c41e289d66dccd4f3f11","Maximilian",[7,12,17,19,23,28,31,34,42,48]],["b06effwzuxluolhc36c4","Ingrid",[1,8,12,19,23,26,38,39,42,47]],["ed7cc30a7e270933be56","Jacqueline",[1,4,13,16,24,28,30,36,41,47]]],d:[["2023-12-16",[2,7,12,22,31,48]],["2023-12-23",[1,4,8,12,17,22]],["2023-12-30",[4,26,41,44,47,48]],["2024-01-06",[3,5,14,18,34,47]],["2024-01-13",[1,6,8,26,27,48]],["2024-01-20",[1,8,11,25,45,49]],["2024-01-27",[14,20,24,29,33,43]],["2024-02-03",[3,14,19,21,23,24]],["2024-02-10",[1,19,33,37,39,47]]]},
    {name:"Runde 14.10.2023 – 09.12.2023",p:[["9f220skwzdfjepbg0b6a","Uwe",[6,13,20,21,26,28,31,38,43,45]],["zq2n0ah0zl7k242vhxne","Sabine",[1,8,12,19,28,33,35,40,44,48]],["628ef3d38929366da7a6","Kathi",[7,8,9,21,23,26,27,29,31,49]],["admin","Frederik",[2,5,9,13,20,22,31,39,41,47]],["bedf7d75a07a51f763b6","Elena",[3,7,12,17,22,26,34,39,44,48]],["89d74c6eaa047f0a8995","KlausGabi",[6,7,16,17,23,30,33,42,45,49]],["aaf3abdbff78adba8ce4","Stefanie",[1,2,5,6,7,16,24,34,37,49]],["47af65c511c2f24399ba","Horst",[1,4,7,15,22,24,25,30,35,36]],["1b88fd70a445c6559a43","Ina",[3,5,7,9,11,22,26,29,37,41]],["c41e289d66dccd4f3f11","Maximilian",[7,12,17,19,23,28,31,34,42,48]],["b06effwzuxluolhc36c4","Ingrid",[1,8,12,19,23,26,38,39,42,47]],["ed7cc30a7e270933be56","Jacqueline",[1,4,13,16,24,28,30,36,41,47]]],d:[["2023-10-14",[8,10,22,29,31,35]],["2023-10-21",[3,9,10,14,33,37]],["2023-10-28",[1,5,7,26,32,38]],["2023-11-04",[1,6,16,20,23,27]],["2023-11-11",[9,25,26,40,45,49]],["2023-11-18",[10,18,23,27,28,38]],["2023-11-25",[3,27,32,35,38,47]],["2023-12-02",[10,24,29,35,36,47]],["2023-12-09",[16,21,30,38,42,48]]]},
    {name:"Runde 12.08.2023 – 07.10.2023",p:[["9f220skwzdfjepbg0b6a","Uwe",[6,13,20,21,26,28,31,38,43,45]],["zq2n0ah0zl7k242vhxne","Sabine",[1,8,12,19,28,33,35,40,44,48]],["628ef3d38929366da7a6","Kathi",[7,8,9,21,23,26,27,29,31,49]],["admin","Frederik",[2,5,9,13,20,22,31,39,41,47]],["bedf7d75a07a51f763b6","Elena",[3,7,12,17,22,26,34,39,44,48]],["89d74c6eaa047f0a8995","KlausGabi",[6,7,16,17,23,30,33,42,45,49]],["aaf3abdbff78adba8ce4","Stefanie",[1,2,5,6,7,16,24,34,37,49]],["47af65c511c2f24399ba","Horst",[1,4,7,15,22,24,25,30,35,36]],["1b88fd70a445c6559a43","Ina",[3,5,7,9,11,22,26,29,37,41]],["c41e289d66dccd4f3f11","Maximilian",[7,12,17,19,23,28,31,34,42,48]],["b06effwzuxluolhc36c4","Ingrid",[1,8,12,19,23,26,38,39,42,47]],["ed7cc30a7e270933be56","Jacqueline",[1,4,13,16,24,28,30,36,41,47]]],d:[["2023-08-12",[19,20,24,33,40,43]],["2023-08-19",[10,17,22,31,36,37]],["2023-08-26",[7,12,36,37,39,42]],["2023-09-02",[22,25,27,28,34,47]],["2023-09-09",[2,22,25,28,42,48]],["2023-09-16",[19,30,32,36,41,46]],["2023-09-23",[11,12,17,32,33,39]],["2023-09-30",[1,17,20,36,42,45]],["2023-10-07",[11,14,22,23,32,42]]]},
    {name:"Runde 13.05.2023 – 05.08.2023",p:[["9f220skwzdfjepbg0b6a","Uwe",[6,13,20,21,26,28,31,38,43,45]],["zq2n0ah0zl7k242vhxne","Sabine",[1,8,12,19,28,33,35,40,44,48]],["628ef3d38929366da7a6","Kathi",[7,8,9,21,23,26,27,29,31,49]],["admin","Frederik",[2,10,13,19,20,21,30,35,40,44]],["bedf7d75a07a51f763b6","Elena",[3,4,8,13,20,25,26,31,39,43]],["89d74c6eaa047f0a8995","KlausGabi",[6,7,16,17,23,30,33,42,45,49]],["aaf3abdbff78adba8ce4","Stefanie",[1,2,5,6,7,16,24,34,37,49]],["47af65c511c2f24399ba","Horst",[1,4,7,15,22,24,25,30,35,36]],["1b88fd70a445c6559a43","Ina",[3,5,7,9,11,22,26,29,37,41]],["c41e289d66dccd4f3f11","Maximilian",[7,12,17,19,23,28,31,34,42,48]],["b06effwzuxluolhc36c4","Ingrid",[1,8,12,19,23,26,38,39,42,47]],["ed7cc30a7e270933be56","Jacqueline",[1,4,13,16,24,28,30,36,41,47]]],d:[["2023-05-13",[1,4,12,26,28,39]],["2023-05-20",[5,6,24,33,34,42]],["2023-05-27",[3,7,12,18,28,34]],["2023-06-03",[1,4,6,18,23,30]],["2023-06-10",[12,16,24,28,30,37]],["2023-06-17",[2,15,19,22,32,43]],["2023-06-24",[4,24,26,31,42,43]],["2023-07-01",[13,18,24,27,38,43]],["2023-07-08",[3,14,25,29,37,44]],["2023-07-15",[6,8,11,17,30,39]],["2023-07-22",[2,15,31,37,40,41]],["2023-07-29",[3,10,19,33,41,45]],["2023-08-05",[4,22,23,35,42,49]]]},
    {name:"Runde 11.03.2023 – 06.05.2023",p:[["9f220skwzdfjepbg0b6a","Uwe",[6,13,20,21,26,28,31,38,43,45]],["zq2n0ah0zl7k242vhxne","Sabine",[1,8,12,19,28,33,35,40,44,48]],["628ef3d38929366da7a6","Kathi",[7,8,9,10,17,18,21,26,34,42]],["admin","Frederik",[2,10,13,19,20,21,30,35,40,44]],["bedf7d75a07a51f763b6","Elena",[3,4,8,13,20,25,26,31,39,43]],["89d74c6eaa047f0a8995","KlausGabi",[6,7,16,17,23,30,33,42,45,49]],["aaf3abdbff78adba8ce4","Stefanie",[1,2,5,6,7,16,24,34,37,49]],["47af65c511c2f24399ba","Horst",[1,4,7,15,22,24,25,30,35,36]],["1b88fd70a445c6559a43","Ina",[3,5,7,9,11,22,26,29,37,41]],["c41e289d66dccd4f3f11","Maximilian",[7,12,17,19,23,28,31,34,42,48]],["b06effwzuxluolhc36c4","Ingrid",[1,8,12,19,23,26,38,39,42,47]],["ed7cc30a7e270933be56","Jacqueline",[1,4,13,16,24,28,30,36,41,47]]],d:[["2023-03-11",[17,20,22,23,27,32]],["2023-03-18",[3,5,9,23,27,44]],["2023-03-25",[10,15,16,21,35,36]],["2023-04-01",[27,28,33,36,42,45]],["2023-04-08",[2,16,26,34,40,49]],["2023-04-15",[7,12,22,33,34,43]],["2023-04-22",[13,21,26,34,41,48]],["2023-04-29",[9,13,14,23,24,40]],["2023-05-06",[7,9,18,19,31,47]]]},
    {name:"Runde 21.01.2023 – 04.03.2023",p:[["9f220skwzdfjepbg0b6a","Uwe",[6,13,20,21,26,28,31,38,43,45]],["zq2n0ah0zl7k242vhxne","Sabine",[1,8,12,19,28,33,35,40,44,48]],["628ef3d38929366da7a6","Kathi",[3,7,13,18,21,23,33,36,41,47]],["admin","Frederik",[2,10,13,19,20,21,30,35,40,44]],["bedf7d75a07a51f763b6","Elena",[3,4,8,13,20,25,26,31,39,43]],["89d74c6eaa047f0a8995","KlausGabi",[6,7,16,17,23,30,33,42,45,49]],["aaf3abdbff78adba8ce4","Stefanie",[1,2,5,6,7,16,24,34,37,49]],["47af65c511c2f24399ba","Horst",[1,4,7,15,22,24,25,30,35,36]],["1b88fd70a445c6559a43","Ina",[3,5,7,9,11,22,26,29,37,41]],["c41e289d66dccd4f3f11","Maximilian",[7,12,17,19,23,28,31,34,42,48]],["b06effwzuxluolhc36c4","Ingrid",[1,6,12,17,19,23,26,33,37,42]],["ed7cc30a7e270933be56","Jacqueline",[1,4,13,16,24,28,30,36,41,47]]],d:[["2023-01-21",[4,19,24,43,44,45]],["2023-01-28",[5,14,20,30,38,44]],["2023-02-04",[29,31,33,34,35,37]],["2023-02-11",[9,11,12,19,28,30]],["2023-02-18",[7,28,36,40,43,49]],["2023-02-25",[5,12,23,26,33,48]],["2023-03-04",[1,7,8,21,45,48]]]},
    {name:"Runde 15.10.2022 – 14.01.2023",p:[["9f220skwzdfjepbg0b6a","Uwe",[6,13,20,21,26,28,31,38,43,45]],["zq2n0ah0zl7k242vhxne","Sabine",[1,8,12,19,28,33,35,40,44,48]],["628ef3d38929366da7a6","Kathi",[3,7,13,18,21,23,33,36,41,47]],["admin","Frederik",[2,10,13,19,20,21,30,35,40,44]],["bedf7d75a07a51f763b6","Elena",[3,4,8,13,20,25,26,31,39,43]],["89d74c6eaa047f0a8995","KlausGabi",[6,7,16,17,23,30,33,42,45,49]],["aaf3abdbff78adba8ce4","Stefanie",[1,2,5,6,7,16,24,34,37,49]],["47af65c511c2f24399ba","Horst",[1,4,7,15,22,24,25,30,35,36]],["1b88fd70a445c6559a43","Ina",[3,5,7,9,11,22,26,29,37,41]],["c41e289d66dccd4f3f11","Maximilian",[7,12,17,19,23,28,31,34,42,48]],["b06effwzuxluolhc36c4","Ingrid",[1,6,12,17,19,23,26,33,37,42]],["ed7cc30a7e270933be56","Jacqueline",[1,4,13,16,24,28,30,36,41,47]]],d:[["2022-10-15",[11,29,32,37,43,48]],["2022-10-22",[1,4,14,24,31,46]],["2022-10-29",[5,9,11,13,20,34]],["2022-11-05",[12,27,32,35,39,42]],["2022-11-12",[4,7,12,14,21,47]],["2022-11-19",[4,13,20,21,34,42]],["2022-11-26",[11,24,31,32,34,48]],["2022-12-03",[4,10,29,41,42,45]],["2022-12-10",[3,5,17,23,26,31]],["2022-12-17",[1,3,37,42,44,45]],["2022-12-24",[7,18,28,29,37,41]],["2022-12-31",[4,13,16,18,32,46]],["2023-01-07",[10,11,18,20,26,40]],["2023-01-14",[6,12,24,38,42,43]]]},
    {name:"Runde 09.07.2022 – 08.10.2022",p:[["9f220skwzdfjepbg0b6a","Uwe",[6,13,20,21,26,28,31,38,43,45]],["zq2n0ah0zl7k242vhxne","Sabine",[1,8,12,19,28,33,35,40,44,48]],["628ef3d38929366da7a6","Kathi",[3,7,13,18,21,23,33,36,41,47]],["admin","Frederik",[3,5,10,13,21,27,30,34,40,45]],["bedf7d75a07a51f763b6","Elena",[1,3,4,8,9,12,13,20,25,44]],["89d74c6eaa047f0a8995","KlausGabi",[6,7,16,17,23,30,33,42,45,49]],["aaf3abdbff78adba8ce4","Stefanie",[1,2,5,6,7,16,24,34,37,49]],["47af65c511c2f24399ba","Horst",[1,4,7,15,22,24,25,30,35,36]],["1b88fd70a445c6559a43","Ina",[3,5,7,9,11,22,26,29,37,41]],["c41e289d66dccd4f3f11","Maximilian",[7,12,17,19,23,28,31,34,42,48]],["b06effwzuxluolhc36c4","Ingrid",[2,7,12,19,26,27,33,35,37,45]],["","Marion",[1,2,12,18,21,26,33,38,41,45]],["ed7cc30a7e270933be56","Jacqueline",[3,7,12,17,20,25,33,38,40,46]]],d:[["2022-07-09",[4,19,23,40,41,43]],["2022-07-16",[15,17,20,22,23,26]],["2022-07-23",[6,7,13,35,47,49]],["2022-07-30",[8,19,25,27,33,34]],["2022-08-06",[1,8,16,27,30,46]],["2022-08-13",[6,7,16,20,28,36]],["2022-08-20",[12,19,26,32,36,40]],["2022-08-27",[7,16,18,32,39,46]],["2022-09-03",[3,6,36,39,43,49]],["2022-09-10",[1,2,12,13,26,42]],["2022-09-17",[2,3,6,18,37,46]],["2022-09-24",[6,10,12,13,15,41]],["2022-10-01",[1,3,19,37,43,49]],["2022-10-08",[7,8,15,36,38,49]]]},
    {name:"Runde 30.04.2022 – 02.07.2022",p:[["9f220skwzdfjepbg0b6a","Uwe",[6,13,20,21,26,28,31,38,43,45]],["zq2n0ah0zl7k242vhxne","Sabine",[1,8,12,19,28,33,35,40,44,48]],["628ef3d38929366da7a6","Kathi",[3,8,13,18,21,23,29,31,43,47]],["admin","Frederik",[3,5,10,13,21,27,30,34,40,45]],["bedf7d75a07a51f763b6","Elena",[2,5,6,12,15,18,22,34,41,43]],["89d74c6eaa047f0a8995","KlausGabi",[6,7,16,17,23,30,33,42,45,49]],["aaf3abdbff78adba8ce4","Stefanie",[1,2,5,6,7,16,24,34,37,49]],["47af65c511c2f24399ba","Horst",[1,4,7,15,22,24,25,30,35,36]],["1b88fd70a445c6559a43","Ina",[3,5,7,9,11,22,26,29,37,41]],["df8ccca12a1f846e99b0","Lisa",[1,3,6,9,21,22,23,30,33,39]],["b06effwzuxluolhc36c4","Ingrid",[2,7,12,19,26,27,33,35,37,45]],["","Marion",[1,8,11,12,21,23,30,39,42,46]]],d:[["2022-04-30",[2,14,20,25,44,48]],["2022-05-07",[5,14,26,34,35,43]],["2022-05-14",[25,30,34,37,39,49]],["2022-05-21",[1,3,4,19,30,44]],["2022-05-28",[1,4,10,20,25,36]],["2022-06-04",[6,11,23,33,34,42]],["2022-06-11",[11,17,22,25,29,44]],["2022-06-18",[18,23,26,37,45,46]],["2022-06-25",[2,4,21,28,33,43]],["2022-07-02",[7,8,9,20,37,45]]]},
    {name:"Runde 22.01.2022 – 23.04.2022",p:[["9f220skwzdfjepbg0b6a","Uwe",[20,21,22,23,24,40,41,42,43,44]],["zq2n0ah0zl7k242vhxne","Sabine",[1,8,12,19,28,33,35,40,44,48]],["628ef3d38929366da7a6","Kathi",[3,8,13,18,21,23,29,31,43,47]],["admin","Frederik",[3,5,10,13,21,27,30,34,40,45]],["bedf7d75a07a51f763b6","Elena",[2,5,6,12,15,18,22,34,41,43]],["89d74c6eaa047f0a8995","KlausGabi",[6,7,16,17,23,30,33,42,45,49]],["aaf3abdbff78adba8ce4","Stefanie",[1,2,5,6,7,16,24,34,37,49]],["47af65c511c2f24399ba","Horst",[1,4,7,15,22,24,25,30,35,36]],["1b88fd70a445c6559a43","Ina",[3,5,7,9,11,22,26,29,37,41]],["df8ccca12a1f846e99b0","Lisa",[1,3,6,9,21,22,23,30,33,39]],["b06effwzuxluolhc36c4","Ingrid",[1,6,12,17,19,23,26,33,37,42]],["","Marion",[2,9,14,21,26,33,37,41,45,49]]],d:[["2022-01-22",[5,7,9,13,46,49]],["2022-01-29",[2,3,15,17,24,26]],["2022-02-05",[4,17,19,26,39,45]],["2022-02-12",[2,13,17,31,39,48]],["2022-02-19",[2,3,10,24,27,45]],["2022-02-26",[6,16,33,43,45,49]],["2022-03-05",[10,22,25,26,28,41]],["2022-03-12",[1,9,20,32,35,36]],["2022-03-19",[1,5,17,26,28,41]],["2022-03-26",[14,16,19,45,46,48]],["2022-04-02",[14,37,38,40,46,49]],["2022-04-09",[5,17,27,33,43,45]],["2022-04-16",[7,8,14,19,24,44]],["2022-04-23",[13,29,32,34,38,47]]]},
    {name:"Runde 18.09.2021 – 15.01.2022",p:[["9f220skwzdfjepbg0b6a","Uwe",[5,10,15,20,25,30,35,40,45,49]],["zq2n0ah0zl7k242vhxne","Sabine",[1,8,12,19,28,33,35,40,44,48]],["628ef3d38929366da7a6","Kathi",[3,5,8,11,16,21,23,33,37,44]],["admin","Frederik",[3,5,10,13,21,27,30,34,40,45]],["bedf7d75a07a51f763b6","Elena",[2,5,6,12,15,18,22,34,41,43]],["89d74c6eaa047f0a8995","KlausGabi",[6,7,16,17,23,30,33,42,45,49]],["aaf3abdbff78adba8ce4","Stefanie",[1,2,5,6,7,16,24,34,37,49]],["47af65c511c2f24399ba","Horst",[1,4,7,15,22,24,25,30,35,36]],["1b88fd70a445c6559a43","Ina",[3,5,7,9,11,22,26,29,37,41]],["df8ccca12a1f846e99b0","Lisa",[2,3,6,8,15,21,22,23,33,42]],["b06effwzuxluolhc36c4","Ingrid",[1,7,12,15,19,26,31,37,42,49]],["","Marion",[2,8,12,19,26,34,39,45,46,47]]],d:[["2021-09-18",[6,9,21,34,36,49]],["2021-09-25",[19,20,27,30,41,47]],["2021-10-02",[4,7,10,15,43,46]],["2021-10-09",[1,8,11,17,47,49]],["2021-10-16",[7,20,21,27,29,34]],["2021-10-23",[1,10,19,22,26,28]],["2021-10-30",[6,11,15,31,42,45]],["2021-11-06",[6,9,27,31,41,44]],["2021-11-13",[3,4,6,10,25,42]],["2021-11-20",[8,24,26,31,40,47]],["2021-11-27",[7,14,15,29,36,37]],["2021-12-04",[1,9,31,40,44,46]],["2021-12-11",[1,9,23,40,46,49]],["2021-12-18",[10,16,25,28,43,46]],["2021-12-25",[14,15,27,41,42,46]],["2022-01-01",[10,13,14,15,16,24]],["2022-01-08",[2,17,19,30,32,38]],["2022-01-15",[5,34,42,43,48,49]]]},
    {name:"Runde 24.07.2021 – 11.09.2021",p:[["9f220skwzdfjepbg0b6a","Uwe",[4,5,6,7,8,13,14,20,26,31]],["zq2n0ah0zl7k242vhxne","Sabine",[1,8,12,19,28,33,35,40,44,48]],["628ef3d38929366da7a6","Kathi",[4,6,12,17,21,27,29,32,33,37]],["admin","Frederik",[1,3,13,24,33,36,40,41,44,48]],["bedf7d75a07a51f763b6","Elena",[2,5,6,12,15,18,22,34,41,43]],["89d74c6eaa047f0a8995","KlausGabi",[6,7,16,17,23,30,33,42,45,49]],["aaf3abdbff78adba8ce4","Stefanie",[1,2,5,6,7,16,24,34,37,49]],["47af65c511c2f24399ba","Horst",[1,4,7,15,22,24,25,30,35,36]],["1b88fd70a445c6559a43","Ina",[3,5,7,9,11,22,26,29,37,41]],["df8ccca12a1f846e99b0","Lisa",[1,3,6,15,21,22,29,33,41,44]],["b06effwzuxluolhc36c4","Ingrid",[1,8,11,17,26,30,31,38,42,49]],["","Marion",[1,2,9,11,12,28,33,38,43,47]]],d:[["2021-07-24",[3,8,14,22,23,45]],["2021-07-31",[1,4,8,24,26,39]],["2021-08-07",[9,14,18,19,30,40]],["2021-08-14",[2,17,19,29,39,48]],["2021-08-21",[7,12,15,16,19,23]],["2021-08-28",[11,18,24,25,41,46]],["2021-09-04",[2,5,15,20,39,44]],["2021-09-11",[6,23,25,33,34,43]]]},
    {name:"Runde 03.04.2021 – 17.07.2021",p:[["9f220skwzdfjepbg0b6a","Uwe",[1,3,5,7,9,13,17,21,25,29]],["zq2n0ah0zl7k242vhxne","Sabine",[1,8,12,19,28,33,35,40,44,48]],["628ef3d38929366da7a6","Kathi",[5,7,22,26,31,39,41,43,45,48]],["admin","Frederik",[1,3,13,24,33,36,40,41,44,48]],["bedf7d75a07a51f763b6","Elena",[2,5,6,12,15,18,22,34,41,43]],["89d74c6eaa047f0a8995","KlausGabi",[6,7,16,17,23,30,33,42,45,49]],["aaf3abdbff78adba8ce4","Stefanie",[1,2,5,6,7,16,24,34,37,49]],["47af65c511c2f24399ba","Horst",[1,4,7,15,22,24,25,30,35,36]],["1b88fd70a445c6559a43","Ina",[3,5,7,9,11,22,26,29,37,41]],["b06effwzuxluolhc36c4","Ingrid",[1,8,11,17,26,30,31,38,42,49]]],d:[["2021-04-03",[5,23,29,34,36,40]],["2021-04-10",[4,6,9,15,27,45]],["2021-04-17",[18,22,25,26,36,48]],["2021-04-24",[1,4,24,25,34,48]],["2021-05-01",[1,15,21,37,42,43]],["2021-05-08",[10,13,22,23,42,47]],["2021-05-15",[2,5,15,25,26,41]],["2021-05-22",[3,8,17,38,40,43]],["2021-05-29",[9,10,16,44,45,46]],["2021-06-05",[5,14,31,35,44,47]],["2021-06-12",[1,5,11,23,29,49]],["2021-06-19",[11,19,21,29,35,36]],["2021-06-26",[13,17,19,24,29,45]],["2021-07-03",[5,9,10,18,20,49]],["2021-07-10",[2,8,25,32,40,47]],["2021-07-17",[17,25,30,33,38,49]]]},
    {name:"Runde 30.01.2021 – 27.03.2021",p:[["9f220skwzdfjepbg0b6a","Uwe",[1,3,5,7,9,13,17,21,25,29]],["zq2n0ah0zl7k242vhxne","Sabine",[1,8,12,19,28,33,35,40,44,48]],["628ef3d38929366da7a6","Kathi",[5,7,22,26,31,39,41,43,45,48]],["admin","Frederik",[1,3,13,24,33,36,40,41,44,48]],["bedf7d75a07a51f763b6","Elena",[2,5,6,12,15,18,22,34,41,43]],["89d74c6eaa047f0a8995","KlausGabi",[6,7,16,17,23,30,33,42,45,49]],["aaf3abdbff78adba8ce4","Stefanie",[1,2,5,6,7,16,24,34,37,49]],["47af65c511c2f24399ba","Horst",[1,5,11,14,21,23,30,35,41,45]],["1b88fd70a445c6559a43","Ina",[3,5,7,9,11,22,26,29,37,41]],["b06effwzuxluolhc36c4","Ingrid",[2,9,11,17,26,30,35,42,44,49]]],d:[["2021-01-30",[6,30,33,36,40,43]],["2021-02-06",[8,12,23,38,41,48]],["2021-02-13",[7,14,15,20,29,47]],["2021-02-20",[3,6,15,26,30,42]],["2021-02-27",[2,4,9,19,23,47]],["2021-03-06",[1,3,7,29,33,35]],["2021-03-13",[4,19,24,44,47,48]],["2021-03-20",[2,12,15,16,17,35]],["2021-03-27",[4,12,13,19,31,46]]]},
    {name:"Runde 03.10.2020 – 23.01.2021",p:[["9f220skwzdfjepbg0b6a","Uwe",[1,3,4,16,23,44,45,47,48,49]],["zq2n0ah0zl7k242vhxne","Sabine",[1,8,12,19,28,33,35,40,44,48]],["628ef3d38929366da7a6","Kathi",[4,9,12,17,19,25,31,37,42,48]],["admin","Frederik",[3,4,13,17,20,22,30,37,43,47]],["bedf7d75a07a51f763b6","Elena",[2,5,6,12,15,18,22,34,41,43]],["89d74c6eaa047f0a8995","KlausGabi",[6,7,16,17,23,30,33,42,45,49]],["aaf3abdbff78adba8ce4","Stefanie",[1,2,5,6,7,16,24,34,37,49]],["47af65c511c2f24399ba","Horst",[1,5,11,14,21,23,30,35,41,45]],["1b88fd70a445c6559a43","Ina",[3,5,7,9,11,22,26,29,37,41]],["b06effwzuxluolhc36c4","Ingrid",[2,6,11,19,26,30,35,38,43,49]]],d:[["2020-10-03",[10,13,20,25,33,48]],["2020-10-10",[4,8,16,22,28,33]],["2020-10-17",[2,5,9,16,41,48]],["2020-10-24",[1,6,20,22,24,40]],["2020-10-31",[1,8,11,21,26,28]],["2020-11-07",[24,32,33,36,40,45]],["2020-11-14",[1,10,16,18,20,37]],["2020-11-21",[1,13,14,25,27,39]],["2020-11-28",[2,13,27,28,35,47]],["2020-12-05",[12,15,25,33,41,48]],["2020-12-12",[1,2,3,21,39,45]],["2020-12-19",[3,6,22,31,47,48]],["2020-12-26",[2,5,7,12,13,32]],["2021-01-02",[7,8,16,28,30,34]],["2021-01-09",[7,16,19,20,30,41]],["2021-01-16",[1,5,15,35,37,45]],["2021-01-23",[12,13,16,18,32,49]]]},
    {name:"Runde 08.08.2020 – 26.09.2020",p:[["9f220skwzdfjepbg0b6a","Uwe",[7,10,14,20,22,27,31,36,41,46]],["zq2n0ah0zl7k242vhxne","Sabine",[6,13,18,21,25,29,33,39,44,46]],["628ef3d38929366da7a6","Kathi",[3,4,11,13,27,31,33,38,41,47]],["admin","Frederik",[4,8,11,13,22,23,30,44,47,48]],["bedf7d75a07a51f763b6","Elena",[2,5,6,12,15,18,22,34,41,43]],["89d74c6eaa047f0a8995","KlausGabi",[6,7,16,17,23,30,33,42,45,49]],["aaf3abdbff78adba8ce4","Stefanie",[1,2,5,6,7,16,24,34,37,49]],["47af65c511c2f24399ba","Horst",[2,5,7,10,14,22,28,33,44,45]],["1b88fd70a445c6559a43","Ina",[2,4,8,11,18,22,29,33,40,45]],["b06effwzuxluolhc36c4","Ingrid",[2,9,17,26,28,30,35,38,42,49]]],d:[["2020-08-08",[8,14,18,25,28,48]],["2020-08-15",[16,24,31,40,44,46]],["2020-08-22",[1,2,8,10,29,37]],["2020-08-29",[1,12,19,20,36,48]],["2020-09-05",[1,3,7,13,19,44]],["2020-09-12",[11,16,28,40,41,45]],["2020-09-19",[1,8,23,29,35,38]],["2020-09-26",[6,8,12,22,27,47]]]},
    {name:"Runde 25.04.2020 – 25.07.2020",p:[["9f220skwzdfjepbg0b6a","Uwe",[5,11,14,22,24,26,30,38,40,46]],["zq2n0ah0zl7k242vhxne","Sabine",[4,9,12,18,21,24,34,36,44,47]],["628ef3d38929366da7a6","Kathi",[1,4,8,12,21,26,32,39,42,49]],["admin","Frederik",[2,7,13,14,20,31,35,41,43,47]],["bedf7d75a07a51f763b6","Elena",[1,8,12,18,22,28,34,39,45,49]],["89d74c6eaa047f0a8995","KlausGabi",[6,7,16,17,23,30,33,42,45,49]],["aaf3abdbff78adba8ce4","Stefanie",[1,2,5,6,7,16,24,34,37,49]],["47af65c511c2f24399ba","Horst",[2,7,15,22,28,30,33,35,39,44]],["1b88fd70a445c6559a43","Ina",[1,3,6,8,11,14,21,22,33,44]],["df8ccca12a1f846e99b0","Lisa",[2,11,16,18,22,28,31,33,40,42]],["b06effwzuxluolhc36c4","Ingrid",[2,6,11,19,26,28,35,38,42,49]]],d:[["2020-04-25",[4,11,17,19,25,30]],["2020-05-02",[4,10,11,16,27,49]],["2020-05-09",[2,9,17,22,23,36]],["2020-05-16",[3,6,8,11,47,48]],["2020-05-23",[1,4,11,17,27,35]],["2020-05-30",[5,18,33,35,42,43]],["2020-06-06",[16,18,21,25,40,49]],["2020-06-13",[14,20,36,38,41,43]],["2020-06-20",[1,2,7,11,14,40]],["2020-06-27",[14,21,24,27,42,49]],["2020-07-04",[6,17,19,33,36,49]],["2020-07-11",[8,16,29,32,38,46]],["2020-07-18",[8,11,25,28,34,49]],["2020-07-25",[2,4,10,18,27,37]]]},
    {name:"Runde 07.03.2020 – 18.04.2020",p:[["9f220skwzdfjepbg0b6a","Uwe",[4,5,7,8,13,14,20,31,40,42]],["zq2n0ah0zl7k242vhxne","Sabine",[5,8,10,14,23,28,32,35,42,45]],["628ef3d38929366da7a6","Kathi",[1,3,11,13,26,29,33,36,41,47]],["admin","Frederik",[4,8,11,19,23,30,37,40,42,47]],["bedf7d75a07a51f763b6","Elena",[1,4,8,12,16,20,24,28,32,36]],["89d74c6eaa047f0a8995","KlausGabi",[6,7,16,17,23,30,33,42,45,49]],["aaf3abdbff78adba8ce4","Stefanie",[1,2,5,6,7,16,24,34,37,49]],["47af65c511c2f24399ba","Horst",[3,7,10,13,14,22,28,34,36,40]],["1b88fd70a445c6559a43","Ina",[1,3,5,6,7,11,19,21,30,40]],["df8ccca12a1f846e99b0","Lisa",[3,15,16,17,22,29,31,37,41,44]],["b06effwzuxluolhc36c4","Ingrid",[2,9,17,26,28,30,35,38,42,49]]],d:[["2020-03-07",[9,11,16,26,36,44]],["2020-03-14",[2,11,19,30,38,49]],["2020-03-21",[1,4,22,26,34,36]],["2020-03-28",[2,4,28,36,39,46]],["2020-04-04",[9,12,17,24,41,43]],["2020-04-11",[13,18,26,29,42,47]],["2020-04-18",[11,15,28,35,39,42]]]},
    {name:"Runde 02.11.2019 – 29.02.2020",p:[["9f220skwzdfjepbg0b6a","Uwe",[3,6,18,22,27,32,33,38,42,48]],["zq2n0ah0zl7k242vhxne","Sabine",[4,7,13,20,26,31,36,39,42,46]],["628ef3d38929366da7a6","Kathi",[3,4,11,13,27,31,33,38,41,47]],["admin","Frederik",[3,4,9,19,22,26,27,38,42,48]],["bedf7d75a07a51f763b6","Elena",[3,7,13,18,20,27,33,38,42,46]],["89d74c6eaa047f0a8995","KlausGabi",[8,9,16,17,29,30,36,38,43,49]],["aaf3abdbff78adba8ce4","Stefanie",[1,5,6,7,16,24,34,37,42,49]],["47af65c511c2f24399ba","Horst",[6,10,11,14,18,21,22,37,45,48]],["1b88fd70a445c6559a43","Ina",[1,5,7,11,18,20,25,33,36,49]],["df8ccca12a1f846e99b0","Lisa",[4,7,14,18,21,29,31,33,37,49]],["b06effwzuxluolhc36c4","Ingrid",[2,6,11,19,26,28,30,35,42,49]]],d:[["2019-11-02",[6,15,17,21,25,41]],["2019-11-09",[9,28,31,33,40,44]],["2019-11-16",[1,4,16,25,28,47]],["2019-11-23",[5,11,24,26,28,36]],["2019-11-30",[5,33,38,42,43,47]],["2019-12-07",[2,11,13,19,20,43]],["2019-12-14",[4,16,20,31,34,38]],["2019-12-21",[4,13,14,20,27,35]],["2019-12-28",[7,12,18,19,23,24]],["2020-01-04",[1,7,13,18,27,30]],["2020-01-11",[10,19,28,37,42,48]],["2020-01-18",[12,14,22,32,41,43]],["2020-01-25",[9,12,28,30,34,40]],["2020-02-01",[7,8,12,32,42,47]],["2020-02-08",[1,10,30,36,38,42]],["2020-02-15",[2,5,11,20,22,40]],["2020-02-22",[6,11,21,24,31,32]],["2020-02-29",[3,8,9,10,29,42]]]}
  ];
  function impPending(){return IMPORTS.filter(function(im){return !S.draws.some(function(d){return (d.draws||[]).some(function(x){return x.date===im.d[0][0]})})})}
  function rkey(d){var ds=(d.draws||[]).map(function(x){return x.date}).filter(Boolean).sort();return ds[0]||d.sk||(d.deadline?ymd(new Date(d.deadline)):(d.at?ymd(new Date(d.at)):""))}
  function rsort(a,b){var x=rkey(a),y=rkey(b);return x<y?1:x>y?-1:b.round-a.round}
  function pastSats(){var o=[],d=new Date();d.setHours(12,0,0,0);while(d.getDay()!==6)d.setDate(d.getDate()-1);for(var i=0;i<156;i++){o.push(ymd(d));d.setDate(d.getDate()-7)}return o}
  function rdoc(r){return S.draws.filter(function(d){return d.round===r})[0]||null}
  function pickGrid(act){var h='<p class="msg">Wähle '+PICK+" Zahlen ("+S.asel.length+"/"+PICK+').</p><div class="grid">';for(var i=1;i<=MAX;i++)h+='<button data-act="'+act+'" data-n="'+i+'" class="'+(S.asel.indexOf(i)>-1?"on":"")+'">'+i+"</button>";return h+"</div>"}
  function curPlayersHtml(){
    var h='<div class="admbox tight"><table class="ovt">';
    // erst wer mitmacht, dann wer aussetzt – jeweils alphabetisch
    allP().slice().sort(function(a,b){return (joined(b.id)?1:0)-(joined(a.id)?1:0)||a.name.localeCompare(b.name,"de")}).forEach(function(p){
      var j=joined(p.id);
      h+='<tr'+(j?"":' class="notin"')+'><td class="nm"><button class="aped ins" data-act="aedit" data-id="'+esc(p.id)+'" title="Bearbeiten" aria-label="'+esc(p.name)+' bearbeiten">✎</button><span class="nmt">'+esc(p.name)+'</span></td><td>'+(j?nums(tipOf(p.id).numbers.slice().sort(function(a,b){return a-b}),S.drawn):'<span class="msg">setzt aus</span>')+"</td></tr>"+(S.aedit===p.id?'<tr><td colspan="2">'+aEditHtml(p.id)+"</td></tr>":"");
    });
    return h+"</table></div>";
  }

  function pastDrawsHtml(r){
    var d=rdoc(r);if(!d)return "";
    var bin='<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path fill="currentColor" d="M9 3h6l1 2h4v2H4V5h4l1-2zm-3 6h12l-1 12H7L6 9zm4 2v8h2v-8h-2zm4 0v8h2v-8h-2z"/></svg>';
    var dl=(d.draws||[]).map(function(x,i){return{x:x,i:i}}).sort(function(a,b){return (a.x.date||"")<(b.x.date||"")?1:-1});
    var sd=function(x){if(!x)return "–";var q=x.split("-");return q[2]+"."+q[1]+"."+q[0]};
    var h='';
    if(!dl.length)h+='<p class="msg">Noch keine Ziehung eingetragen.</p>';
    dl.forEach(function(o,k){h+='<div class="drow"><div class="dn">'+(dl.length-k)+'.</div><div class="dd">'+(o.x.date?'<button class="ddbtn" data-act="dinfo" data-msg="'+byInfo(o.x)+'" title="Wer hat die Zahlen abgerufen?">'+sd(o.x.date)+srcBadge(o.x)+"</button>":sd(o.x.date))+"</div>"+nums(o.x.numbers)+'<button class="trash admtrash" data-act="aodel" data-r="'+r+'" data-i="'+o.i+'" title="Ziehung löschen" aria-label="Ziehung löschen">'+bin+"</button></div>"});
    if(S.aoR!==r)return h+'<div class="admbox"><div class="row"><button class="sec admbtn" data-act="aoopen" data-r="'+r+'">➕ Ziehung eintragen</button></div></div>';
    var used={};(d.draws||[]).forEach(function(x){if(x.date)used[x.date]=1});
    var sats=pastSats().filter(function(k){return !used[k]});
    var asc=dl.slice().reverse();
    if(sats.indexOf(S.aoDate)<0){var last=asc.length?asc[asc.length-1].x.date:null,st=last||d.sk||"";S.aoDate=sats.filter(function(k){return last?k>st:k>=st}).pop()||sats[0]||""}
    h+='<div class="admbox"><p class="msg">Datum der Ziehung (Samstag):</p><div class="row"><select id="aod" style="max-width:260px">'+sats.map(function(k){return '<option value="'+k+'"'+(k===S.aoDate?" selected":"")+">"+fdate(k)+"</option>"}).join("")+'</select></div><p class="msg" style="margin-top:12px">Wähle genau '+DRAW+" Zahlen ("+S.aosel.length+"/"+DRAW+').</p><div class="grid">';
    for(var i=1;i<=MAX;i++)h+='<button data-act="aonum" data-n="'+i+'" class="'+(S.aosel.indexOf(i)>-1?"on":"")+'">'+i+"</button>";
    return h+'</div><div class="row stickybar"><button data-act="aoadd" data-r="'+r+'"'+(S.aosel.length===DRAW&&S.aoDate?"":" disabled")+'>Ziehung speichern</button><button class="sec" data-act="aoclose">Schließen</button></div></div>';
  }
  function pastPlayersHtml(r){
    var d=rdoc(r),h='';
    if(!d)return h+'<p class="msg">Für diese Runde sind keine Daten gespeichert.</p>';
    var E=S.redit&&S.redit.r===r?S.redit:null;
    function ed(i){return '<div class="card" style="margin:8px 0 0">'+pickGrid("rnum")+'<div class="row stickybar"><button data-act="rsave"'+(S.asel.length===PICK?"":" disabled")+'>Speichern</button><button class="sec" data-act="rclr">Auswahl leeren</button>'+(i!=null?'<button class="del" data-act="rrm" data-r="'+r+'" data-i="'+i+'">Aus Runde entfernen</button>':"")+'<button class="sec" data-act="rclose">Schließen</button></div></div>'}
    h+='<div class="admbox tight">';
    if(!d.results.length)h+='<p class="msg">Niemand war dabei.</p>';
    else{
      h+='<table class="ovt">';
      d.results.map(function(x,i){return{x:x,i:i}}).sort(function(a,b){return String(a.x.name||"").localeCompare(String(b.x.name||""),"de")}).forEach(function(o){var x=o.x,i=o.i;
        h+='<tr><td class="nm"><button class="aped ins" data-act="redit" data-r="'+r+'" data-i="'+i+'" title="Bearbeiten" aria-label="'+esc(x.name)+' bearbeiten">✎</button><span class="nmt">'+esc(x.name)+'</span></td><td>'+nums(x.numbers.slice().sort(function(a,b){return a-b}),d.numbers)+"</td></tr>"+(E&&E.i===i?'<tr><td colspan="2">'+ed(i)+"</td></tr>":"");
      });
      h+="</table>";
    }
    var miss=allP().filter(function(p){return !d.results.some(function(x){return x.id===p.id||(!x.id&&x.name&&x.name.trim().toLowerCase()===p.name.trim().toLowerCase())})});
    if(E&&E.pid){var pn=allP().filter(function(p){return p.id===E.pid})[0];h+='<p class="msg" style="margin-top:10px">Neu in dieser Runde: <b>'+esc(pn?pn.name:"")+"</b></p>"+ed(null)}
    else if(miss.length){
      h+='<div class="row" style="margin-top:10px"><select id="radd" style="width:auto;flex:1">'+miss.map(function(p){return '<option value="'+esc(p.id)+'"'+(S.raddSel===p.id?" selected":"")+">"+esc(p.name)+"</option>"}).join("")+'</select><button class="sec admbtn" data-act="raddgo" data-r="'+r+'">Spieler hinzufügen</button></div>';
    }
    return h+"</div>";
  }
  // Runde bearbeiten: eigene Ansicht in voller Breite, aufgebaut wie die aktuelle Runde
  function editPage(r){
    var cur=(r===S.round&&S.active);
    var h='<div class="card"><div class="row" style="justify-content:space-between;align-items:center;margin:0"><h2 style="margin:0">'+esc(rname(r))+'</h2><button class="sec sm" data-act="editround" data-r="'+r+'">← Alle Runden</button></div>';
    h+='<div class="admbox"><p class="msg" style="margin-top:0">Name der Runde:</p><div class="row"><input type="text" id="er" maxlength="50" value="'+esc(S.erTxt)+'"></div>';
    if(cur)h+='<p class="msg" style="margin-top:12px">Spielbeginn / Tippabgabe bis:</p><div class="row"><input type="datetime-local" id="dl" value="'+esc(S.dlTxt)+'"></div>';
    h+='<div class="row" style="margin-top:12px"><button data-act="saveedit">Name'+(cur?" / Datum":"")+' speichern</button>';
    if(cur)h+=(S.ended?'<button class="sec" data-act="restartround">Wieder starten</button>':'<button class="sec" data-act="endround">Beenden</button>');
    h+='<button class="del" data-act="'+(cur?"delcurrent":"delround")+'" data-r="'+r+'">Löschen</button></div></div></div>';
    h+='<div class="card"><h2>Ziehungen</h2>'+(cur?drawsListHtml(S.rdraws.slice(),true):pastDrawsHtml(r))+"</div>";
    h+='<div class="card"><h2>Spieler</h2>'+(cur?curPlayersHtml():pastPlayersHtml(r))+"</div>";
    return h;
  }
  function roundsListHtml(){
    var sd=function(x){var q=String(x||"").split("-");return q.length===3?q[2]+"."+q[1]+".":""};
    var span=function(list){var ds=(list||[]).map(function(x){return x.date}).filter(Boolean).sort();if(!ds.length)return "";var a=ds[0],b=ds[ds.length-1];return a===b?sd(a)+a.slice(0,4):sd(a)+"–"+sd(b)+b.slice(0,4)};
    var tile=function(r,name,chip,meta,btns,extra){return '<div class="rl"><div class="rlh"><b>'+esc(name)+"</b>"+chip+'</div><div class="rlm">'+meta.filter(Boolean).join(" · ")+"</div>"+(extra||"")+'<div class="rla">'+btns+"</div></div>"};
    var h='<div class="card adminonly"><h2>Alle Runden</h2>';
    if(S.active){
      var np=allP().filter(function(p){return joined(p.id)}),pc=potCalc(np.map(function(p){return{id:p.id,name:p.name,numbers:tipOf(p.id).numbers}}),S.rdraws.length,S.drawn,S.round);
      h+='<div class="rlg">Laufende Runde</div>'+tile(S.round,rname(S.round),S.ended?'<span class="abrst done">Beendet</span>':'<span class="abrst live">● Läuft</span>',[span(S.rdraws),S.rdraws.length+" Ziehung"+(S.rdraws.length===1?"":"en"),np.length+" Spieler",S.rdraws.length?"Pott "+eur(pc.pot):""],'<button class="sec sm" data-act="editround" data-r="'+S.round+'">✎ Bearbeiten</button>');
    }
    var arc=S.draws.filter(function(d){return d.round!==S.round}).sort(rsort);
    if(arc.length)h+='<div class="rlg">Abgeschlossen · '+arc.length+"</div>";
    arc.forEach(function(d){
      var n=d.draws?d.draws.length:0,pc=potCalc(d.results,n||(d.numbers&&d.numbers.length?1:0),d.numbers,d.round);
      h+=tile(d.round,rname(d.round),"",[span(d.draws),n+" Ziehung"+(n===1?"":"en"),d.results.length+" Spieler",n?"Pott "+eur(pc.pot)+(d.old?" · nachgetragen":""):d.old?"nachgetragen":""],
        '<button class="sec sm" data-act="viewround" data-r="'+d.round+'">👁 Ansehen</button><button class="sec sm" data-act="editround" data-r="'+d.round+'">✎ Bearbeiten</button>'+(d.old?"":'<button class="sec sm" data-act="reactivate" data-r="'+d.round+'">↺ Wieder aktivieren</button>'));
    });
    if(!S.active&&!arc.length)h+='<p class="msg">Noch keine Runden.</p>';
    return h+"</div>";
  }

  function loginHtml(){
    var h='<div class="login"><img src="logo.svg?v=3" alt="" class="llogo"><h1 class="ltitle">Lotto-Bingo</h1><p class="lsub">10 aus 49</p><div class="lcard">';
    h+='<input type="text" id="ln" placeholder="Name" autocomplete="username" autocapitalize="words" value="'+esc(S.ln)+'">';
    h+='<input type="password" id="lpw" placeholder="Passwort" autocomplete="current-password" value="'+esc(S.lpw)+'">';
    if(S.err)h+='<p class="lerr">'+esc(S.err)+"</p>";
    h+='<button data-act="login" class="lbtn">Anmelden</button></div>';
    h+='<button class="sec lbig" data-act="loginbig">'+(lsView()==="big"||lsView()==="simple"?"Aa Normale Schrift":"Aa Größere Schrift")+"</button></div>";
    return h;
  }

  function gridHtml(adm,dr){
    // laufende Runde: eigene Zahlen umrandet zeigen
    var cur=!dr,pm=cur?profMe():null,mine=(pm&&joined(pm.id))?tipOf(pm.id).numbers:[];
    dr=dr||S.drawn;var h='<div class="card"><h2>Gezogene Zahlen ('+dr.length+" von "+MAX+")</h2>";
    h+='<div class="grid">';
    for(var i=1;i<=MAX;i++){var on=dr.indexOf(i)>-1,mn=mine.indexOf(i)>-1;h+='<div class="'+(on?"on":"")+(mn?" mine":"")+'">'+i+"</div>"}
    h+="</div>";
    if(mine.length)h+='<p class="msg glegend"><span class="gl on"></span> gezogen &nbsp; <span class="gl mine"></span> deine Zahl</p>';
    return h+"</div>";
  }

  function aEditHtml(id){
    var t=tipOf(id),on=oldNums(id),h='<div class="card" style="margin:8px 0 0;background:var(--bg)">';
    if(!S.active)return h+'<p class="msg">Zurzeit läuft keine Runde.</p><div class="row"><button class="sec" data-act="aedit" data-id="'+esc(id)+'">Schließen</button></div></div>';
    if(locked())h+='<p class="msg">Hinweis: '+(S.ended?"Die Runde ist beendet":"Der Spielbeginn ist vorbei")+'. Als Admin kannst du die Zahlen trotzdem ändern.</p>';
    h+='<p class="msg">Wähle '+PICK+" Zahlen ("+S.asel.length+"/"+PICK+').</p><div class="grid">';
    for(var i=1;i<=MAX;i++)h+='<button data-act="anum" data-n="'+i+'" class="'+(S.asel.indexOf(i)>-1?"on":"")+'">'+i+"</button>";
    h+='</div><div class="row stickybar"><button data-act="asave" data-id="'+esc(id)+'"'+(S.asel.length===PICK?"":" disabled")+'>Speichern</button>';
    if(on)h+='<button class="sec" data-act="aold" data-id="'+esc(id)+'">Alte Zahlen</button>';
    h+='<button class="sec" data-act="aclr">Auswahl leeren</button>';
    if(joined(id))h+='<button class="del" data-act="aclear" data-id="'+esc(id)+'">Zahlen entfernen</button>';
    return h+'<button class="sec" data-act="aedit" data-id="'+esc(id)+'">Schließen</button></div></div>';
  }
  function curPwHtml(id){return '<p class="msg" style="margin-top:0">Passwörter werden aus Sicherheitsgründen nicht mehr gespeichert und angezeigt. Wenn jemand sein Passwort vergessen hat, unten ein neues vergeben.</p>'}
  function peditHtml(id){var pvw=S.players.filter(function(x){return x.id===id})[0];return '<div class="card" style="margin:0 0 8px;background:var(--bg)">'+curPwHtml(id)+(pvw?'<p class="msg">Darstellung auf allen Geräten von '+esc(pvw.name)+':</p>'+viewSeg("pview",VIEWN[pvw.view]?pvw.view:"normal",id):"")+'<p class="msg">PayPal.me-Name:</p><div class="row"><input type="text" id="pePay" maxlength="60" autocapitalize="off" spellcheck="false" value="'+esc(S.pePay)+'"></div><p class="msg" style="margin-top:12px">Name:</p><div class="row"><input type="text" id="peName" maxlength="40" value="'+esc(S.peName)+'"></div><p class="msg" style="margin-top:12px">Neues Passwort (leer lassen = bisheriges Passwort bleibt):</p><div class="row"><input type="text" id="pePw" maxlength="40" autocomplete="off" autocapitalize="off" spellcheck="false" value="'+esc(S.pePw)+'"></div><label style="display:'+(id==="admin"?"none":"flex")+';gap:8px;align-items:center;margin-top:12px;cursor:pointer"><input type="checkbox" id="peDraw"'+(S.peDraw?" checked":"")+' style="width:20px;height:20px"> Admin-Rechte (sieht und darf alles wie der Admin)</label><div class="row" style="margin-top:12px"><button data-act="psave" data-id="'+esc(id)+'">Speichern</button><button class="sec" data-act="pedit" data-id="'+esc(id)+'">Abbrechen</button>'+(id==="admin"?"":'<button class="del" data-act="rm" data-id="'+esc(id)+'" style="margin-left:auto">Spieler entfernen</button>')+'</div></div>'}
  function ymd(d){return d.getFullYear()+"-"+pad(d.getMonth()+1)+"-"+pad(d.getDate())}
  function freeSaturdays(){
    var used={};S.rdraws.forEach(function(d){if(d.date)used[d.date]=1});
    var now=new Date(),end=new Date(now);end.setHours(12,0,0,0);while(end.getDay()!==6)end.setDate(end.getDate()-1); // letzter Samstag (heute, wenn Samstag)
    if(end.toDateString()===now.toDateString()&&now.getHours()*60+now.getMinutes()<19*60+25)end.setDate(end.getDate()-7); // heutige Ziehung erst ab 19:25 Uhr
    var start;
    if(S.deadline){start=new Date(S.deadline);start.setHours(12,0,0,0);while(start.getDay()!==6)start.setDate(start.getDate()+1)}
    else{start=new Date(end);start.setDate(start.getDate()-7*12)}
    if(start>end)return []; // Runde hat noch nicht begonnen -> noch keine Ziehungstage
    var out=[];for(var d=new Date(end);d>=start;d.setDate(d.getDate()-7)){var k=ymd(d);if(!used[k])out.push(k)}
    return out;
  }
  // ---------- Ziehungen aus mehreren Quellen abgleichen ----------
  function lottoCompare(d){
    var srcs=S.lottoSrc||[],groups={},rep=[],ok=srcs.filter(function(x){return !x.err||x.t}).length;
    srcs.forEach(function(x){var n=x.draws&&x.draws[d];if(n){var k=n.join(",");(groups[k]=groups[k]||{n:n,by:[]}).by.push(x.name)}});
    var g=Object.keys(groups).map(function(k){return groups[k]}).sort(function(a,b){return b.by.length-a.by.length});
    return{groups:g,total:srcs.length,reach:ok};
  }
  // Admin: Abruf mit Anzeige der Vorschläge; das Eintragen übernimmt der Server
  function importLotto(manual){
    if(!db||!realAdmin()||!S.active||S.ended||S.importing)return Promise.resolve();
    S.importing=true;render();
    return post({op:"lotto",force:!!manual,apply:true,by:myId()}).then(function(j){
      S.lastCheck=Date.now();S.lottoSrc=j.sources||[];
      var add=j.added||[];
      return (add.length?db.reload():Promise.resolve()).then(function(){
        var td=ymd(new Date()),open=[];
        freeSaturdays().filter(function(d){return d<=td}).forEach(function(d){var c=lottoCompare(d);if(c.groups.length)open.push(d)});
        S.lottoOpen=open;render();
        if(add.length){var w=bingoWinners();return note("Automatisch übernommen: "+add.map(function(x){return fdate(x.date)+" ("+x.numbers.join(", ")+") – "+x.count+" von "+x.total+" Quellen"}).join("; ")+"."+(j.bingo&&w.length?" "+bingoMsg(w):""))}
        if(manual&&!open.length)return note("Keine neuen Samstags-Ziehungen gefunden.");
      });
    }).catch(function(e){if(manual)fail(e)}).then(function(){S.importing=false;render()});
  }
  // Alle Geräte: samstags ab 19:30 Uhr jede Minute abfragen, bis die Ziehung eingetragen ist
  function satWindow(){var d=new Date(),h=d.getHours()*60+d.getMinutes();return (d.getDay()===6&&h>=19*60+30)||(d.getDay()===0&&h<6*60)}
  function autoDraw(){
    if(!db||!S.sess||!S.active||S.ended||S.autoBusy||document.hidden)return;
    var now=new Date(),td=ymd(now),win=satWindow();
    var due=freeSaturdays().filter(function(d){return d<td||(d===td&&win)});
    if(!due.length)return;
    if(!win&&S.lastAuto&&Date.now()-S.lastAuto<10*60000)return; // außerhalb des Samstagabends nur alle 10 Minuten
    S.autoBusy=true;S.lastAuto=Date.now();
    post({op:"lotto",force:win,apply:true,by:myId()}).then(function(j){S.lastCheck=Date.now();if(j.sources)S.lottoSrc=j.sources;if(j.added&&j.added.length)return db.reload()}).catch(function(){}).then(function(){S.autoBusy=false;render()});
  }
  function takeSug(d,k){
    var c=lottoCompare(d),g=c.groups[+k];if(!g||freeSaturdays().indexOf(d)<0)return;
    dlg({msg:"Ziehung vom "+fdate(d)+" mit den Zahlen "+g.n.join(", ")+" übernehmen? ("+g.by.length+" von "+c.total+" Quellen)",cancel:true,ok:"Übernehmen"}).then(function(ok){
      if(!ok)return;
      var l=S.rdraws.concat([{date:d,numbers:g.n.slice(),by:myId(),at:Date.now(),man:true}]);S.rdraws=l;S.drawn=union(l);
      S.lottoOpen=(S.lottoOpen||[]).filter(function(y){return y!==d});
      var w=bingoWinners();if(w.length)S.ended=true;render();
      return saveRound(w.length?{draws:l,ended:true}:{draws:l}).then(function(){if(w.length)return note(bingoMsg(w))});
    }).catch(fail);
  }
  function adminHtml(){
    var h="";
    h+="<!--SPLIT-->";
    h+='<div class="card adminonly"><h2>Mitspieler verwalten</h2><div class="row" style="justify-content:space-between;align-items:center"><p class="msg" style="margin:0">Nur angelegte Spieler können sich anmelden und mitspielen.</p><button data-act="newp">➕ Neuer Spieler</button></div>';
    var prow=function(id,name,badge){return '<div class="prow"><div class="pic">'+(payOf(id)?'<span class="ppchip" title="PayPal hinterlegt" aria-label="PayPal hinterlegt">P</span>':'<span class="ppchip off" title="Kein PayPal hinterlegt" aria-label="Kein PayPal hinterlegt">P</span>')+(pushChip(id).trim()||'<span class="pushchip"></span>')+'</div><div class="pn"><b>'+esc(name)+'</b>'+(badge?' <span class="badge">Admin</span>':"")+(payOf(id)?'<div class="ppl">'+[payMe(pPers(id)),payMail(pPers(id))].filter(Boolean).map(esc).join(" · ")+'</div>':"")+'</div><div class="ps">'+onStat(id)+'</div><button class="pen" data-act="pedit" data-id="'+esc(id)+'" title="Bearbeiten" aria-label="'+esc(name)+' bearbeiten">✎</button></div>'+(S.pedit===id?peditHtml(id):"")};
    h+=prow("admin",ADMINP.name,true);
    var onT=function(p){var o=S.online[p.id];if(!o)return -1;var now=Date.now()/1000-(S.onDelta||0);return (!o.off&&now-o.t<13)?1e12+o.t:o.t};
    S.players.slice().sort(function(a,b){return onT(b)-onT(a)||a.name.localeCompare(b.name,"de")}).forEach(function(p){
      h+=prow(p.id,p.name,p.isAdmin===true);
    });
    var rn=S.rnTxt==null?rname(S.round):S.rnTxt;
    h+='</div><!--SPLIT--><div class="card"><h2>Spielrunde verwalten</h2><p class="msg">Name der Runde:</p><div class="row"><input type="text" id="rn" maxlength="50" value="'+esc(rn)+'"><button data-act="setname">Speichern</button></div>';
    h+='<p class="msg" style="margin-top:14px">Spielbeginn / Tippabgabe bis:</p><div class="row"><input type="datetime-local" id="dl" value="'+(S.deadline?toInput(S.deadline):"")+'"><button data-act="setdl">Speichern</button></div>';
    h+='<p class="msg" style="margin-top:14px">Name der neuen Runde (optional):</p><div class="row"><input type="text" id="nrn" maxlength="50" placeholder="z. B. Dezember" value="'+esc(S.nrTxt)+'"><button class="sec" data-act="newround">Neue Runde starten</button></div><p class="msg">Die aktuelle Runde wird archiviert. Die neue Runde startet ohne Mitspieler und ohne gezogene Zahlen, Spielbeginn ist der nächste Samstag 19:25 Uhr.</p></div>';
    h+="<!--SPLIT-->";
    h+='<div class="card adminonly"><h2>Ziehung eintragen</h2><p class="msg">Datum der Ziehung (Samstag):</p>'+(function(){var fs=freeSaturdays();
      if(fs.indexOf(S.ddate)<0){var td=ymd(new Date());S.ddate=fs.filter(function(x){return x<=td})[0]||fs[fs.length-1]||""}
      if(!fs.length)return '<p class="msg"><b>Für alle Samstage dieser Runde ist schon eine Ziehung eingetragen.</b></p>';
      return '<select id="ddate" style="max-width:260px">'+fs.map(function(x){return '<option value="'+x+'"'+(x===S.ddate?" selected":"")+">"+fdate(x)+"</option>"}).join("")+"</select>";})()+'<p class="msg" style="margin-top:12px">Wähle genau '+DRAW+" Zahlen ("+S.dsel.length+"/"+DRAW+').</p><div class="grid">';
    for(var i=1;i<=MAX;i++)h+='<button data-act="dsel" data-n="'+i+'" class="'+(S.dsel.indexOf(i)>-1?"on":"")+'">'+i+"</button>";
    h+='</div><div class="row stickybar"><button data-act="dconfirm"'+(S.dsel.length===DRAW&&S.ddate?"":" disabled")+'>Ziehung bestätigen</button><button class="sec" data-act="dclear">Auswahl leeren</button></div></div>';
    return h.split("<!--SPLIT-->");
  }

  function playerHtml(me){
    var lk=locked(),t=tipOf(me.id),on=oldNums(me.id),h='<div class="card"><h2>Meine Zahlen</h2>';
    if(S.ended)h+='<p class="msg">Die Runde ist beendet, Änderungen sind nicht mehr möglich.</p>';else if(S.deadline)h+='<p class="msg">'+(lk?"Spielbeginn war "+fmt(S.deadline)+", Tipps sind gesperrt.":"Tippen und Ändern möglich bis "+fmt(S.deadline))+"</p>";
    if(lk){
      h+=joined(me.id)?'<p><span class="in">Du bist dabei.</span></p><p>'+nums(t.numbers,S.drawn)+"</p>"+(t.sitnext?'<div class="nextinfo">Ab der nächsten Runde setzt du aus.</div><div class="row" style="margin-top:8px"><button class="sec" data-act="unsitnext">Doch weiter mitspielen</button></div>':'<p class="msg" style="margin-bottom:6px">In dieser Runde bist du fest dabei. Möchtest du bei der nächsten Runde nicht mehr mitspielen?</p><div class="row"><button class="del" data-act="sitnext">Ab nächster Runde aussetzen</button></div>'):'<p class="out">Du bist in dieser Runde nicht dabei.</p>';
    }else if(S.picking){
      h+='<div class="row" style="justify-content:space-between;align-items:center"><p class="msg" style="margin:0">Wähle '+PICK+" Zahlen ("+S.sel.length+"/"+PICK+')</p><button class="sec rndbtn" data-act="rnd">🎲 Zufällig</button></div><div class="grid">';
      for(var i=1;i<=MAX;i++)h+='<button data-act="num" data-n="'+i+'" class="'+(S.sel.indexOf(i)>-1?"on":"")+'">'+i+"</button>";
      h+='</div><div class="row stickybar"><button data-act="save"'+(S.sel.length===PICK?"":" disabled")+'>'+(joined(me.id)?"Zahlen speichern":"Mitspielen")+' ('+S.sel.length+'/'+PICK+')</button><button class="sec" data-act="cancel">Abbrechen</button></div>';
    }else if(S.choosing){
      h+='<p>Welche Zahlen möchtest du nehmen?</p><div class="row" style="flex-direction:column;align-items:stretch">';
      if(joined(me.id))h+='<button data-act="pickcur">Aktuelle Zahlen ändern</button><p class="msg" style="margin:0 0 6px">'+nums(t.numbers)+"</p>";
      h+='<button class="'+(joined(me.id)?"sec":"")+'" data-act="picknew">Neue Zahlen</button>';
      if(on)h+='<button class="sec" data-act="pickold">Alte Zahlen</button><p class="msg" style="margin:0 0 6px">'+nums(on)+"</p>";
      else h+='<button class="sec" disabled>Alte Zahlen</button><p class="msg" style="margin:0 0 6px">Noch keine alten Zahlen aus einer früheren Runde vorhanden.</p>';
      h+='<button class="sec" data-act="cancel">Abbrechen</button></div>';
    }else if(joined(me.id)){
      h+='<p><span class="in">Du bist dabei.</span></p><p>'+nums(t.numbers,S.drawn)+'</p><p class="msg">Wenn du nichts machst, spielst du mit diesen Zahlen mit – auch in den nächsten Runden.</p><div class="row"><button data-act="pickcur">Zahlen ändern</button><button class="sec" data-act="picknew">Neue Zahlen</button><button class="del" data-act="clearmine">Aussetzen</button></div>';
    }else{
      h+=sitting(t)?'<div class="sitbadge" style="margin:0 0 12px">Du setzt aus – auch in den nächsten Runden, bis du wieder Zahlen abgibst.</div>':'<p class="out">Du bist in dieser Runde nicht dabei.</p>';
      if(on)h+='<p class="msg">Deine alten Zahlen:</p><p>'+nums(on)+'</p><div class="row"><button data-act="joinold">Mit alten Zahlen mitspielen</button><button class="sec" data-act="pickold">Alte Zahlen ändern</button><button class="sec" data-act="picknew">Neue Zahlen</button></div>';
      else h+='<div class="row"><button data-act="picknew">Zahlen wählen</button></div>';
    }
    return h+"</div>";
  }
  // PayPal: PayPal.me-Name oder E-Mail eines Spielers
  // PayPal: PayPal.me-Name (Feld paypal) und/oder PayPal-E-Mail (Feld ppmail)
  function pPers(id){return allP().filter(function(x){return x.id===id})[0]||null}
  function payMe(p){var v=p&&p.paypal?String(p.paypal).trim():"";return v.indexOf("@")>-1?"":v}
  function payMail(p){return ""} // PayPal nur noch über PayPal.me-Links
  function payOf(id){var p=pPers(id);return payMe(p)||payMail(p)}
  function payClean(v){v=String(v||"").trim();var m=v.match(/paypal(?:\.com\/paypalme|\.me)\/([^\/?#\s]+)/i);if(m)return m[1];return v.replace(/^@/,"")}
  function payHtml(t){
    var p=pPers(t.t),me=payMe(p),mail=payMail(p);if(!me&&!mail)return "";
    var amt=(t.a/100).toFixed(2).replace(".",",");
    // 1) PayPal.me bevorzugt
    if(me)return '<div class="paybox"><a class="paybtn" href="https://paypal.me/'+encodeURIComponent(me)+'" target="_blank" rel="noopener">💸 An '+esc(me)+' per PayPal zahlen</a>'
      +'<div class="row" style="gap:6px;margin-top:6px"><button class="sec copybtn" data-act="copypay" data-v="'+amt+'">Betrag kopieren</button></div>'
      +'<div class="msg">In PayPal <b>'+amt+' €</b> eintragen und „Freunde und Familie“ wählen.</div></div>';
    // 2) nur E-Mail: Schritt für Schritt
    return '<div class="paybox"><div class="row" style="gap:6px"><a class="paybtn" href="https://www.paypal.com/myaccount/transfer/homepage/pay" target="_blank" rel="noopener">💸 PayPal öffnen</a><button class="sec copybtn" data-act="copypay" data-v="'+esc(mail)+'">E-Mail kopieren</button><button class="sec copybtn" data-act="copypay" data-v="'+amt+'">Betrag kopieren</button></div>'
      +'<ol class="paysteps"><li>„E-Mail kopieren“ antippen</li><li>„PayPal öffnen“ → <b>Senden</b></li><li>Als Empfänger einfügen: <b>'+esc(mail)+'</b></li><li>Betrag: <b>'+amt+' €</b></li><li>„<b>Freunde und Familie</b>“ wählen und senden</li><li>Hier „bezahlt“ abhaken</li></ol></div>';
  }
  function notifyMsg(j){var s1=j.sent||[],f1=j.failed||[];return (s1.length?"E-Mail verschickt an: "+s1.join(", ")+".":"Niemand zu benachrichtigen (alle dabei oder keine Benachrichtigung eingeschaltet).")+(f1.length?" Nicht verschickt an: "+f1.join(", ")+" – der Webspace konnte die Mail nicht senden.":"")}
  function newPlayerHtml(){
    return '<div class="card adminonly"><h2>Neuer Spieler</h2>'
      +'<p class="fl">Name <span class="req">Pflicht</span></p><input type="text" id="newName" maxlength="40" autocapitalize="words" placeholder="z. B. Maximilian" value="'+esc(S.nameTxt)+'" style="width:100%">'
      +'<p class="fl">Passwort <span class="req">Pflicht</span></p><div class="row" style="flex-wrap:nowrap"><input type="text" id="newPw" maxlength="40" autocapitalize="off" spellcheck="false" placeholder="Passwort" value="'+esc(S.pwTxt)+'" style="flex:1;min-width:0"><button class="sec" data-act="genpw">🎲 Vorschlag</button></div>'
      +'<div class="optsep">Optional</div>'
      +'<p class="fl">PayPal.me-Name</p><input type="text" id="newPay" maxlength="60" autocapitalize="off" spellcheck="false" placeholder="z. B. MaxMuster" value="'+esc(S.npPay)+'" style="width:100%">'
      +'<label class="dsw" style="padding:6px 0 0"><input type="checkbox" id="newAdm"'+(S.npAdm?" checked":"")+'> Admin-Rechte</label>'
      +'<div class="row" style="margin-top:16px"><button data-act="add">Spieler anlegen</button><button class="sec" data-act="newpclose">Abbrechen</button></div></div>';
  }
  // ---------- Darstellung (Normal / Groß / Einfach) – je Spieler gespeichert, zusätzlich auf dem Gerät ----------
  var VIEWN={normal:"Normal",big:"Groß",simple:"Einfach"};
  function lsView(){try{return localStorage.getItem("lbview")||""}catch(e){return ""}}
  function curView(){var p=S.sess?meP():null,v=(p&&p.view)||lsView();return VIEWN[v]?v:"normal"}
  function applyView(){var v=curView();if(document.documentElement.getAttribute("data-view")!==v)document.documentElement.setAttribute("data-view",v)}
  function viewSeg(act,cur,id){return '<div class="seg vseg">'+Object.keys(VIEWN).map(function(k){return '<button class="'+(k===cur?"on":"sec")+'" data-act="'+act+'" data-v="'+k+'"'+(id?' data-id="'+esc(id)+'"':"")+">"+VIEWN[k]+"</button>"}).join("")+"</div>"}
  function viewCard(){return '<div class="card"><h2>Darstellung</h2><p class="msg" style="margin-top:0"><b>Groß:</b> größere Schrift, Zahlen und Knöpfe. <b>Einfach:</b> zusätzlich nur das Wichtigste – dein Stand, die Spieler und die Ziehungen.</p>'+viewSeg("setview",curView())+"</div>"}
  function profMe(){return meP()||(S.sess&&S.sess.role==="admin"?ADMINP:null)}
  function profileHtml(){
    var me=profMe();if(!me)return "";
    var h=viewCard()+'<div class="card"><h2>Name</h2><div class="row" style="flex-wrap:nowrap"><input type="text" id="prName" maxlength="40" value="'+esc(S.prName)+'" style="flex:1;min-width:0"><button data-act="prname">Speichern</button></div></div>';
    h+='<div class="card"><h2>PayPal</h2><p class="msg" style="margin-top:0">Damit andere dir Gewinne direkt per PayPal schicken können. Trag dazu deinen PayPal.me-Namen ein (z. B. „MaxMuster“ aus paypal.me/MaxMuster).</p><input type="text" id="prPay" maxlength="60" autocapitalize="off" spellcheck="false" placeholder="PayPal.me-Name" value="'+esc(S.prPay)+'" style="width:100%"><div class="row" style="margin-top:10px"><button data-act="prpay">Speichern</button></div><p class="msg" style="margin:8px 0 0;font-size:.8rem">Hinweis: Was du hier einträgst, können alle Mitspieler sehen.</p></div>';
    h+=settingsHtml();
    return h;
  }
  function isIOS(){return /iPad|iPhone|iPod/.test(navigator.userAgent)||(navigator.platform==="MacIntel"&&navigator.maxTouchPoints>1)}
  function pushSup(){return "serviceWorker" in navigator&&"PushManager" in window&&"Notification" in window}
  function pushRefresh(){
    if(!pushSup()){S.push={sup:false};return}
    if(!S.push)S.push={sup:true,perm:Notification.permission,on:false};
    navigator.serviceWorker.getRegistration().then(function(reg){return reg?reg.pushManager.getSubscription():null}).then(function(sub){
      var was=JSON.stringify(S.push||{});S.push={sup:true,perm:Notification.permission,on:!!sub,ep:sub?sub.endpoint:""};
      if(sub&&S.sess&&S.sess.token)getAuth().then(function(au){return post({op:"pushsub",auth:au,sub:sub.toJSON(),refresh:1})}).then(function(j){if(j&&j.gone)return sub.unsubscribe().then(function(){S.push={sup:true,perm:Notification.permission,on:false};render(true)})}).catch(function(){});
      if(JSON.stringify(S.push)!==was)render(true);
    }).catch(function(){});
  }
  function pushHtml(){
    var P=S.push||{},intro='<p class="msg" style="margin:0 0 14px">Du bekommst eine Mitteilung aufs Handy, wenn eine Runde beendet ist – und bei jeder neuen Ziehung mit deinen Treffern, wenn du in der Runde mitspielst.</p>';
    var h='<div class="card">'+intro;
    if(!P.sup){
      if(isIOS())return h+'<div class="pbig off"><div class="pico">🔕</div><div class="ptxt">Mitteilungen sind aus</div></div><div class="nrwarn" style="margin-top:12px">📱 <b>Auf dem iPhone/iPad</b> geht das nur, wenn Lotto-Bingo auf dem Home-Bildschirm liegt:<ol class="paysteps" style="margin:6px 0 0"><li>In Safari unten in der Adressleiste <b>links auf das Symbol mit den Strichen (☰)</b> tippen<br><span style="opacity:.75">(je nach Safari-Ansicht heißt es auch <b>•••</b>; bei älteren iOS-Versionen direkt das Teilen-Symbol, Quadrat mit Pfeil)</span></li><li><b>„Teilen“</b> antippen</li><li>Im Menü nach unten wischen und <b>„Zum Home-Bildschirm“</b> wählen</li><li><b>„Als Web-App öffnen“</b> eingeschaltet lassen und auf <b>„Hinzufügen“</b> tippen</li><li>Safari schließen und Lotto-Bingo über das neue Symbol auf dem Home-Bildschirm öffnen</li><li>Hier unter ☰ → 🔔 Mitteilungen einschalten</li></ol></div></div>';
      return h+'<div class="pbig off"><div class="pico">🔕</div><div class="ptxt">Nicht möglich</div></div><p class="msg" style="margin-top:10px">Dieser Browser unterstützt leider keine Mitteilungen. Probier es mit Chrome, Firefox oder Safari.</p></div>';
    }
    if(P.on){
      h+='<div class="pbig on"><div class="pico">🔔</div><div class="ptxt">Mitteilungen sind an</div><div class="psub">auf diesem Gerät</div></div><div class="row" style="justify-content:center;margin-top:12px"><button class="sec" data-act="pushoff">Ausschalten</button></div></div>';
      if(isAdmin())h+='<div class="card adminonly"><h2>Probemitteilungen</h2><div class="row"><button class="sec admbtn" data-act="pushtest" data-k="draw">🎱 Neue Ziehung</button><button class="sec admbtn" data-act="pushtest" data-k="end">🎉 Runde beendet</button></div></div>';
      return h;
    }
    if(P.perm==="denied")return h+'<div class="pbig off"><div class="pico">🔕</div><div class="ptxt">Mitteilungen sind blockiert</div></div><p class="msg" style="margin-top:10px">Erlaube Mitteilungen für Lotto-Bingo in den Einstellungen deines Handys bzw. Browsers und lade die Seite danach neu.</p></div>';
    return h+'<div class="pbig off"><div class="pico">🔕</div><div class="ptxt">Mitteilungen sind aus</div></div><button class="pbtn" data-act="pushon"'+(S.pushBusy?" disabled":"")+'>'+(S.pushBusy?"Einen Moment …":"🔔 Mitteilungen einschalten")+'</button></div>';
  }
  function u8key(b){var p="=".repeat((4-b.length%4)%4),r=atob((b+p).replace(/-/g,"+").replace(/_/g,"/")),a=new Uint8Array(r.length);for(var i=0;i<r.length;i++)a[i]=r.charCodeAt(i);return a}
  function settingsHtml(){return '<div class="card"><h2>Passwort ändern</h2><p class="msg">Neues Passwort:</p><input type="text" id="cpNew" autocomplete="off" autocapitalize="off" spellcheck="false" value="'+esc(S.cpNew)+'"><p class="msg" style="margin-top:10px">Neues Passwort wiederholen:</p><input type="text" id="cpNew2" autocomplete="off" autocapitalize="off" spellcheck="false" value="'+esc(S.cpNew2)+'"><div class="row" style="margin-top:12px"><button data-act="cpsave">Speichern</button></div></div>'}
  // ---------- Pott ----------
  function eur(c){return (c/100).toLocaleString("de-DE",{style:"currency",currency:"EUR"})}
  function potE(r){
    if(r!=null){if(S.active&&r===S.round&&S.rE>0)return S.rE;var d=rdoc(r);if(d&&d.e>0)return d.e}
    var e=+S.pot.e;return e>0?Math.round(e):200}
  function splitC(amount,list){var k=list.length,b=Math.floor(amount/k),r=amount-b*k,m={};list.forEach(function(p,i){m[p.id]=b+(i<r?1:0)});return m}
  function potCalc(pl,nDraws,drawn,r){
    var E=potE(r),contrib=E*nDraws,n=pl.length,pot=contrib*n;
    var rows=pl.map(function(p){return{id:p.id,name:p.name,hits:hits(p.numbers,drawn),contrib:contrib,pay:0,place:0}});
    rows.sort(function(a,b){return b.hits-a.hits||String(a.name).localeCompare(String(b.name),"de")});
    if(n&&pot>0){
      var top=rows[0].hits,firsts=rows.filter(function(r){return r.hits===top}),rest=rows.filter(function(r){return r.hits<top});
      firsts.forEach(function(r){r.place=1});
      if(firsts.length>1||!rest.length){var m=splitC(pot,firsts);firsts.forEach(function(r){r.pay=m[r.id]})}
      else{
        var f=Math.round(pot*0.7);firsts[0].pay=f;
        var sec=rest.filter(function(r){return r.hits===rest[0].hits}),m2=splitC(pot-f,sec);
        sec.forEach(function(r){r.place=2;r.pay=m2[r.id]});
      }
    }else if(n){var t0=rows[0].hits;rows.forEach(function(r){if(r.hits===t0)r.place=1})}
    rows.forEach(function(r){r.net=r.pay-r.contrib});
    return{E:E,n:n,nDraws:nDraws,pot:pot,rows:rows};
  }
  function pname(id){var p=allP().filter(function(x){return x.id===id})[0];return p?p.name:"(gelöscht)"}
  // Abrechnungsart je Runde: gespeichert in S.pot.modes["rN"]; ältere Runden ohne Eintrag: eigene Einteilung vorhanden → „Selbst einteilen“, sonst die bisherige gemeinsame Einstellung
  function rOpen(r){return S.active&&+r===S.round&&!S.ended} // laufende Runde: noch keine Abrechnung
  function rMode(r){var ms=S.pot.modes||{},m=ms["r"+r];if(m)return m;var pl=S.plan&&S.plan["r"+r];if(pl&&pl.length)return "manual";return S.pot.mode==="cash"||S.pot.mode==="manual"?S.pot.mode:"direct"}
  function setRMode(r,m){var ms=Object.assign({},S.pot.modes||{});ms["r"+r]=m;S.pot.modes=ms;return savePot({modes:ms})}
  function potTransfers(rows,round,force){
    var mode=force||rMode(round),out=[];
    if(mode==="manual")return (S.plan["r"+round]||[]).map(function(x,i){return{f:x.f,fn:pname(x.f),t:x.t,tn:pname(x.t),a:x.a,i:i}});
    if(mode==="cash"){
      var c=S.pot.cashier||"admin",cp=allP().filter(function(p){return p.id===c})[0]||ADMINP,cn=cp.name;
      rows.forEach(function(r){if(r.id===cp.id||!r.net)return;if(r.net<0)out.push({f:r.id,fn:r.name,t:cp.id,tn:cn,a:-r.net});else out.push({f:cp.id,fn:cn,t:r.id,tn:r.name,a:r.net})});
      out.sort(function(a,b){return (a.t===cp.id?0:1)-(b.t===cp.id?0:1)||b.a-a.a});
      return out;
    }
    var cr=rows.filter(function(r){return r.net>0}).map(function(r){return{id:r.id,n:r.name,v:r.net}}).sort(function(a,b){return b.v-a.v});
    var db_=rows.filter(function(r){return r.net<0}).map(function(r){return{id:r.id,n:r.name,v:-r.net}}).sort(function(a,b){return b.v-a.v});
    var i=0,j=0;
    while(i<db_.length&&j<cr.length){var a=Math.min(db_[i].v,cr[j].v);if(a>0)out.push({f:db_[i].id,fn:db_[i].n,t:cr[j].id,tn:cr[j].n,a:a});db_[i].v-=a;cr[j].v-=a;if(!db_[i].v)i++;if(!cr[j].v)j++}
    return out;
  }
  // part: "view" = Pott-Reiter (wie Spieler), "admin" = Rundenabrechnung, leer = beides (abgeschlossene Runden)
  function potHtml(round,pl,nDraws,drawn,final,part){
    var mid=myId(),adm=isAdmin()&&part!=="view",h="",od=rdoc(round),isOld=!!(od&&od.old);
    var P=potCalc(pl,nDraws,drawn,round);
    if(part==="admin"){
      h+='<div class="card adminonly"><h2>Übersicht</h2><div class="abrstats">'
        +'<div class="abrsv main"><span>Pott</span><b class="big">'+eur(P.pot)+'</b></div>'
        +'<div class="abrsv"><span>Spieler</span><b>'+P.n+'</b></div>'
        +'<div class="abrsv"><span>Ziehungen</span><b>'+P.nDraws+'</b></div>'
        +'<div class="abrsv"><span>Einsatz</span><div class="abre"><b>'+eur(P.E)+'</b>'+(S.rel["r"+round]?"":'<button class="pen" data-act="potedit" data-r="'+round+'" title="Einsatz ändern" aria-label="Einsatz ändern">✎</button>')+'</div></div></div>'
        +'<p class="msg" style="margin:8px 0 0">'+(final?"Endstand – die Runde ist abgeschlossen.":"Live-Stand – ändert sich mit jeder Ziehung.")+"</p>";
      if(P.n&&P.nDraws){
        h+='<details class="abrbil"'+(S.abrbilOpen?" open":"")+'><summary>Gewinner &amp; Bilanz je Spieler</summary><table class="pt"><tr><th></th><th>Spieler</th><th>Treffer</th><th>Gewinn</th><th>Bilanz</th></tr>';
        P.rows.forEach(function(r){h+='<tr class="'+(r.place===1?"g1":r.place===2?"g2":"")+'"><td>'+(r.place===1?"🥇":r.place===2?"🥈":"")+"</td><td>"+esc(r.name)+"</td><td>"+r.hits+"</td><td>"+(r.pay?eur(r.pay):"–")+'</td><td class="'+(r.net>0?"pos":r.net<0?"neg":"")+'">'+(r.net>0?"+":"")+eur(r.net)+"</td></tr>"});
        h+="</table></details>";
      }
      h+="</div>";
      if(!P.n)return h+'<div class="card"><p class="msg">In dieser Runde spielt noch niemand mit.</p></div>';
    }else{
    h+='<div class="card"><h2>Pott – '+esc(rname(round))+'</h2><div class="big">'+eur(P.pot)+'</div><p class="msg">'+P.n+" Spieler × "+P.nDraws+" Ziehung"+(P.nDraws===1?"":"en")+" × "+eur(P.E)+" Einsatz</p>";
    h+='<p class="msg">'+(isOld?"Nachgetragene Runde – sie wurde damals schon abgerechnet. Hier siehst du, was jeder gewonnen hat.":final?"Die Runde ist beendet – das ist das Endergebnis.":"Live-Stand: Ändert sich mit jeder Ziehung.")+"</p>";
    h+='<p class="msg">Verteilung: Platz 1 bekommt 70 %, Platz 2 bekommt 30 %. Bei mehreren Ersten wird der ganze Pott unter ihnen geteilt. Jeder bekommt seinen Gewinn abzüglich des eigenen Einsatzes.</p></div>';
    if(!P.n){return h+'<div class="card"><p class="msg">In dieser Runde spielt noch niemand mit.</p></div>'}
    h+='<div class="card"><h2>Stand</h2><p class="msg" style="margin-top:-4px">Einsatz je Spieler: '+eur(P.rows.length?P.rows[0].contrib:0)+'</p><table class="pt"><tr><th></th><th>Spieler</th><th>Treffer</th><th>Gewinn</th><th>Bilanz</th></tr>';
    P.rows.forEach(function(r){
      h+='<tr class="'+(r.id===mid?"me ":"")+(r.place===1?"g1":r.place===2?"g2":"")+'"><td>'+(r.place===1?"🥇":r.place===2?"🥈":"")+"</td><td>"+esc(r.name)+"</td><td>"+r.hits+"</td><td>"+(r.pay?eur(r.pay):"–")+'</td><td class="'+(r.net>0?"pos":r.net<0?"neg":"")+'">'+(r.net>0?"+":"")+eur(r.net)+"</td></tr>";
    });
    h+="</table></div>";
    }
    if(isOld)return h; // nachgetragene Runden: schon abgerechnet, kein „Wer zahlt an wen“
    var reld=!!S.rel["r"+round],isCur=S.active&&round===S.round;
    if(!adm&&!reld)return h; // „Wer zahlt an wen“ erst nach Freigabe zeigen
    var T=potTransfers(P.rows,round),man=rMode(round)==="manual",cash=rMode(round)==="cash",pd=(S.paid["r"+round])||{},paidN=0;
    T.forEach(function(t){var k=t.f+">"+t.t+":"+t.a;if(pd[k]||pd[k+"|f"])paidN++});
    var row=function(t,ctl){
      var k=t.f+">"+t.t+":"+t.a,v=pd[k]||pd[k+"|f"],done=!!v,mine=(t.f===mid||t.t===mid);
      var vs=typeof v==="string"?v.split("|"):[],wid=vs[0]||"",wts=+vs[1]||0;
      var who=wid&&wid!=="1"?(wid===mid?"dir":pname(wid)):"";
      var when=wts?new Date(wts).toLocaleDateString("de-DE",{day:"2-digit",month:"2-digit"}):"";
      var txt=t.f===mid?"Du → "+esc(t.tn):t.t===mid?esc(t.fn)+" → dich":esc(t.fn)+" → "+esc(t.tn);
      var meta=done?"✓ bezahlt"+(when?" am "+when:"")+(who?" · von "+esc(who):""):"";
      var cb='<label class="zchk" title="'+(done?"Haken entfernen":"Als bezahlt markieren")+'"><input type="checkbox" aria-label="bezahlt" data-paid="'+esc(k)+'" data-r="'+round+'"'+(ctl?"":' data-to="'+esc(mid)+'"')+(done?" checked":"")+"></label>";
      var r='<div class="zr'+(done?" done":"")+(mine?" mine":"")+'"><div class="zrm"><span class="zrn">'+txt+"</span>"+(meta?'<span class="zrs">'+meta+"</span>":"")+'</div><b class="amt">'+eur(t.a)+"</b>";
      if(ctl)r+=(man&&!reld?'<button class="trash" data-act="pldel" data-r="'+round+'" data-i="'+t.i+'" title="Zahlung entfernen" aria-label="Zahlung entfernen">✕</button>':"");
      else if(isCur&&(mine||isAdmin()))r+=cb; // Rundenbereich: abhaken nur in der aktuellen Runde
      r+="</div>";
      if(!ctl&&reld&&t.f===mid&&!done)r+=payHtml(t); // PayPal nur im Rundenbereich und nur nach Freigabe, nie in der Admin-Abrechnung
      return r;
    };
    var listOf=function(ctl){
      var op=T.filter(function(t){var k=t.f+">"+t.t+":"+t.a;return !(pd[k]||pd[k+"|f"])}),dn=T.filter(function(t){return op.indexOf(t)<0}),x="";
      if(op.length)x+='<div class="zlh">Offen · '+op.length+"</div>"+op.map(function(t){return row(t,ctl)}).join("");
      else if(dn.length)x+='<p class="in" style="margin:4px 0 6px">✓ Alle Zahlungen erledigt</p>';
      var zk="r"+round+(ctl?"a":"v"),zo=S.zOpen&&zk in S.zOpen?S.zOpen[zk]:!op.length;
      if(dn.length)x+='<details class="zpaid" data-zk="'+zk+'"'+(zo?" open":"")+'><summary>Bezahlt · '+dn.length+"</summary>"+dn.map(function(t){return row(t,ctl)}).join("")+"</details>";
      return x;
    };
    // ---------- Spieleransicht ----------
    if(!adm){
      h+='<div class="card"><h2>Wer zahlt an wen</h2>';
      if(!T.length)h+='<p class="msg">Keine Zahlungen nötig.</p>';
      h+=listOf(false);
      return h+"</div>";
    }
    // ---------- Admin: Abrechnung ----------
    if(!final)return h+'<div class="card adminonly"><h2>Abrechnung</h2><p class="msg" style="margin:0">Die Runde läuft noch. Abrechnen kannst du erst, wenn die Runde beendet ist.</p></div>';
    h+='<div class="card adminonly"><h2>Abrechnung</h2>';
    h+='<h3 class="sh abrstep"><span>1</span>Wie wird abgerechnet?</h3>';
    // 1) Art der Abrechnung
    var md=man?"manual":cash?"cash":"direct";
    h+='<div class="seg">'+[["direct","Automatisch"],["cash","Kassenwart"],["manual","Selbst einteilen"]].map(function(m){return '<button class="'+(md===m[0]?"on":"")+'" data-act="potmode" data-m="'+m[0]+'" data-r="'+round+'"'+(reld?" disabled":"")+'>'+m[1]+"</button>"}).join("")+"</div>";
    if(reld)h+='<p class="msg" style="margin:0 0 6px"><b>🔒 Festgelegt</b> – die Abrechnung ist freigegeben. Zum Ändern erst unter Schritt 3 „Verbergen“ antippen.</p>';
    h+='<p class="msg" style="margin-top:0">'+(man?"Du legst selbst fest, wer an wen wie viel zahlt.":cash?"Alle Verlierer zahlen an den Kassenwart, der zahlt die Gewinne aus.":"Die Verlierer zahlen direkt an die Gewinner – mit möglichst wenigen Überweisungen.")+"</p>";
    if(cash){var cw=S.pot.cashier||"admin";h+='<div class="row" style="margin-bottom:6px"><span class="msg">Kassenwart:</span><select id="potCash" style="flex:1"'+(reld?" disabled":"")+'>'+allP().map(function(p){return '<option value="'+esc(p.id)+'"'+(p.id===cw?" selected":"")+">"+esc(p.name)+"</option>"}).join("")+"</select></div>"}
    // 2) Selbst einteilen: offene Beträge + Zahlung hinzufügen
    if(man&&!reld){
      var bal={};P.rows.forEach(function(r){bal[r.id]=r.net});
      T.forEach(function(t){bal[t.t]=(bal[t.t]||0)-t.a;bal[t.f]=(bal[t.f]||0)+t.a});
      var payers=Object.keys(bal).filter(function(id){return bal[id]<0}).sort(function(a,b){return bal[a]-bal[b]}),getters=Object.keys(bal).filter(function(id){return bal[id]>0}).sort(function(a,b){return bal[b]-bal[a]});
      h+='<h3 class="sh">Noch offen</h3>';
      if(!payers.length&&!getters.length)h+='<p class="in" style="margin:0">✓ Alles verteilt – jeder zahlt bzw. bekommt genau seinen Betrag.</p>';
      else{
        var col=function(title,list,cls){return '<div><h4>'+title+'</h4>'+(list.length?list.map(function(id){return '<div class="it"><span>'+esc(pname(id))+'</span><span class="'+cls+'">'+eur(Math.abs(bal[id]))+"</span></div>"}).join(""):'<div class="msg">–</div>')+"</div>"};
        h+='<div class="ob">'+col("Muss noch zahlen",payers,"neg")+col("Bekommt noch",getters,"pos")+"</div>";
      }
      if(payers.indexOf(S.plF)<0)S.plF="";if(getters.indexOf(S.plT)<0)S.plT="";
      S.plSugA=0; // keine Vorschläge beim Selbst-Einteilen
      if(payers.length&&getters.length){
        var sel=function(id,v,list,lab){return '<select id="'+id+'"><option value="">'+lab+'</option>'+list.map(function(pid){return '<option value="'+esc(pid)+'"'+(pid===v?" selected":"")+">"+esc(pname(pid))+"</option>"}).join("")+"</select>"};
        h+='<h3 class="sh">Zahlung hinzufügen</h3><div class="addpay">'+sel("plF",S.plF,payers,"Wer zahlt?")+'<span class="arr">→</span>'+sel("plT",S.plT,getters,"An wen?")+'</div>';
        h+='<div class="row" style="margin-top:8px;flex-wrap:nowrap"><input type="text" inputmode="decimal" id="plA" placeholder="Betrag in €" value="'+esc(S.plA)+'" style="flex:1;min-width:0"><button data-act="pladd" data-r="'+round+'">Hinzufügen</button></div>';
      }
    }
    // 3) Zahlungsliste
    var listH=listOf(true);
    h+='<h3 class="sh abrstep"><span>2</span>Zahlungen'+(T.length?' <span class="msg" style="font-weight:400">· '+paidN+" von "+T.length+" bezahlt</span>":"")+"</h3>";
    h+=T.length?listH:'<p class="msg">'+(man?"Noch keine Zahlungen eingetragen.":"Keine Zahlungen nötig.")+"</p>";
    if(T.length)h+='<p class="msg">Abhaken, wer bezahlt hat, geht nur im Bereich Pott der aktuellen Runde – und erst, wenn die Abrechnung freigegeben ist.</p>';
    if(!final&&T.length)h+='<p class="msg">Achtung: Die Runde läuft noch – die Beträge können sich mit jeder Ziehung ändern.</p>';
    // 4) Freigabe
    var hasWin=P.rows.some(function(r){return r.hits===PICK}); // Bingo: jemand hat alle Zahlen getroffen
    h+='<h3 class="sh abrstep"><span>3</span>Für Spieler freigeben</h3><div class="rel'+(reld?" on":"")+'"><span>'+(reld?'<b class="in">✓ Für Spieler sichtbar</b>':'<b class="pend">Für Spieler noch nicht sichtbar</b>')+'</span><button class="'+(reld?"sec":"")+'" data-act="potrel" data-r="'+round+'" data-v="'+(reld?"0":"1")+'" data-w="'+(hasWin?"1":"0")+'"'+(!reld&&!hasWin?" disabled":"")+'>'+(reld?"Verbergen":"Freigeben")+"</button></div>";
    if(!reld&&!hasWin)h+='<p class="msg" style="margin:6px 0 0">Freigeben geht erst, wenn die Runde einen Gewinner hat (Bingo – alle '+PICK+' Zahlen getroffen).</p>';
    h+="</div>";
    return h;
  }
  function potCurrentTransfers(r){
    var src;
    if(r===S.round&&S.active)src=potCalc(allP().filter(function(p){return joined(p.id)}).map(function(p){return{id:p.id,name:p.name,numbers:tipOf(p.id).numbers}}),S.rdraws.length,S.drawn,S.round);
    else{var d=rdoc(r);if(!d)return [];src=potCalc(d.results,d.draws&&d.draws.length?d.draws.length:(d.numbers.length?1:0),d.numbers,d.round)}
    var md=rMode(r);return potTransfers(src.rows,r,md==="manual"?"direct":md);
  }
  function curPotHtml(part){return potHtml(S.round,allP().filter(function(p){return joined(p.id)}).map(function(p){return{id:p.id,name:p.name,numbers:tipOf(p.id).numbers}}),S.rdraws.length,S.drawn,S.ended,part)}
  function savePot(patch){return db.doc("config/pot").set(Object.assign({},S.pot,patch))}
  function rejoinHtml(me){
    if(!me)return "";var t=tipOf(me.id),on=oldNums(me.id);
    if(joined(me.id)||!on)return "";
    var running=S.active&&!S.ended&&!locked();
    if(running)return ""; // vor Spielbeginn geht das direkt unter „Meine Zahlen“
    if(sitting(t))return '<div class="card rejoin"><b>Du setzt aus.</b><p class="msg" style="margin:4px 0 10px">Du kannst jederzeit wieder einsteigen – du spielst dann ab der nächsten Runde mit deinen Zahlen '+nums(on)+' mit.</p><div class="row"><button data-act="rejoin">Ab nächster Runde wieder mitspielen</button></div></div>';
    return '<div class="card rejoin"><b class="in">✓ Du bist ab der nächsten Runde wieder dabei.</b><p class="msg" style="margin:4px 0 10px">Mit deinen Zahlen '+nums(on)+'</p><div class="row"><button class="sec" data-act="sitagain">Doch weiter aussetzen</button></div></div>';
  }
  // ---------- Zeitverlauf (Schieberegler) ----------
  function chrono(list){return list.map(function(x,i){return{x:x,i:i}}).sort(function(a,b){var da=a.x.date||"",db_=b.x.date||"";return da<db_?-1:da>db_?1:a.i-b.i}).map(function(o){return o.x})}
  function drawnUpTo(list,k){return union(chrono(list).slice(0,k))}
  function tlLabel(list,k){var c=chrono(list),n=c.length;if(!k)return "Vor der ersten Ziehung";var d=c[k-1].date;return "Stand nach Ziehung "+k+" von "+n+(d?" · "+fdate(d):"")+(k===n?" (aktuell)":"")}
  function tlHtml(id,list,k){
    if(list.length<1)return "";
    return '<div class="tl"><div class="tlh"><span class="msg">Zeitverlauf</span><b id="'+id+'L">'+esc(tlLabel(list,k))+'</b></div><input type="range" id="'+id+'" min="0" max="'+list.length+'" step="1" value="'+k+'" style="--p:'+Math.round(k/list.length*100)+'%"><div class="tlt"><span>Start</span><span>'+list.length+'. Ziehung</span></div></div>';
  }
  // Spielertabelle der laufenden Runde bis Ziehung k
  function curTable(k){
    var me=S.ovMe,all=locked(),dr=k==null?S.drawn:drawnUpTo(S.rdraws,k);
    var pre=S.active&&!locked();
    var ins=allP().filter(function(p){return joined(p.id)});
    var rest=pre?allP().filter(function(p){return !joined(p.id)}).sort(function(a,b){return a.name.localeCompare(b.name,"de")}):[];
    // Reihenfolge immer nach dem aktuellen Stand – beim Schieben bleiben alle an ihrem Platz
    ins.sort(function(a,b){return hits(tipOf(b.id).numbers,S.drawn)-hits(tipOf(a.id).numbers,S.drawn)||a.name.localeCompare(b.name,"de")});
    var pc=all&&dr.length?placeCls(ins.map(function(p){return hits(tipOf(p.id).numbers,dr)})):function(){return ""};
    var h='<table class="ovt">';
    ins.forEach(function(p){
      var nn=tipOf(p.id).numbers;
      var isMe=me&&p.id===me.id;
      if(all||isMe)h+='<tr class="'+pc(hits(nn,dr))+(isMe?" me":"")+'"><td class="nm">'+ostat(p.id)+'<span class="nmt">'+esc(p.name)+(isMe?' <span class="du">(du)</span>':"")+"</span>"+"</td><td>"+nums(nn.slice().sort(function(a,b){return a-b}),dr)+"</td></tr>";
      else h+='<tr><td class="nm">'+ostat(p.id)+'<span class="nmt">'+esc(p.name)+"</span>"+'</td><td><span class="msg">✓ dabei · Zahlen noch verdeckt</span></td></tr>';
    });
    rest.forEach(function(p){
      var t=tipOf(p.id);
      h+='<tr class="notin"><td class="nm">'+ostat(p.id)+'<span class="nmt">'+esc(p.name)+"</span>"+'</td><td><span class="msg">'+"setzt aus"+"</span></td></tr>";
    });
    return h+"</table>";
  }
  // Spielertabelle einer abgeschlossenen Runde bis Ziehung k
  function arcTable(vd,k){
    var vlist=vd.draws&&vd.draws.length?vd.draws:[],dr=k==null||!vlist.length?vd.numbers:drawnUpTo(vlist,k);
    var r=vd.results.slice().sort(function(a,b){return hits(b.numbers,vd.numbers)-hits(a.numbers,vd.numbers)||String(a.name).localeCompare(String(b.name),"de")});
    var pc=placeCls(r.map(function(x){return hits(x.numbers,dr)}));
    var h='<table class="ovt">';
    var am=profMe(),amid=am?am.id:null;
    r.forEach(function(x){var isMe=amid&&x.id===amid;h+='<tr class="'+pc(hits(x.numbers,dr))+(isMe?" me":"")+'"><td class="nm">'+ostat(x.id)+'<span class="nmt">'+esc(x.name)+(isMe?' <span class="du">(du)</span>':"")+"</span>"+"</td><td>"+nums(x.numbers.slice().sort(function(a,b){return a-b}),dr)+"</td></tr>"});
    return h+"</table>";
  }
  // ---------- Archiv: alle abgeschlossenen Runden auf einen Blick ----------
  function archiveHtml(){
    var list=S.draws.filter(function(d){return !(S.active&&d.round===S.round)}).sort(rsort);
    if(!list.length)return '<div class="card"><h2>Archiv</h2><p class="msg">Noch keine abgeschlossenen Runden.</p></div>';
    var h='<div class="card" style="padding:12px 16px"><h2 style="margin:0">Archiv</h2><p class="msg" style="margin:6px 0 0">'+list.length+" abgeschlossene Runde"+(list.length===1?"":"n")+" · zum Ansehen antippen</p></div>";
    list.forEach(function(d){
      var dl=d.draws&&d.draws.length?chrono(d.draws):[],nD=dl.length||(d.numbers.length?1:0);
      var first=dl.length&&dl[0].date?sdShort(dl[0].date):"",last=dl.length&&dl[dl.length-1].date?sdShort(dl[dl.length-1].date):"";
      var P=potCalc(d.results,nD,d.numbers,d.round),g1=P.rows.filter(function(r){return r.place===1}),g2=P.rows.filter(function(r){return r.place===2});
      var nm=function(rs){return rs.map(function(r){return esc(r.name)+' <span class="msg">('+r.hits+")</span>"}).join(", ")};
      h+='<button class="archcard" data-act="viewarch" data-r="'+d.round+'"><div class="ach"><b>'+esc(rname(d.round))+'</b><span class="achev">›</span></div>'
        +'<div class="acm">'+(first?first+(last&&last!==first?" – "+last:"")+" · ":"")+nD+" Ziehung"+(nD===1?"":"en")+" · "+d.results.length+" Spieler"+(nD?" · Pott "+eur(P.pot):"")+"</div>"
        +(g1.length&&g1[0].hits>0?'<div class="acw"><span class="medal g">1</span><span class="acn">'+nm(g1)+"</span></div>":"")
        +(g2.length&&g2[0].hits>0?'<div class="acw"><span class="medal s">2</span><span class="acn">'+nm(g2)+"</span></div>":"")
        +"</button>";
    });
    return h;
  }
  // Meine Zahlen: Ergebnisse aus früheren Runden
  // ---------- Abzeichen: Rekorde und Kuriositäten aus allen abgeschlossenen Runden ----------
  function badgeStats(){
    var rounds=S.draws.filter(function(d){return !(S.active&&d.round===S.round)&&d.results&&d.results.length}).slice().sort(function(a,b){return -rsort(a,b)});
    var P={},key=function(x){return x.id||("n:"+String(x.name||"").trim().toLowerCase())};
    var dn=function(x){var p=x.id?allP().filter(function(q){return q.id===x.id})[0]:null;return p?p.name:(x.name||"?")};
    var me=profMe(),meKey=me?me.id:null;
    function pl(x){var k=key(x);if(!P[k])P[k]={k:k,name:dn(x),rounds:0,wins:0,second:0,nine:0,hitsSum:0,pay:0,net:0,payRounds:0,minHits:null,minR:null,best:null,fast:null,streak:0,bestStreak:0,lastNums:null,lastIdx:-2,numHits:{}};return P[k]}
    var drawnCount={},longest=null,cold={};
    rounds.forEach(function(d,ri){
      var dl=d.draws&&d.draws.length?chrono(d.draws):(d.numbers&&d.numbers.length?[{date:null,numbers:d.numbers}]:[]);
      var u=union(dl);if(!longest||dl.length>longest.n)longest={n:dl.length,r:d.round};
      dl.forEach(function(x){x.numbers.forEach(function(n){drawnCount[n]=(drawnCount[n]||0)+1})});
      for(var n=1;n<=MAX;n++)if(u.indexOf(n)<0)cold[n]=(cold[n]||0)+1;
      var res=d.results.map(function(x){return{x:x,h:hits(x.numbers,u)}});
      var top=Math.max.apply(null,res.map(function(r){return r.h})),sec=Math.max.apply(null,res.map(function(r){return r.h<top?r.h:-1}));
      var pc=dl.length?potCalc(d.results,dl.length,u,d.round):null;
      res.forEach(function(r){
        var p=pl(r.x);p.rounds++;p.hitsSum+=r.h;
        if(r.h===top)p.wins++;else if(r.h===sec)p.second++;
        if(r.h===PICK-1&&r.h!==top)p.nine++;
        if(p.minHits===null||r.h<p.minHits){p.minHits=r.h;p.minR=d.round}
        // treueste Zahlen: gleiche 10 Zahlen in aufeinanderfolgenden Runden
        var sig=r.x.numbers.slice().sort(function(a,b){return a-b}).join(",");
        p.streak=(p.lastNums===sig&&p.lastIdx===ri-1)?p.streak+1:1;p.lastNums=sig;p.lastIdx=ri;if(p.streak>p.bestStreak)p.bestStreak=p.streak;
        // je Ziehung: meiste eigene Zahlen an einem Samstag, und wie schnell Bingo
        var got=[];
        dl.forEach(function(x,i){
          var t=x.numbers.filter(function(n){return r.x.numbers.indexOf(n)>-1});
          t.forEach(function(n){p.numHits[n]=(p.numHits[n]||0)+1;if(got.indexOf(n)<0)got.push(n)});
          if(!p.best||t.length>p.best.n)p.best={n:t.length,date:x.date,r:d.round};
          if(got.length===PICK&&(!p.fast||i+1<p.fast.n)&&!r.fastDone){r.fastDone=1;p.fast={n:i+1,r:d.round}}
        });
        if(pc){var row=pc.rows.filter(function(q){return (q.id&&q.id===r.x.id)||(!q.id&&q.name===r.x.name)})[0];if(row){p.pay+=row.pay;p.net+=row.net;p.payRounds++}}
      });
    });
    return{P:Object.keys(P).map(function(k){return P[k]}),n:rounds.length,drawnCount:drawnCount,longest:longest,cold:cold,meKey:meKey};
  }
  function medalSvg(emo,c1,c2,id,big){
    var w=big?92:64;
    return '<svg class="medal-svg" viewBox="0 0 64 72" width="'+w+'" height="'+Math.round(w*72/64)+'" aria-hidden="true"><defs><linearGradient id="mg'+id+'" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="'+c1+'"/><stop offset="1" stop-color="'+c2+'"/></linearGradient></defs>'
      +'<path d="M18 2h10l6 18h-10z" fill="'+c2+'" opacity=".85"/><path d="M46 2H36l-6 18h10z" fill="'+c1+'" opacity=".85"/>'
      +'<circle cx="32" cy="44" r="25" fill="url(#mg'+id+')"/><circle cx="32" cy="44" r="19.5" fill="none" stroke="#fff" stroke-opacity=".55" stroke-width="2" stroke-dasharray="3 2.2"/>'
      +'<text x="32" y="52.5" text-anchor="middle" font-size="22">'+emo+"</text></svg>";
  }
  function fameData(){
    var st=badgeStats(),ps=st.P;
    if(!st.n)return null;
    var B=[],nm=function(list){return list.map(function(p){return esc(p.name)}).join(", ")};
    function top(f,min){var v=ps.map(function(p){return{p:p,v:f(p)}}).filter(function(o){return o.v!=null&&(min==null||o.v>=min)});if(!v.length)return null;var m=Math.max.apply(null,v.map(function(o){return o.v}));return{v:m,list:v.filter(function(o){return o.v===m}).map(function(o){return o.p})}}
    function low(f){var v=ps.map(function(p){return{p:p,v:f(p)}}).filter(function(o){return o.v!=null});if(!v.length)return null;var m=Math.min.apply(null,v.map(function(o){return o.v}));return{v:m,list:v.filter(function(o){return o.v===m}).map(function(o){return o.p})}}
    function add(emo,c1,c2,title,t,txt){if(!t)return;B.push({emo:emo,c1:c1,c2:c2,title:title,who:t.list,txt:txt(t)})}
    add("👑","#f6c445","#d4870f","Bingo-König",top(function(p){return p.wins},1),function(t){return t.v+" Runde"+(t.v===1?"":"n")+" gewonnen"});
    add("💰","#6fd08c","#1f8a4c","Goldgrube",top(function(p){return p.payRounds?p.net:null},1),function(t){return "+"+eur(t.v)+" Gewinn – alle Auszahlungen minus alle Einsätze"});
    var fc=0,fl=[];ps.forEach(function(p){Object.keys(p.numHits).forEach(function(n){var c=p.numHits[n];if(c>fc){fc=c;fl=[]}if(c===fc)fl.push({p:p,n:+n})})});
    if(fc){var fns=fl.map(function(o){return o.n}).filter(function(n,i,a){return a.indexOf(n)===i});
      B.push({emo:"🎯",c1:"#ff8a7a",c2:"#d9343b",title:"Zahlenflüsterer",who:fl.map(function(o){return o.p}).filter(function(p,i,a){return a.indexOf(p)===i}),txt:"Niemand hat eine Zahl öfter getroffen: "+(fns.length===1?"die <b>"+fns[0]+"</b>":fl.map(function(o){return esc(o.p.name)+" die <b>"+o.n+"</b>"}).join(", "))+" – "+fc+"×"})}
    add("🥈","#e3e7ee","#8f9bab","Ewiger Zweiter",top(function(p){return p.second},1),function(t){return t.v+"× auf Platz 2"});
    add("😬","#ffd36b","#e0811b","So knapp!",top(function(p){return p.nine},1),function(t){return t.v+"× mit 9 Treffern leer ausgegangen"});
    var fast=low(function(p){return p.fast?p.fast.n:null});
    if(fast)B.push({emo:"⚡",c1:"#9fd0ff",c2:"#2d6fd6",title:"Blitz-Bingo",who:fast.list,txt:"Bingo nach nur "+fast.v+" Ziehungen"});
    var bs=top(function(p){return p.best?p.best.n:null},1);
    if(bs)B.push({emo:"🔥",c1:"#ffb36b",c2:"#e2531b",title:"Samstags-Kracher",who:bs.list,txt:bs.v+" eigene Zahlen in einer einzigen Ziehung"+(bs.list.length===1&&bs.list[0].best.date?" ("+sdShort(bs.list[0].best.date)+")":"")});
    add("🎟️","#c6a8ff","#7646d6","Dauerbrenner",top(function(p){return p.rounds},1),function(t){return "bei "+t.v+" Runden dabei"});
    add("📈","#8be3d6","#14968a","Trefferquote",top(function(p){return p.rounds>=3?Math.round(p.hitsSum/p.rounds*10)/10:null}),function(t){return String(t.v).replace(".",",")+" Treffer im Schnitt pro Runde"});
    add("💍","#ffc2dd","#d4528e","Treue Seele",top(function(p){return p.bestStreak},2),function(t){return t.v+" Runden in Folge mit denselben Zahlen"});
    var lo=low(function(p){return p.minHits});
    if(lo)B.push({emo:"🐌",c1:"#d9d2c3",c2:"#8a7d63",title:"Pechvogel",who:lo.list,txt:"nur "+lo.v+" Treffer am Ende einer Runde"});
    // Gemeinschafts-Rekorde
    var G=[],dc=st.drawnCount,hot=Object.keys(dc).sort(function(a,b){return dc[b]-dc[a]||a-b})[0],cs=st.cold,coldN=Object.keys(cs).sort(function(a,b){return cs[b]-cs[a]||a-b})[0];
    if(hot)G.push({k:hot,emo:"🍀",c1:"#a5e39b",c2:"#3c9a3f",title:"Glückszahl",txt:"Die <b>"+hot+"</b> wurde "+dc[hot]+"× gezogen – öfter als jede andere"});
    if(coldN)G.push({k:coldN,emo:"🧊",c1:"#cfeaff",c2:"#5a9fd6",title:"Eisblock",txt:"Die <b>"+coldN+"</b> fehlte in "+cs[coldN]+" von "+st.n+" Runden"});
    if(st.longest)G.push({k:rname(st.longest.r),emo:"⏳",c1:"#f3d9a4",c2:"#b07a2a",title:"Marathon-Runde",txt:esc(rname(st.longest.r))+": "+st.longest.n+" Ziehungen bis zum Ende"});
    return{st:st,B:B,G:G};
  }
  // Kurzfassung der Ruhmeshalle: wer hält welches Abzeichen (für die Mitteilung bei Änderungen)
  function fameSig(){
    var F=fameData();if(!F)return null;var m={};
    F.B.forEach(function(b){m[b.emo+" "+b.title]=b.who.map(function(p){return p.name}).sort(function(a,c){return a.localeCompare(c,"de")}).join(", ")});
    F.G.forEach(function(b){m[b.emo+" "+b.title]=String(b.k)});
    return m;
  }
  // „Neu in der Ruhmeshalle“: Stand beim letzten Besuch liegt auf dem Gerät, Unterschiede werden in der App markiert
  function fameDiff(){
    if(!S.loaded||!S.drawsLoaded||!S.namesLoaded||!S.sess)return [];
    var m=fameSig();if(!m)return [];
    var k="fameSeen:"+(myId()||"x"),seen=null;try{seen=JSON.parse(localStorage.getItem(k)||"null")}catch(e){}
    if(!seen){try{localStorage.setItem(k,JSON.stringify(m))}catch(e){}return []}
    return Object.keys(m).filter(function(t){return m[t]&&m[t]!==seen[t]}).map(function(t){return{t:t,v:m[t],was:seen[t]||""}});
  }
  function fameSeen(){var m=fameSig();if(m)try{localStorage.setItem("fameSeen:"+(myId()||"x"),JSON.stringify(m))}catch(e){}}
  function badgesHtml(){
    var F=fameData();
    if(!F)return '<div class="card"><p class="msg">Noch keine abgeschlossenen Runden – hier erscheinen bald die ersten Abzeichen.</p></div>';
    var st=F.st,B=F.B,G=F.G,nm=function(list){return list.map(function(p){return esc(p.name)}).join(", ")};
    var nw=S.fameShow&&S.fameShow.length?'<div class="card famenew"><h2>✨ Neu seit deinem letzten Besuch</h2>'+S.fameShow.map(function(d){return '<div class="fnl"><b>'+esc(d.t)+':</b> '+esc(d.v)+(d.was?' <span class="msg">(vorher '+esc(d.was)+")</span>":' <span class="msg">(neu)</span>')+"</div>"}).join("")+"</div>":"";
    var card=function(b,i,grp){
      var mine=!grp&&st.meKey&&b.who.some(function(p){return p.k===st.meKey});
      return '<div class="bdg'+(mine?" mine":"")+'">'+medalSvg(b.emo,b.c1,b.c2,(grp?"g":"b")+i)+'<div class="bdg-t">'+b.title+"</div>"+(grp?"":'<div class="bdg-w">'+nm(b.who)+"</div>")+'<div class="bdg-d">'+b.txt+"</div>"+(mine?'<div class="bdg-me">Das bist du! 🎉</div>':"")+"</div>"};
    return nw+'<div class="card bdg-hero">'+medalSvg("🏆","#ffe08a","#d4870f","hero",true)+'<div><h2 style="margin:0">Ruhmeshalle</h2><p class="msg" style="margin:4px 0 0">Rekorde aus '+st.n+" abgeschlossenen Runden. Nicht ganz ernst gemeint 😉</p></div></div>"
      +'<div class="card"><h2>Abzeichen</h2><div class="bdg-grid">'+B.map(function(b,i){return card(b,i)}).join("")+"</div></div>"
      +'<div class="card"><h2>Rekorde der Gemeinschaft</h2><div class="bdg-grid">'+G.map(function(b,i){return card(b,i,true)}).join("")+"</div></div>";
  }
  // ---------- Gesamtbilanz (nur Admins): Gewinn/Verlust je Spieler über alle abgeschlossenen Runden ----------
  function bilanzHtml(){
    var rounds=S.draws.filter(function(d){return !(S.active&&d.round===S.round)&&d.results&&d.results.length}).slice().sort(function(a,b){return -rsort(a,b)});
    var P={},key=function(x){return x.id||("n:"+String(x.name||"").trim().toLowerCase())},tot=0,per=[];
    rounds.forEach(function(d){
      var nD=d.draws&&d.draws.length?d.draws.length:(d.numbers&&d.numbers.length?1:0);if(!nD)return;
      var pc=potCalc(d.results,nD,d.numbers,d.round);tot+=pc.pot;
      var line={r:d.round,pot:pc.pot,E:pc.E,nD:nD,rows:{}};
      pc.rows.forEach(function(row){
        var x=d.results.filter(function(q){return (row.id&&q.id===row.id)||(!row.id&&q.name===row.name)})[0]||row,k=key(x);
        var p=P[k]||(P[k]={k:k,id:x.id||null,name:x.id?pname(x.id):x.name,rounds:0,contrib:0,pay:0,wins:0});
        if(p.name==="(gelöscht)")p.name=x.name||p.name;
        p.rounds++;p.contrib+=row.contrib;p.pay+=row.pay;if(row.pay>0)p.wins++;line.rows[k]=row.pay-row.contrib;
      });
      per.push(line);
    });
    var list=Object.keys(P).map(function(k){var p=P[k];p.net=p.pay-p.contrib;return p}).sort(function(a,b){return b.net-a.net||String(a.name).localeCompare(String(b.name),"de")});
    var h='<div class="card adminonly"><h2>Gesamtbilanz</h2>';
    if(!list.length)return h+'<p class="msg">Noch keine abgeschlossenen Runden.</p></div>';
    var mid=myId();
    h+='<div class="bilsum"><div><span>Runden</span><b>'+per.length+'</b></div><div><span>Ziehungen</span><b>'+per.reduce(function(a,l){return a+l.nD},0)+'</b></div><div><span>Umsatz</span><b>'+eur(tot)+'</b></div></div>';
    h+='<p class="msg" style="margin:6px 0 10px">Alle abgeschlossenen Runden. Einsatz je Spieler und Ziehung, wie er bei der jeweiligen Runde hinterlegt ist (bisher 2,00 €). Gewinn = Auszahlung aus dem Pott, Bilanz = Gewinn minus Einsatz.</p>';
    h+='<table class="bil"><tr><th></th><th>Spieler</th><th>Einsatz</th><th>Gewinn</th><th>Bilanz</th></tr>';
    list.forEach(function(p,i){h+='<tr class="'+(p.id&&p.id===mid?"mine":"")+'"><td class="rk">'+(i+1)+'.</td><td class="nm">'+esc(p.name)+'<div class="msg" style="font-weight:400;font-size:.75rem">'+p.rounds+" Runde"+(p.rounds===1?"":"n")+(p.wins?" · "+p.wins+"× Geld gewonnen":"")+'</div></td><td>'+eur(p.contrib)+'</td><td>'+eur(p.pay)+'</td><td class="bnet '+(p.net>0?"pos":p.net<0?"neg":"")+'">'+(p.net>0?"+":"")+eur(p.net)+"</td></tr>"});
    h+="</table>";
    h+='<details class="bild"'+(S.bildOpen?" open":"")+'><summary>Bilanz je Runde anzeigen</summary><table class="bil"><tr><th></th><th>Runde</th><th>Pott</th><th>Einsatz/Ziehung</th></tr>'+per.slice().reverse().map(function(l){return '<tr><td></td><td class="nm">'+esc(rname(l.r))+'<div class="msg" style="font-weight:400;font-size:.75rem">'+list.filter(function(p){return l.rows[p.k]>0}).map(function(p){return esc(p.name)+" +"+eur(l.rows[p.k])}).join(", ")+'</div></td><td>'+eur(l.pot)+'</td><td>'+eur(l.E)+"</td></tr>"}).join("")+"</table></details>";
    return h+"</div>";
  }
  function myHistoryHtml(me){
    if(!me)return "";var low=me.name.trim().toLowerCase();
    var list=S.draws.filter(function(d){return !(S.active&&d.round===S.round)}).sort(rsort);
    var rows=[];
    list.forEach(function(d){
      var x=d.results.filter(function(r){return r.id===me.id||(!r.id&&r.name&&r.name.trim().toLowerCase()===low)})[0];if(!x)return;
      var nD=d.draws&&d.draws.length?d.draws.length:(d.numbers.length?1:0),P=potCalc(d.results,nD,d.numbers,d.round),mr=P.rows.filter(function(r){return r.id===x.id&&r.name===x.name})[0];
      rows.push({d:d,x:x,h:hits(x.numbers,d.numbers),pl:mr?mr.place:0,net:mr?mr.net:0});
    });
    var h='<div class="card"><h2>Meine früheren Runden</h2>';
    if(!rows.length)return h+'<p class="msg">Du hast bisher in keiner abgeschlossenen Runde mitgespielt.</p></div>';
    rows.forEach(function(o){
      h+='<div class="hist"><div class="hh"><b>'+esc(rname(o.d.round))+'</b><span class="hcnt'+(o.pl===1?" g":o.pl===2?" s":"")+'">'+(o.pl===1?"🥇 ":o.pl===2?"🥈 ":"")+o.h+" Treffer</span></div>"
        +nums(o.x.numbers.slice().sort(function(a,b){return a-b}),o.d.numbers)
        +('<div class="msg" style="margin-top:4px">Bilanz: <span class="'+(o.net>0?"pos":o.net<0?"neg":"")+'">'+(o.net>0?"+":"")+eur(o.net)+"</span></div>")+"</div>";
    });
    return h+"</div>";
  }
  // ---------- Dein Stand: eigene Zahlen groß, Treffer und Platz auf einen Blick ----------
  function myStandHtml(me,ins){
    if(!me||!S.active||!joined(me.id))return "";
    var nn=tipOf(me.id).numbers.slice().sort(function(a,b){return a-b}),dr=S.drawn,h1=hits(nn,dr);
    var h='<div class="card mystand"><h2>'+(locked()?"Dein Stand":"Deine Zahlen")+"</h2>";
    h+='<div class="mybig">'+nums(nn,locked()&&dr.length?dr:null)+"</div>";
    if(locked()&&dr.length){
      var better=ins.filter(function(p){return hits(tipOf(p.id).numbers,dr)>h1}).length,place=better+1;
      var rest=PICK-h1;
      h+='<div class="mysum"><div><b>'+h1+'</b><span>von '+PICK+" Treffern</span></div><div><b>"+place+".</b><span>Platz von "+ins.length+"</span></div><div><b>"+rest+"</b><span>"+(rest===1?"fehlt":"fehlen")+" bis Bingo</span></div></div>";
    }else if(locked())h+='<p class="msg">Noch keine Ziehung – am Samstag geht es los.</p>';
    else h+='<p class="msg">Du bist dabei. Ändern kannst du deine Zahlen'+(S.deadline?" bis "+fmt(S.deadline):"")+" unter „Meine Zahlen“.</p>";
    return h+"</div>";
  }
  function sdShort(x){var q=x.split("-");return q[2]+"."+q[1]+"."+q[0].slice(2)}
  function overviewHtml(me){
    var all=locked(),ins=allP().filter(function(p){return joined(p.id)});
    ins.sort(function(a,b){return hits(tipOf(b.id).numbers,S.drawn)-hits(tipOf(a.id).numbers,S.drawn)||a.name.localeCompare(b.name,"de")});
    var h=rejoinHtml(me);
    if(S.ended)h+='<div class="card"><b class="rtitle">'+esc(rname(S.round))+'</b><p class="msg" style="margin:4px 0 0">Die Runde ist beendet, Änderungen sind nicht mehr möglich.</p></div>';
    else if(S.deadline)h+='<div class="card"><b class="rtitle">'+esc(rname(S.round))+'</b><p class="msg" style="margin:4px 0 0">'+(locked()?"Spielbeginn war "+fmt(S.deadline)+", Tipps sind gesperrt.":"Tippen und Ändern möglich bis "+fmt(S.deadline))+"</p></div>";
    h+=myStandHtml(me||profMe(),ins);
    var preS=S.active&&!locked(),allN=allP().length;
    h+='<div class="card"><h2>'+(preS?"Spieler ("+ins.length+" von "+allN+" dabei)":"Spieler in dieser Runde ("+ins.length+")")+"</h2>";
    if(!all)h+='<p class="msg">Die Zahlen der anderen sind ab Spielbeginn sichtbar.</p>';
    if(!ins.length&&!preS)h+='<p class="msg">Noch niemand.</p>';
    if(ins.length||preS){
      S.ovMe=me||profMe();
      var N=S.rdraws.length;if(S.tlCur!=null&&S.tlCur>=N)S.tlCur=null;
      var kk=S.tlCur==null?N:S.tlCur;
      h+='<div id="ovtbl">'+curTable(S.tlCur==null?null:kk)+"</div>";
      if(all&&N>=1)h+=tlHtml("tlr",S.rdraws,kk);
    }
    return h+"</div>";
  }

  function fixDeadline(){
    if(!db||!realAdmin()||!S.active||S.fixing)return;
    var fd=S.rdraws.map(function(x){return x.date}).filter(Boolean).sort()[0];if(!fd)return;
    var q=fd.split("-"),want=new Date(+q[0],+q[1]-1,+q[2],19,25).getTime();
    if(S.deadline&&S.deadline>want){S.fixing=true;S.deadline=want;saveRound({deadline:want}).catch(function(){}).then(function(){S.fixing=false})}
  }
  // Hat der Spieler in der direkten Vorrunde (letzte abgeschlossene Runde) mitgespielt?
  function inPrevRound(p){
    var prev=S.draws.filter(function(d){return d.round!==S.round&&d.results}).sort(rsort)[0];if(!prev)return false;
    var nm=(p.name||"").trim().toLowerCase();
    return prev.results.some(function(x){return (x.id&&x.id===p.id)||(!x.id&&nm&&x.name&&x.name.trim().toLowerCase()===nm)});
  }
  function autoCarry(){
    if(!db||!realAdmin()||!S.active||S.ended||locked()||S.carrying||!S.loaded||!S.tipsLoaded||!S.roundLoaded||!S.drawsLoaded)return;
    // Zahlen nur automatisch übernehmen, wenn der Spieler in der Vorrunde dabei war
    var todo=allP().filter(function(p){var t=tipOf(p.id);if(joined(p.id))return false;if(sitting(t))return false;if(!inPrevRound(p))return false;var n=oldNums(p.id);return n&&n.length===PICK});
    if(!todo.length)return;
    S.carrying=true;
    todo.reduce(function(q,p){var n=oldNums(p.id).slice().sort(function(x,y){return x-y});return q.then(function(){return db.doc("tips/"+p.id).set({numbers:n,round:S.round,prev:n})})},Promise.resolve()).catch(function(){}).then(function(){S.carrying=false});
  }
  function typing(){var ae=document.activeElement,app=document.querySelector("main");return !!(ae&&app&&app.contains(ae)&&((ae.tagName==="INPUT"&&/^(text|password|number|email|search|tel)$/.test(ae.type||"text"))||ae.tagName==="SELECT"||(ae.tagName==="INPUT"&&ae.type==="range")))}
  // Abgeschlossene Runden mit Standardnamen „Runde ab …“ bekommen automatisch auch das Enddatum (letzte Ziehung)
  function fixRoundNames(){
    if(!isAdmin()||S.fixBusy||!S.loaded||!S.namesLoaded||!S.roundLoaded)return;
    // Einsatz je Ziehung (2 €) fest bei jeder Runde hinterlegen
    var noE=S.draws.filter(function(d){return !(d.e>0)});
    if(noE.length||(S.active&&!S.rE)){
      S.fixBusy=true;
      var q=noE.reduce(function(pr,d){return pr.then(function(){return db.doc("draws/r"+d.round).update({e:200})})},Promise.resolve());
      if(S.active&&!S.rE)q=q.then(function(){S.rE=200;return saveRound({e:200})});
      q.catch(function(){}).then(function(){setTimeout(function(){S.fixBusy=false;render()},1500)});
      return;
    }
    // Nachtrag: in der Runde ab 11.05.2024 fehlte die letzte Ziehung vom 28.09.2024
    var r24=S.draws.filter(function(d){return (d.draws||[]).some(function(x){return x.date==="2024-05-11"})&&(d.draws||[]).some(function(x){return x.date==="2024-09-21"})&&!(d.draws||[]).some(function(x){return x.date==="2024-09-28"})})[0];
    if(r24){
      S.fixBusy=true;
      var l24=r24.draws.concat([{date:"2024-09-28",numbers:[6,16,17,26,30,33]}]),u24=union(l24),n24={};
      var on=S.names[r24.round]||"";if(/^Runde (ab )?11\.05\.2024( – 21\.09\.2024)?$/.test(on))n24[r24.round]="Runde 11.05.2024 – 28.09.2024";
      db.doc("draws/r"+r24.round).set(Object.assign({},r24,{draws:l24,numbers:u24,results:r24.results.map(function(x){return Object.assign({},x,{hits:hits(x.numbers,u24)})})}))
        .then(function(){if(Object.keys(n24).length)return db.doc("config/names").set({m:Object.assign({},S.names,n24)})})
        .catch(function(){}).then(function(){setTimeout(function(){S.fixBusy=false},5000)});
      return;
    }
    var add={},dd=function(x){var q=x.split("-");return q[2]+"."+q[1]+"."+q[0]};
    S.draws.forEach(function(d){
      if(S.active&&d.round===S.round)return;
      var m=/^Runde ab (\d\d\.\d\d\.\d{4})$/.exec(S.names[d.round]||"");if(!m)return;
      var ds=(d.draws||[]).map(function(x){return x.date}).filter(Boolean).sort();if(!ds.length)return;
      var en=dd(ds[ds.length-1]);if(en===m[1])return;add[d.round]="Runde "+m[1]+" – "+en;
    });
    if(!Object.keys(add).length)return;
    S.fixBusy=true;
    db.doc("config/names").set({m:Object.assign({},S.names,add)}).catch(function(){}).then(function(){setTimeout(function(){S.fixBusy=false},5000)});
  }
  function render(force){
    if(!force&&(typing()||S.sliding)){S.pendingRender=true;return}
    S.pendingRender=false;applyView();
    fixDeadline();autoCarry();if(db)fixRoundNames();
    var app=document.getElementById("app"),sub=document.getElementById("sub");
    if(!db){
      if(!dbErr){sub.textContent="Lade …";app.innerHTML="";return}
      sub.textContent="";app.innerHTML='<div class="card"><p>Der Server ist nicht erreichbar.</p><p class="msg">'+esc(dbErr)+'</p><p class="msg">Liegt die Datei api.php im selben Ordner wie diese Seite, und unterstützt dein Webspace PHP?</p><div class="row"><button data-act="reload">Neu laden</button></div></div>';return;
    }
    var me=null;
    if(S.sess&&S.sess.role==="player"){
      me=S.players.filter(function(p){return p.id===S.sess.id})[0]||null;
      if(!me&&S.loaded){S.sess=null;try{localStorage.removeItem("sess")}catch(e){}}
    }
    if(!me&&S.sess&&S.sess.role==="admin"&&S.asPlayer)me=ADMINP;
    document.body.classList.toggle("loginview",!S.sess);
    if(!S.sess){var hr0=document.getElementById("hdrR");if(hr0)hr0.innerHTML="";sub.textContent="";app.innerHTML=loginHtml();return}
    var vd=null;
    if(S.view!=null&&S.view!==S.round){vd=S.draws.filter(function(d){return d.round===S.view})[0]||null;if(!vd&&S.loaded&&S.draws.length)S.view=null}
    var opts='<option value="cur">'+(S.active?esc(rname(S.round))+(S.ended?"":" (aktuell)"):"Keine laufende Runde")+"</option>";
    S.draws.filter(function(d){return d.round!==S.round}).sort(rsort).forEach(function(d){opts+='<option value="'+d.round+'"'+(vd&&vd.round===d.round?" selected":"")+">"+esc(rname(d.round))+"</option>"});
    sub.innerHTML="";
    var FD=fameDiff();
    var HB='<span id="hdrR"><button class="hamb'+(S.menuOpen?" on":"")+(FD.length&&!S.badgeOpen?" hasnew":"")+'" data-act="menu" aria-label="Menü" aria-expanded="'+(S.menuOpen?"true":"false")+'"><span></span><span></span><span></span></button>'+(S.menuOpen?(function(){var an=S.menuAnim?(S.menuAnim=false," anim"):"",pm=profMe();
      return '<div class="drawer-bg'+an+'"></div><nav class="drawer'+an+'" aria-label="Menü"><div class="dhead"><img src="logo.svg?v=3" alt="" width="44" height="44"><div><b>Lotto-Bingo</b><br><span class="msg">'+(pm?"Hallo "+esc(pm.name):"")+'</span></div><button class="dclose" data-act="menu" aria-label="Menü schließen">✕</button></div>'
        +'<button class="ditem'+(!S.profileOpen&&!S.numsOpen&&!S.pushOpen&&!S.badgeOpen&&!(isAdmin()&&["runde","spieler","runden","abr","bilanz"].indexOf(S.tab)>-1)&&!(isAdmin()?S.tab==="arch":S.ptab==="arch")?" on":"")+'" data-act="gohome">'+ic("home")+'Aktuelle Runde</button>'
        +'<button class="ditem'+(!S.profileOpen&&!S.numsOpen&&!S.pushOpen&&!S.badgeOpen&&(S.tab==="arch"||S.ptab==="arch")?" on":"")+'" data-act="goarch">'+ic("arch")+'Archiv</button>'
        +'<button class="ditem'+(S.numsOpen?" on":"")+'" data-act="gonums">'+ic("nums")+'Meine Zahlen</button>'
        +'<button class="ditem'+(S.badgeOpen?" on":"")+'" data-act="gobadge">'+ic("badge")+'Ruhmeshalle'+(FD.length?' <span class="newdot">Neu</span>':"")+'</button>'
        +'<button class="ditem'+(S.profileOpen?" on":"")+'" data-act="profile">'+ic("user")+'Mein Profil</button>'
        +'<button class="ditem'+(S.pushOpen?" on":"")+'" data-act="gopush">'+ic("bell")+'Mitteilungen</button>'
        +(realAdmin()?'<div class="dadmin"><div class="dadmh">'+ic("gear")+'Admin</div>'
          +[["spieler","users","Spieler"],["runden","rounds","Runden"],["abr","money","Abrechnung"],["bilanz","chart","Gesamtbilanz"]].map(function(x){return '<button class="ditem adm'+(isAdmin()&&!S.profileOpen&&S.tab===x[0]?" on":"")+'" data-act="admtab" data-t="'+x[0]+'">'+ic(x[1])+x[2]+"</button>"}).join("")
          +'</div>':"")
        +'<div class="dsep"></div><button class="ditem" data-act="logout">'+ic("logout")+'Abmelden</button></nav>'})():"")+"</span>";
    document.body.classList.toggle("drawopen",!!S.menuOpen);
    var gm=profMe(),gt=gm?tipOf(gm.id):null,gs="";
    if(gm&&S.active&&joined(gm.id))gs=' <span class="hsub">– schön, dass du dabei bist!</span>'+(gt&&gt.sitnext?'<div class="nextinfo">Ab der nächsten Runde setzt du aus. Ändern kannst du das unter ☰ → Meine Zahlen.</div>':"");
    else if(gm&&sitting(gt))gs='<div class="sitbadge">Du setzt aktuell aus – du spielst nicht mit, bis du wieder einsteigst.</div>';
    var h0='<div class="top" style="display:block"><div class="hrow">'+HB+'<span class="hello">Hallo <b>'+(me?esc(me.name):realAdmin()?esc(ADMINP.name):"…")+'</b> 👋'+gs.replace(/<div.*$/,"")+"</span></div>"+(gs.indexOf("<div")>-1?gs.slice(gs.indexOf("<div")):"")+"</div>",h=h0;
    if(vd){
      var r=vd.results.slice().sort(function(a,b){return hits(b.numbers,vd.numbers)-hits(a.numbers,vd.numbers)||String(a.name).localeCompare(String(b.name),"de")});
      var VT=S.vtab==="pott"?"pott":"ueb";
      h+='<div class="archbar"><div class="ai">🔒</div><div class="at"><b>Beendete Runde</b><br><b style="font-weight:600;opacity:.9">'+esc(rname(vd.round))+'</b></div><button data-act="vback">'+(S.fromArch?"← Archiv":"Zur aktuellen Runde")+'</button></div>';
      h+='<div class="tabs">'+[["ueb","Übersicht"],["pott","Pott"]].map(function(t){return '<button class="'+(VT===t[0]?"":"sec")+'" data-act="vtab" data-t="'+t[0]+'">'+t[1]+"</button>"}).join("")+'</div>';
      var vdraws=vd.draws&&vd.draws.length?vd.draws:(vd.numbers.length?[{date:null,numbers:vd.numbers}]:[]);
      if(VT==="pott"){h+=potHtml(vd.round,vd.results,vdraws.length,vd.numbers,true,"view")}
      else{
      h+='<div class="card"><h2>Spieler in dieser Runde ('+r.length+")</h2>";
      if(!r.length)h+='<p class="msg">Niemand war dabei.</p>';
      if(r.length){
        S.arcVd=vd;var vl=vd.draws&&vd.draws.length?vd.draws:[];
        if(S.tlArcR!==vd.round){S.tlArcR=vd.round;S.tlArc=null}
        var ka=S.tlArc==null?vl.length:S.tlArc;
        h+='<div id="arctbl">'+arcTable(vd,S.tlArc==null?null:ka)+"</div>";
        if(vl.length>=1)h+=tlHtml("tlra",vl,ka);
      }
      h+="</div>"+'<div class="card"><h2>Ziehungen</h2>'+(S.lottoSrc&&S.lottoSrc.length?'<p class="msg srcnote" style="margin-top:-6px;font-size:.8rem">Unter dem Datum: wie viele Quellen (LOTTO Bayern, LOTTO Hessen, LOTTO.de) dieselben Zahlen melden, z. B. ✓ 3/3.</p>':"")+drawsListHtml(vd.draws&&vd.draws.length?vd.draws:(vd.numbers.length?[{date:null,numbers:vd.numbers}]:[]),false)+"</div>"+gridHtml(false,vd.numbers);
      }
    }else{
      var none='<div class="card"><h2>Keine laufende Runde</h2><p class="msg">Zurzeit läuft keine Runde.'+(isAdmin()?"":" Sobald eine neue Runde gestartet wird, kannst du tippen.")+"</p></div>";
      function newForm(){
        if(!S.newOpen)return '<div class="card adminonly newrow"><button class="sec admbtn" data-act="newopen">➕ Neue Runde</button></div>';
        var h='<div class="card adminonly"><h2>Neue Runde</h2>'+(S.active?'<div class="nrwarn">⚠️ <b>'+esc(rname(S.round))+'</b> läuft noch. Sie wird beim Start der neuen Runde beendet und archiviert.</div>':"");
        return h+'<p class="msg">Name der neuen Runde:</p><div class="row"><input type="text" id="nrn" maxlength="50" placeholder="z. B. Dezember" value="'+esc(S.nrTxt)+'"></div><p class="msg" style="margin-top:12px">Startdatum (Spielbeginn / Tippabgabe bis):</p><div class="row"><select id="nrd" style="max-width:300px">'+(function(){var o="",d=new Date(nextSunday19()),nx=ymd(d);d.setDate(d.getDate()+7*8);for(var i=0;i<8+1+26;i++){var k=ymd(d),v=k+"T19:25";o+='<option value="'+v+'"'+(v===S.nrDate?" selected":"")+">"+fdate(k)+", 19:25 Uhr"+(k===nx?" (nächster Samstag)":k<nx?" (vergangen)":"")+"</option>";d.setDate(d.getDate()-7)}return o})()+'</select></div><div class="row" style="margin-top:12px"><button data-act="newround">Runde starten</button><button class="sec" data-act="newcancel">Abbrechen</button></div></div>';
      }
      // Einmal-Import alter Runden aus der Excel-Liste (Karte verschwindet nach dem Import)
      function impCard(){
        if(!S.loaded)return "";
        var pend=impPending();
        return (pend.length>1?'<div class="card adminonly"><h2>📥 Alte Runden aus der Excel-Liste</h2><p class="msg">'+pend.length+' Runden warten auf die Übernahme. Alle kommen als schon abgerechnet ins Archiv, die laufende Runde bleibt unberührt.</p><div class="row"><button data-act="impall">Alle '+pend.length+' übernehmen</button></div></div>':"")+pend.map(function(im){
          return '<div class="card adminonly"><h2>📥 '+esc(im.name)+' übernehmen</h2><p class="msg">'+im.p.length+' Spieler, '+im.d.length+' Ziehungen ('+sdShort(im.d[0][0])+' – '+sdShort(im.d[im.d.length-1][0])+').</p><div class="row"><button class="sec" data-act="impx" data-k="'+im.d[0][0]+'">Nur diese übernehmen</button></div></div>';
        }).join("");
      }
      var newCard=impCard()+newForm(),startCard=newCard;
      var ov=overviewHtml(me)+'<div class="card"><h2>Ziehungen</h2>'+(S.lottoSrc&&S.lottoSrc.length?'<p class="msg srcnote" style="margin-top:-6px;font-size:.8rem">Unter dem Datum: wie viele Quellen (LOTTO Bayern, LOTTO Hessen, LOTTO.de) dieselben Zahlen melden, z. B. ✓ 3/3.</p>':"")+(isAdmin()&&S.active&&!S.ended?drawsListHtml(S.rdraws,true)+'<div class="row" style="margin-top:10px"><button class="sec" data-act="lottonow"'+(S.importing?" disabled":"")+'>'+(S.importing?"Frage Quellen ab …":"↻ Zahlen abrufen")+'</button></div>'+(function(){var sg=drawSugHtml(),mb=freeSaturdays().length?'<div class="row"><button class="sec admbtn" data-act="manopen">✎ Manuell eintragen</button></div>':"";return sg||mb?'<div class="admbox">'+sg+mb+"</div>":""})():drawsListHtml(S.rdraws,false)+(S.active&&!S.ended&&!pendingDraw()?'<div class="row" style="margin-top:10px;align-items:center"><button class="sec" data-act="pendcheck"'+(S.checking?" disabled":"")+'>'+(S.checking?"Frage Quellen ab …":"↻ Zahlen abrufen")+'</button>'+(!S.checking&&S.checkFlash&&Date.now()-S.checkFlash<4000?'<span class="chk ok">'+(S.checkAdded?"✓ Neue Zahlen übernommen":"✓ Abgefragt – keine neuen Zahlen")+"</span>":"")+'</div>':""))+"</div>"+gridHtml(false);
      function drawPage(){
        var tm=function(t){return t?new Date(t*1000).toLocaleString("de-DE",{day:"2-digit",month:"2-digit",hour:"2-digit",minute:"2-digit"})+" Uhr":"–"};
        var ai='<div class="card"><h2>Automatischer Abruf</h2>';
        (S.lottoOpen||[]).forEach(function(d){
          if(freeSaturdays().indexOf(d)<0)return;var c=lottoCompare(d);if(!c.groups.length)return;
          var conflict=c.groups.length>1;
          ai+='<div style="background:var(--bg);border-radius:8px;padding:10px;margin-bottom:8px"><b>'+fdate(d)+'</b>'+(conflict?' <span class="neg">– Quellen widersprechen sich!</span>':"");
          c.groups.forEach(function(g,k){
            ai+='<div class="tr" style="border-top:'+(k?"1px solid var(--line)":"0")+'"><span>'+nums(g.n)+'<br><span class="msg"><b>'+g.by.length+' von '+c.total+' Quellen</b> melden diese Zahlen ('+g.by.map(esc).join(", ")+')</span></span><button data-act="lottosug" data-d="'+d+'" data-k="'+k+'">Übernehmen</button></div>';
          });
          var miss=(S.lottoSrc||[]).filter(function(x){return !(x.draws&&x.draws[d])}).map(function(x){return x.name});
          if(miss.length)ai+='<p class="msg" style="margin:6px 0 0">Noch keine Meldung von: '+miss.map(esc).join(", ")+"</p>";
          ai+="</div>";
        });
        ai+='<p class="msg">Samstags ab 19:30 Uhr fragt der Server alle 5 Minuten selbst ab (auch wenn niemand die App offen hat), offene Geräte zusätzlich jede Minute – bis die Ziehung da ist. Sobald eine Quelle die Zahlen liefert und keine andere widerspricht, wird sie automatisch eingetragen. Widersprechen sich Quellen, erscheint sie hier zur Auswahl.</p>';
        ai+='<p class="msg">'+(S.lottoSrc||[]).map(function(x){var td=ymd(new Date()),has=x.draws&&x.draws[td];return esc(x.name)+": "+(x.err&&!x.t?'<span class="neg">nicht erreichbar</span>':(x.err?'<span class="neg">nicht erreichbar</span> (Stand '+tm(x.t)+")":tm(x.t)))+(has?' · <span class="pos">heute: '+has.join(", ")+"</span>":"")+(x.dbg?'<br><span style="font-size:.72rem;word-break:break-all;color:var(--mut)">Diagnose: '+esc(x.dbg)+"</span>":"")}).join("<br>")+'</p>';
        ai+='<div class="row"><button class="sec" data-act="lottonow"'+(S.importing?" disabled":"")+'>'+(S.importing?"Rufe ab …":"Jetzt abrufen")+'</button><button class="'+(S.manOpen?"":"sec")+'" data-act="manopen">'+"Manuelle Eingabe"+'</button></div></div>';
        var hasSug=(S.lottoOpen||[]).some(function(d){return freeSaturdays().indexOf(d)>-1});
        return S.active&&!S.ended?ai+drawPage0():drawPage0()}
      function drawPage0(){return S.active?(S.ended?'<div class="card"><p class="msg">Die Runde ist beendet. Ziehungen können erst wieder eingetragen werden, wenn die Runde wieder gestartet ist.</p></div>':'<div class="card"><h2>Ziehungen</h2>'+(S.lottoSrc&&S.lottoSrc.length?'<p class="msg srcnote" style="margin-top:-6px;font-size:.8rem">Unter dem Datum: wie viele Quellen (LOTTO Bayern, LOTTO Hessen, LOTTO.de) dieselben Zahlen melden, z. B. ✓ 3/3.</p>':"")+drawsListHtml(S.rdraws,true)+"</div>"):none}
      if(isAdmin()){
        var ad=adminHtml(),T=(S.tab==="tipp"||S.tab==="runde")?"start":S.tab,adm=(T==="spieler"||T==="runden"),av=me||ADMINP;
        function btn(k,l,on){return '<button class="'+(on?"":"sec")+'" data-act="tab" data-t="'+k+'">'+l+"</button>"}
        if(["arch","spieler","runden","abr","runde","bilanz"].indexOf(T)<0)h+='<div class="tabs">'+btn("start","Aktuelle Runde",T==="start")+btn("pott","Pott",T==="pott")+"</div>";
        var admT={runde:"Ziehung",spieler:"Spieler",runden:"Runden",abr:"Abrechnung",bilanz:"Gesamtbilanz"}[T];
        if(admT)h+='<div class="admhead">'+admT+"</div>";
        if(adm){
          if(T==="runden"&&S.editRound!=null&&!((S.editRound===S.round&&S.active)||rdoc(S.editRound)))S.editRound=null;
          h+=T==="spieler"?ad[1]:S.editRound!=null?editPage(S.editRound):(S.active?newCard:startCard)+roundsListHtml();
        }else if(T==="runde"){h+=drawPage()}
        else if(T==="pott"){h+=S.active?curPotHtml("view"):none}
        else if(T==="arch"){h+=archiveHtml()}
        else if(T==="einst"){h+=settingsHtml()}
        else if(T==="bilanz"){h+=bilanzHtml()}
        else if(T==="abr"){
          // Rundenauswahl für die Abrechnung: aktuelle oder abgeschlossene Runde
          var arcs=S.draws.filter(function(d){return (d.round!==S.round||!S.active)&&!d.old}).sort(rsort);
          if(S.abrRound!=null&&!arcs.some(function(d){return d.round===S.abrRound}))S.abrRound=null;
          var ao=(S.active?'<option value="cur"'+(S.abrRound==null?" selected":"")+">"+esc(rname(S.round))+" (aktuell)</option>":"")+arcs.map(function(d){return '<option value="'+d.round+'"'+(S.abrRound===d.round?" selected":"")+">"+esc(rname(d.round))+"</option>"}).join("");
          if(!S.active&&S.abrRound==null&&arcs.length)S.abrRound=arcs[0].round;
          var alist=(S.active?[null]:[]).concat(arcs.map(function(d){return d.round})),ai=Math.max(0,alist.indexOf(S.abrRound==null&&S.active?null:S.abrRound));
          var acur=S.abrRound==null&&S.active,ard=acur?S.round:S.abrRound,ast=acur?(S.ended?'<span class="abrst done">Beendet</span>':'<span class="abrst live">● Läuft</span>'):'<span class="abrst done">Abgeschlossen</span>';
          var arel=ard!=null&&!!S.rel["r"+ard];
          h+='<div class="card adminonly abrhead '+(acur&&!S.ended?"hlive":"hdone")+'"><div class="abrnav">'
            +'<button class="sec abrarr" data-act="abrnav" data-i="'+(ai+1)+'"'+(ai+1>=alist.length?" disabled":"")+' aria-label="Ältere Runde" title="Ältere Runde">‹</button>'
            +'<div class="abrt"><span class="rsell">Abrechnung für</span><b>'+(ard!=null?esc(rname(ard)):"–")+'</b>'+(arel?'<span class="abrchips"><span class="abrst rel">✓ Abrechnung freigegeben</span></span>':"")+'</div>'
            +'<button class="sec abrarr" data-act="abrnav" data-i="'+(ai-1)+'"'+(ai<1?" disabled":"")+' aria-label="Neuere Runde" title="Neuere Runde">›</button></div>'
            +(alist.length>1?'<label class="abrpick"><span class="msg">Andere Runde:</span><select id="abrSel">'+ao+"</select></label>":"")+"</div>";
          if(S.abrRound!=null){var ad0=rdoc(S.abrRound);h+=ad0?potHtml(ad0.round,ad0.results,ad0.draws&&ad0.draws.length?ad0.draws.length:(ad0.numbers.length?1:0),ad0.numbers,true,"admin"):none}
          else h+=S.active?curPotHtml("admin"):none;
        }
        else if(!S.active){h+=none}
        else h+=T==="tipp"?playerHtml(av):ov;
      }else if(me){
        var tl=S.active&&locked(),PT=S.ptab==="pott"||S.ptab==="arch"?S.ptab:"ueb";
        if(PT!=="arch")h+='<div class="tabs">'+[["ueb","Aktuelle Runde"],["pott","Pott"]].map(function(t){return '<button class="'+(PT===t[0]?"":"sec")+'" data-act="ptab" data-t="'+t[0]+'">'+t[1]+"</button>"}).join("")+"</div>";
        h+=PT==="arch"?archiveHtml():PT==="einst"?settingsHtml():!S.active?rejoinHtml(me)+none:PT==="pott"?curPotHtml():PT==="tipp"?playerHtml(me):ov;
      }else{h+=none}
    }
    if(S.newpOpen&&isAdmin())h+='<div class="modal'+(S.npAnim?(S.npAnim=false," anim"):"")+'" data-modal="newp"><div class="mbox"><button class="mclose" data-act="newpclose" aria-label="Schließen">✕</button>'+newPlayerHtml()+"</div></div>";
    if(S.manOpen&&isAdmin()&&S.active&&!S.ended)h+='<div class="modal'+(S.manAnim?(S.manAnim=false," anim"):"")+'" data-modal="man"><div class="mbox"><button class="mclose" data-act="manopen" aria-label="Schließen">✕</button>'+adminHtml()[3]+'</div></div>';
    if(S.numsOpen&&S.sess){var nme=profMe();h='<div class="pghead">'+HB+'<button class="sec" data-act="profclose">← Zurück</button><h1>Meine Zahlen</h1></div>'+(nme?rejoinHtml(nme)+(S.active?playerHtml(nme):'<div class="card"><p class="msg">Zurzeit läuft keine Runde.</p></div>')+myHistoryHtml(nme):"")}
    if(S.badgeOpen&&S.sess)h='<div class="pghead">'+HB+'<button class="sec" data-act="profclose">← Zurück</button><h1>Ruhmeshalle</h1></div>'+badgesHtml();
    if(S.pushOpen&&S.sess)h='<div class="pghead">'+HB+'<button class="sec" data-act="profclose">← Zurück</button><h1>Mitteilungen</h1></div>'+pushHtml();
    if(S.profileOpen&&S.sess)h='<div class="pghead">'+HB+'<button class="sec" data-act="profclose">← Zurück</button><h1>Mein Profil</h1></div>'+profileHtml();
    // Eingabefelder nicht überschreiben, während jemand tippt (Server-Abgleich alle paar Sekunden)
    var mOld=app.querySelector(".modal"),mTop=mOld?mOld.scrollTop:0;
    var ae=document.activeElement;
    if(ae&&ae.id&&ae.tagName==="INPUT"&&app.contains(ae)&&ae.type!=="date"&&ae.type!=="datetime-local"&&ae.type!=="checkbox"){
      var fid=ae.id,s0=ae.selectionStart,s1=ae.selectionEnd;
      app.innerHTML=h;
      var ne=document.getElementById(fid);
      if(ne){ne.focus();try{if(s0!=null)ne.setSelectionRange(s0,s1)}catch(e){}}
    }else app.innerHTML=h;
    document.body.classList.toggle("archview",!!app.querySelector(".archbar"));
    var mNew=app.querySelector(".modal");if(mNew&&mOld)mNew.scrollTop=mTop;
    document.body.classList.toggle("modalopen",!!mNew);
    if(timer)clearTimeout(timer);
    if(S.deadline&&!locked()){var w=S.deadline-Date.now();if(w<2147000000)timer=setTimeout(render,w+500)}
  }

  // Schieberegler: solange der Finger drauf ist, nichts neu aufbauen
  ["touchstart","pointerdown","mousedown"].forEach(function(ev){document.addEventListener(ev,function(e){if(e.target&&e.target.type==="range")S.sliding=true},{passive:true})});
  ["touchend","touchcancel","pointerup","pointercancel","mouseup"].forEach(function(ev){document.addEventListener(ev,function(){if(!S.sliding)return;S.sliding=false;setTimeout(function(){if(S.pendingRender&&!S.sliding&&!typing())render()},150)},{passive:true})});
  // aufgeschobenes Neuzeichnen nachholen, sobald das Feld verlassen wird
  document.addEventListener("focusout",function(){setTimeout(function(){if(S.pendingRender&&!typing())render()},120)});
  // aktives Eingabefeld über der Tastatur sichtbar halten
  // Tastatur (iPhone): unten Platz schaffen, damit das iPhone das Feld selbst sauber in den sichtbaren Bereich scrollen kann
  document.addEventListener("focusin",function(e){var t=e.target;if(t&&t.tagName==="INPUT"&&/^(text|password|number)$/.test(t.type))document.body.classList.add("kb")});
  document.addEventListener("focusout",function(){setTimeout(function(){if(!typing())document.body.classList.remove("kb")},250)});
  document.addEventListener("input",function(e){
    var i=e.target.id;
    if(i==="tlr"||i==="tlra")e.target.style.setProperty("--p",Math.round((+e.target.value)/(+e.target.max||1)*100)+"%");
    if(i==="tlr"){var k=+e.target.value,N=S.rdraws.length;S.tlCur=k>=N?null:k;var t=document.getElementById("ovtbl");if(t)t.innerHTML=curTable(S.tlCur==null?null:k);var l=document.getElementById("tlrL");if(l)l.textContent=tlLabel(S.rdraws,k);return}
    if(i==="tlra"&&S.arcVd){var vl=S.arcVd.draws||[],k2=+e.target.value;S.tlArc=k2>=vl.length?null:k2;var t2=document.getElementById("arctbl");if(t2)t2.innerHTML=arcTable(S.arcVd,S.tlArc==null?null:k2);var l2=document.getElementById("tlraL");if(l2)l2.textContent=tlLabel(vl,k2);return}
    if(i==="peMail")S.peMail=e.target.value;else if(i==="pePay")S.pePay=e.target.value;else if(i==="prNmail")S.prNmail=e.target.value;else if(i==="prMail")S.prMail=e.target.value;else if(i==="prPay")S.prPay=e.target.value;else if(i==="prName")S.prName=e.target.value;else if(i==="plA")S.plA=e.target.value;else if(i==="cpOld")S.cpOld=e.target.value;else if(i==="cpNew")S.cpNew=e.target.value;else if(i==="cpNew2")S.cpNew2=e.target.value;else if(i==="newPay")S.npPay=e.target.value;else if(i==="newMail")S.npMail=e.target.value;else if(i==="peName")S.peName=e.target.value;else if(i==="pePw")S.pePw=e.target.value;else if(i==="newName")S.nameTxt=e.target.value;else if(i==="newPw")S.pwTxt=e.target.value;
    else if(i==="ln")S.ln=e.target.value;else if(i==="lpw")S.lpw=e.target.value;else if(i==="rn")S.rnTxt=e.target.value;else if(i==="nrn"){S.nrTxt=e.target.value;S.nrAuto=false}else if(i==="nrd"){S.nrDate=e.target.value;if(S.nrAuto||!String(S.nrTxt||"").trim()){S.nrTxt=nrName(S.nrDate);S.nrAuto=true;var ne=document.getElementById("nrn");if(ne)ne.value=S.nrTxt}}else if(i==="er")S.erTxt=e.target.value;else if(i==="dl")S.dlTxt=e.target.value;else if(i==="ddate"){S.ddate=e.target.value;var cb=document.querySelector('[data-act="dconfirm"]');if(cb)cb.disabled=!(S.dsel.length===DRAW&&S.ddate)}
  });
  document.addEventListener("keydown",function(e){
    if(e.key==="Enter"&&(e.target.id==="ln"||e.target.id==="lpw")){var b=document.querySelector('[data-act="login"]');if(b)b.click()}
  });
  document.addEventListener("toggle",function(e){var t=e.target;if(t&&t.classList&&t.classList.contains("bild"))S.bildOpen=t.open;if(t&&t.classList&&t.classList.contains("abrbil"))S.abrbilOpen=t.open;if(t&&t.classList&&t.classList.contains("zpaid")&&t.dataset.zk){S.zOpen=S.zOpen||{};S.zOpen[t.dataset.zk]=t.open}},true);
  document.addEventListener("change",function(e){
    if(e.target.dataset&&e.target.dataset.paid!=null){
      if(!db||!(isAdmin()||(e.target.dataset.to&&e.target.dataset.to===myId()))){e.target.checked=!e.target.checked;return}
      if(e.target.dataset.to!=null&&!(S.active&&+e.target.dataset.r===S.round)){e.target.checked=!e.target.checked;return} // Rundenbereich: nur aktuelle Runde
      if(e.target.dataset.to==null||!S.rel["r"+e.target.dataset.r]){e.target.checked=!e.target.checked;return} // abhaken erst nach Freigabe
      var cbx=e.target,on=cbx.checked,rk="r"+cbx.dataset.r,k=cbx.dataset.paid,pm=k.match(/^(.*)>(.*):(\d+)$/);
      cbx.checked=!on;
      var who=pm?pname(pm[1])+" hat "+eur(+pm[3])+" an "+pname(pm[2]):"Diese Zahlung";
      dlg({msg:on?"Bitte bestätigen: "+who+" bezahlt?":"Haken entfernen? Dann gilt: "+who+" noch nicht bezahlt.",cancel:true,ok:on?"Ja, bezahlt":"Haken entfernen"}).then(function(yes){
        if(!yes)return;
        var m=JSON.parse(JSON.stringify(S.paid||{}));m[rk]=m[rk]||{};
        if(on)m[rk][k]=(myId()||"?")+"|"+Date.now();else{delete m[rk][k];delete m[rk][k+"|f"]}S.paid=m;render();db.doc("config/paid").set({m:m}).catch(fail);
      });return}
    if(e.target.id==="plF"){S.plF=e.target.value;S.plA="";try{e.target.blur()}catch(x){}render(true);return}
    if(e.target.id==="plT"){S.plT=e.target.value;S.plA="";try{e.target.blur()}catch(x){}render(true);return}
    if(e.target.id==="potMode"&&isAdmin()){S.pot.mode=e.target.value;render();savePot({mode:e.target.value}).catch(fail);return}
    if(e.target.id==="potCash"&&isAdmin()){var crr=S.abrRound!=null?S.abrRound:S.round;if(S.rel["r"+crr]){render();return}S.pot.cashier=e.target.value;try{e.target.blur()}catch(x){}render(true);savePot({cashier:e.target.value}).catch(fail);return}
    if(e.target.id==="potE"&&isAdmin()){var v=Math.round(parseFloat(String(e.target.value).replace(",","."))*100);if(!(v>0)){note("Bitte einen gültigen Betrag eingeben, z. B. 2,00.");render();return}S.pot.e=v;render();savePot({e:v}).catch(fail);return}
    if(e.target.id==="peDraw"){S.peDraw=e.target.checked;return}
    if(e.target.id==="prNotify"){S.prNotify=e.target.checked;return}
    if(e.target.id==="newNotify"){S.npNotify=e.target.checked;return}
    if(e.target.id==="newAdm"){S.npAdm=e.target.checked;return}
    if(e.target.id==="aod"){S.aoDate=e.target.value;try{e.target.blur()}catch(x){}render(true);return}
    if(e.target.id==="abrSel"){S.abrRound=e.target.value==="cur"?null:+e.target.value;try{e.target.blur()}catch(x){}render(true);return}
    if(e.target.id==="admMode2"){S.asPlayer=!e.target.checked;try{sessionStorage.setItem("asPlayer",S.asPlayer?"1":"")}catch(x){}if(S.asPlayer&&["runde","spieler","runden","abr","bilanz"].indexOf(S.tab)>-1)S.tab="start";render(true);return}
    if(e.target.id==="admMode"){S.asPlayer=!e.target.checked;try{sessionStorage.setItem("asPlayer",S.asPlayer?"1":"")}catch(x){}S.pedit=null;S.aedit=null;S.redit=null;render();return}
    if(e.target.id==="radd"){S.raddSel=e.target.value;return}
    if(e.target.id==="rsel"){S.view=e.target.value==="cur"?null:+e.target.value;try{e.target.blur()}catch(x){}render(true)}
  });
  document.addEventListener("click",function(e){
    if(e.target&&e.target.dataset&&e.target.dataset.modal==="man"){S.manOpen=false;S.dsel=[];render(true);return}
    if(e.target&&e.target.dataset&&e.target.dataset.modal==="newp"){S.newpOpen=false;render(true);return}
    if(e.target&&e.target.dataset&&e.target.dataset.modal==="prof"){S.profileOpen=false;S.picking=false;S.choosing=false;S.sel=[];render(true);return}
    if(S.menuOpen&&!e.target.closest(".drawer")&&!e.target.closest(".hamb")){S.menuOpen=false;render(true)}
    var b=e.target.closest("button[data-act]");if(!b)return;
    if(typing()){try{document.activeElement.blur()}catch(x){}}
    var a=b.dataset.act,id=b.dataset.id,me=S.sess?(S.sess.role==="player"?S.sess.id:"admin"):null;
    if(a==="reload"){location.reload();return}
    if(a==="dinfo"){note(b.dataset.msg||"");return}
    if(a==="abrnav"){var ar2=S.draws.filter(function(d){return (d.round!==S.round||!S.active)&&!d.old}).sort(rsort).map(function(d){return d.round}),al2=(S.active?[null]:[]).concat(ar2),ni=+b.dataset.i;if(ni>=0&&ni<al2.length){S.abrRound=al2[ni];render(true);try{window.scrollTo(0,0)}catch(x){}}return}
    if(a==="admtab"){if(!realAdmin())return;S.asPlayer=false;try{sessionStorage.setItem("asPlayer","")}catch(x){}S.menuOpen=false;S.profileOpen=false;S.numsOpen=false;S.pushOpen=false;S.badgeOpen=false;S.view=null;S.tab=b.dataset.t;if(S.tab==="spieler"){loadPw();loadPushList()}render(true);try{window.scrollTo(0,0)}catch(x){}return}
    if(a==="goarch"){S.menuOpen=false;S.profileOpen=false;S.numsOpen=false;S.pushOpen=false;S.badgeOpen=false;S.view=null;S.tab="arch";S.ptab="arch";render(true);try{window.scrollTo(0,0)}catch(x){}return}
    if(a==="gopush"){S.menuOpen=false;S.profileOpen=false;S.numsOpen=false;S.pushOpen=true;pushRefresh();render(true);try{window.scrollTo(0,0)}catch(x){}return}
    if(a==="gobadge"){S.fameShow=fameDiff();fameSeen();S.menuOpen=false;S.profileOpen=false;S.numsOpen=false;S.pushOpen=false;S.badgeOpen=true;render(true);try{window.scrollTo(0,0)}catch(x){}return}
    if(a==="gonums"){S.menuOpen=false;S.profileOpen=false;S.numsOpen=true;S.pushOpen=false;S.badgeOpen=false;S.picking=false;S.choosing=false;S.sel=[];render(true);try{window.scrollTo(0,0)}catch(x){}return}
    if(a==="gohome"){S.menuOpen=false;S.profileOpen=false;S.numsOpen=false;S.pushOpen=false;S.badgeOpen=false;S.picking=false;S.choosing=false;S.tab="start";S.ptab="ueb";S.view=null;render(true);try{window.scrollTo(0,0)}catch(x){}return}
    if(a==="menu"){S.menuOpen=!S.menuOpen;S.menuAnim=S.menuOpen;render(true);return}
    if(a==="pushon"){
      if(!pushSup()||S.pushBusy)return;S.pushBusy=true;
      var rp=Notification.requestPermission();
      Promise.resolve(rp).then(function(perm){
        if(perm!=="granted"){S.push=Object.assign({},S.push,{perm:perm});render(true);if(perm==="denied")return note("Mitteilungen wurden nicht erlaubt. Du kannst sie später in den Einstellungen deines Handys bzw. Browsers erlauben.");return}
        return Promise.all([navigator.serviceWorker.register("sw.js").then(function(){return navigator.serviceWorker.ready}),post({op:"pushkey"})]).then(function(x){var reg=x[0],k=x[1].pub;
          return reg.pushManager.getSubscription().then(function(sb){return sb||reg.pushManager.subscribe({userVisibleOnly:true,applicationServerKey:u8key(k)})});
        }).then(function(sub){return getAuth().then(function(au){return post({op:"pushsub",auth:au,sub:sub.toJSON(),only:1})})}).then(function(){
          S.push={sup:true,perm:"granted",on:true};pushRefresh();render(true);return note("Mitteilungen sind eingeschaltet – nur auf diesem Gerät. Ein früheres Gerät von dir bekommt ab jetzt keine mehr.");
        });
      }).catch(fail).then(function(){S.pushBusy=false;render(true)});
      return;
    }
    if(a==="pushoff"){
      navigator.serviceWorker.getRegistration().then(function(reg){return reg?reg.pushManager.getSubscription():null}).then(function(sub){
        if(!sub)return;return post({op:"pushunsub",endpoint:sub.endpoint}).catch(function(){}).then(function(){return sub.unsubscribe()});
      }).then(function(){S.push={sup:true,perm:Notification.permission,on:false};render(true)}).catch(fail);
      return;
    }
    if(a==="pushtest"){
      var ep=(S.push||{}).ep;if(!ep)return;
      post({op:"pushtest",endpoint:ep,kind:b.dataset.k||""}).then(function(){return note(b.dataset.k==="draw"?"Test „Neue Ziehung“ ist unterwegs – sie sollte gleich erscheinen.":b.dataset.k==="end"?"Test „Runde beendet“ ist unterwegs – sie sollte gleich erscheinen.":"Test-Mitteilung ist unterwegs – sie sollte gleich erscheinen.")}).catch(fail);
      return;
    }
    if(a==="profile"){pushRefresh();var pm=profMe();S.menuOpen=false;S.numsOpen=false;S.pushOpen=false;S.badgeOpen=false;S.prPay=payMe(pm);S.prMail=payMail(pm);S.prNotify=!!(pm&&pm.notify);S.prNmail=pm&&pm.nmail?pm.nmail:(payMail(pm)||"");document.body.classList.remove("drawopen");S.profileOpen=true;try{window.scrollTo(0,0)}catch(x){}S.prName=pm?pm.name:"";S.cpNew=S.cpNew2="";render(true);return}
    if(a==="profclose"){S.menuOpen=false;S.profileOpen=false;S.numsOpen=false;S.pushOpen=false;S.badgeOpen=false;S.picking=false;S.choosing=false;S.sel=[];render(true);try{window.scrollTo(0,0)}catch(x){}return}
    if(a==="prpay"){
      var pp0=profMe();if(!pp0||!db)return;var pv=payClean(S.prPay),pm2=String(S.prMail||"").trim();
      if(pv.indexOf("@")>-1){note("Bitte keine E-Mail-Adresse, sondern deinen PayPal.me-Namen eintragen (z. B. MaxMuster). Den findest du in PayPal unter Profil → PayPal.me.");return}
      pm2="";
      if(pv&&!/^[A-Za-z0-9._-]{2,40}$/.test(pv)){note("Das sieht nicht nach einem PayPal.me-Namen aus. Bitte nur den Namen eintragen, z. B. MaxMuster.");return}
      S.prPay=pv;S.prMail=pm2;
      (pp0.id==="admin"?db.doc("config/admin").set({name:ADMINP.name,ph:HASH,paypal:pv,ppmail:pm2}):db.doc("players/"+pp0.id).update({paypal:pv,ppmail:pm2})).then(function(){render(true);return note(pv||pm2?"PayPal-Angaben gespeichert.":"PayPal-Angaben entfernt.")}).catch(fail);
      return;
    }
    if(a==="prnotify"){
      var pn0=profMe();if(!pn0||pn0.id==="admin"||!db)return;var nm2=String(S.prNmail||"").trim();
      if(S.prNotify&&!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(nm2)){note("Bitte eine gültige E-Mail-Adresse eintragen.");return}
      db.doc("players/"+pn0.id).update({notify:!!S.prNotify,nmail:nm2}).then(function(){render(true);return note(S.prNotify?"Benachrichtigungen eingeschaltet. Du bekommst eine Mail, wenn eine neue Runde startet und du nicht dabei bist.":"Benachrichtigungen ausgeschaltet.")}).catch(fail);
      return;
    }
    if(a==="notifynow"){
      if(!isAdmin())return;
      dlg({msg:"Jetzt alle Spieler per E-Mail benachrichtigen, die bei der aktuellen Runde nicht dabei sind und Benachrichtigungen eingeschaltet haben?",cancel:true,ok:"Senden"}).then(function(ok){if(!ok)return;
        return adminPost({op:"notify"}).then(function(j){return note(notifyMsg(j))});
      }).catch(function(e){if(e&&e.message==="abgebrochen")return;fail(e)});
      return;
    }
    if(a==="copypay"){var cv=b.dataset.v;try{navigator.clipboard.writeText(cv).then(function(){note((cv.indexOf("@")>-1?"E-Mail-Adresse":/^[0-9,]+$/.test(cv)?"Betrag":"PayPal-Name")+" kopiert: "+cv)},function(){note(cv)})}catch(x){note(cv)}return}
    if(a==="prname"){
      var pme=profMe();if(!pme||!db)return;
      var nn=(S.prName||"").trim(),low=nn.toLowerCase(),oldLow=pme.name.trim().toLowerCase(),pid=pme.id;
      if(!nn){note("Bitte einen Namen eingeben.");return}
      if(nn===pme.name){note("Der Name ist unverändert.");return}
      if((pid!=="admin"&&low===ADMIN)||S.players.some(function(x){return x.id!==pid&&x.name.trim().toLowerCase()===low})){note("Diesen Namen gibt es schon.");return}
      (pid==="admin"?db.doc("config/admin").set({name:nn,ph:HASH,paypal:ADMINP.paypal||"",ppmail:ADMINP.ppmail||""}):db.doc("players/"+pid).update({name:nn})).then(function(){
        if(!realAdmin())return; // bei Spielern erledigt das der Server
        var m0=function(x){return x.id===pid||(!x.id&&x.name&&x.name.trim().toLowerCase()===oldLow)};
        return S.draws.filter(function(d){return d.results.some(m0)}).reduce(function(q,d){
          var res=d.results.map(function(x){return m0(x)?Object.assign({},x,{id:pid,name:nn}):x});
          return q.then(function(){return db.doc("draws/r"+d.round).set(Object.assign({},d,{results:res}))});
        },Promise.resolve());
      }).then(function(){render(true);return note("Dein Name ist jetzt „"+nn+"“. Melde dich künftig mit diesem Namen und deinem bisherigen Passwort an.")}).catch(fail);
      return;
    }
    if(a==="setview"){
      var vv=b.dataset.v,pv=meP();if(!VIEWN[vv])return;
      try{localStorage.setItem("lbview",vv)}catch(e){}
      if(pv&&pv.view!==vv)db.doc("players/"+pv.id).update({view:vv}).catch(fail);
      render(true);return;
    }
    if(a==="pview"&&isAdmin()){
      var pvid=b.dataset.id,pvv=b.dataset.v;if(!VIEWN[pvv]||!pvid)return;
      db.doc("players/"+pvid).update({view:pvv}).then(function(){render(true)}).catch(fail);return;
    }
    if(a==="logout"){ping(true);setSess(null);return}
    if(a==="potedit"&&isAdmin()&&db){
      var er=+b.dataset.r,cur0=potE(er),isC=S.active&&er===S.round;
      if(S.rel["r"+er]){note("Die Abrechnung ist schon freigegeben – der Einsatz kann nicht mehr geändert werden.");return}
      dlg({msg:"Einsatz pro Spieler und Ziehung für "+rname(er)+" (in €):",input:true,def:(cur0/100).toFixed(2).replace(".",","),cancel:true,ok:"Speichern"}).then(function(v){
        if(v==null||v===false)return;
        var ev=Math.round(parseFloat(String(v).replace(",","."))*100);
        if(!(ev>0)){note("Bitte einen gültigen Betrag eingeben, z. B. 2,00.");return}
        if(ev===cur0||S.rel["r"+er])return;
        if(isC){S.rE=ev;S.pot.e=ev;render();return saveRound({e:ev}).then(function(){return savePot({e:ev})})}
        var d=rdoc(er);if(!d)return;d.e=ev;render();return db.doc("draws/r"+er).update({e:ev});
      }).catch(fail);
      return;
    }
    if((a==="potmode"||a==="potrel"||a==="pladd"||a==="pldel"||a==="plsug"||a==="plauto"||a==="plmanual")&&rOpen(b.dataset.r)){note("Die Runde läuft noch – abrechnen kannst du erst, wenn sie beendet ist.");return}
    if(a==="potrel"&&isAdmin()&&db){
      var rm=JSON.parse(JSON.stringify(S.rel||{})),rk2="r"+b.dataset.r,on=b.dataset.v==="1";
      if(on&&b.dataset.w!=="1"){note("Die Abrechnung kann erst freigegeben werden, wenn die Runde einen Gewinner hat.");return}
      var go3=on?dlg({msg:"Zahlungen für die Spieler freigeben? Sie sehen dann, wer an wen wie viel zahlt.",cancel:true,ok:"Freigeben"}):Promise.resolve(true);
      go3.then(function(ok){if(!ok)return;if(on)rm[rk2]=true;else delete rm[rk2];S.rel=rm;render();return db.doc("config/potrel").set({m:rm})}).catch(fail);
      return;
    }
    if(a==="potmode"&&isAdmin()&&db){
      var nm=b.dataset.m,pr0=+b.dataset.r;
      if(rMode(pr0)===nm)return;
      if(S.rel["r"+pr0]){note("Die Abrechnung ist schon freigegeben – die Art der Abrechnung kann nicht mehr geändert werden. Erst unter Schritt 3 „Verbergen“ antippen.");return}
      if(nm==="manual"){
        var mr1=+b.dataset.r,mk1="r"+mr1,mm1=JSON.parse(JSON.stringify(S.plan||{}));
        var had1=!!(mm1[mk1]&&mm1[mk1].length);
        (had1?dlg({msg:"Es sind schon Zahlungen eingeteilt. Alles leeren und neu einteilen?",cancel:true,ok:"Leeren",no:"Behalten"}):Promise.resolve(true)).then(function(clr){
          if(clr)mm1[mk1]=[];S.plF="";S.plT="";S.plA="";
          S.plan=mm1;render(true);
          db.doc("config/plan").set({m:mm1}).then(function(){return setRMode(mr1,"manual")}).catch(fail);
        });
      }else{setRMode(pr0,nm).catch(fail);render(true)}
      return;
    }
    if(a==="plauto"&&isAdmin()&&db){setRMode(+b.dataset.r,"direct").catch(fail);render();return}
    if(a==="plmanual"&&isAdmin()&&db){
      var mr0=+b.dataset.r,mk="r"+mr0,mm=JSON.parse(JSON.stringify(S.plan||{})),cur=potCurrentTransfers(mr0);
      if(!mm[mk])mm[mk]=[];
      S.plan=mm;render();
      db.doc("config/plan").set({m:mm}).then(function(){return setRMode(mr0,"manual")}).catch(fail);return;
    }
    if((a==="pladd"||a==="pldel"||a==="plsug")&&isAdmin()&&db){
      if(S.rel["r"+b.dataset.r]){note("Die Abrechnung ist freigegeben – die Zahlungen sind festgelegt.");return}
      var prk="r"+b.dataset.r,pm=JSON.parse(JSON.stringify(S.plan||{})),list=pm[prk]||[];
      var savePlan=function(){pm[prk]=list;S.plan=pm;render();return db.doc("config/plan").set({m:pm}).catch(fail)};
      if(a==="pladd"){
        var amt=Math.round(parseFloat(String(S.plA).replace(",","."))*100);
        if(!S.plF||!S.plT){note("Bitte auswählen, wer an wen zahlt.");return}
        if(S.plF===S.plT){note("Zahler und Empfänger müssen verschieden sein.");return}
        if(!(amt>0)){note("Bitte einen gültigen Betrag eingeben, z. B. 6,00.");return}
        list.push({f:S.plF,t:S.plT,a:amt});S.plA="";savePlan();
      }else if(a==="pldel"){list.splice(+b.dataset.i,1);savePlan()}
      else{
        var rr2=+b.dataset.r,src;
        if(rr2===S.round&&S.active)src=allP().filter(function(p){return joined(p.id)}).map(function(p){return{id:p.id,name:p.name,numbers:tipOf(p.id).numbers}}),src=potCalc(src,S.rdraws.length,S.drawn,S.round);
        else{var dd2=rdoc(rr2);if(!dd2)return;src=potCalc(dd2.results,dd2.draws&&dd2.draws.length?dd2.draws.length:(dd2.numbers.length?1:0),dd2.numbers,dd2.round)}
        var sug=potTransfers(src.rows,rr2,"direct");
        var go2=list.length?dlg({msg:"Die bisher eingetragenen Zahlungen werden durch den Vorschlag ersetzt. Fortfahren?",cancel:true,ok:"Ersetzen"}):Promise.resolve(true);
        go2.then(function(ok){if(!ok)return;list=sug.map(function(t){return{f:t.f,t:t.t,a:t.a}});savePlan()});
      }
      return;
    }
    if(a==="lottonow"){importLotto(true);return}
    if(a==="sitnext"||a==="unsitnext"){
      if(!me||!joined(me))return;
      var go4=a==="sitnext"?dlg({msg:"Ab der nächsten Runde aussetzen? In der laufenden Runde bleibst du mit deinen Zahlen dabei.",cancel:true,ok:"Ab nächster Runde aussetzen"}):Promise.resolve(true);
      go4.then(function(ok){if(!ok)return;return db.doc("tips/"+me).update({sitnext:a==="sitnext"}).then(function(){render(true)})}).catch(fail);
      return;
    }
    if(a==="rejoin"||a==="sitagain"){
      if(!me)return;var tr=tipOf(me),onr=oldNums(me);if(!onr)return;
      var doc=a==="rejoin"?{numbers:onr,round:0,prev:onr}:{numbers:onr,round:0,prev:onr,out:S.round,sitout:true};
      db.doc("tips/"+me).set(doc).then(function(){render(true);if(a==="rejoin")return note("Prima! Du bist ab der nächsten Runde automatisch wieder dabei.")}).catch(fail);
      return;
    }
    if(a==="pendcheck"){
      if(S.checking||S.autoBusy)return;
      S.checking=true;render(true);
      post({op:"lotto",force:true,apply:true,by:myId()}).then(function(j){S.lastCheck=Date.now();if(j.sources)S.lottoSrc=j.sources;S.checkAdded=j.added?j.added.length:0;if(S.checkAdded)return db.reload()})
        .catch(function(){S.lastCheck=Date.now()})
        .then(function(){S.checking=false;S.checkFlash=Date.now();render(true);setTimeout(function(){render()},4100)});
      return;
    }
    if(a==="manopen"){S.manOpen=!S.manOpen;S.manAnim=S.manOpen;if(!S.manOpen)S.dsel=[];render();return}
    if(a==="lottosug"){if(isAdmin())takeSug(b.dataset.d,b.dataset.k);return}
    if(a==="gopot"){if(isAdmin())S.tab="pott";else S.ptab="pott";render();return}
    if(a==="tab"){S.tab=b.dataset.t;S.manOpen=false;S.profileOpen=false;S.numsOpen=false;S.pushOpen=false;S.badgeOpen=false;if(S.tab==="spieler"){loadOnline();loadPw();loadPushList()}S.pedit=null;S.aedit=null;S.redit=null;S.asel=[];render();return}
    if(a==="viewarch"){S.view=+b.dataset.r;S.vtab="ueb";S.fromArch=true;render(true);try{window.scrollTo(0,0)}catch(x){}return}
    if(a==="vtab"){S.vtab=b.dataset.t;render(true);return}
    if(a==="vback"){S.view=null;S.vtab="ueb";if(S.fromArch){S.tab="arch";S.ptab="arch"}S.fromArch=false;render(true);return}
    if(a==="ptab"){S.numsOpen=false;S.pushOpen=false;S.badgeOpen=false;S.profileOpen=false;S.ptab=b.dataset.t;S.cpOld=S.cpNew=S.cpNew2="";render();return}
    if(a==="viewround"){S.view=+b.dataset.r;S.tab="start";render();return}
    if(a==="loginbig"){var lv=lsView();try{localStorage.setItem("lbview",lv==="big"||lv==="simple"?"normal":"big")}catch(e){}render(true);return}
    if(a==="login"){
      var nm=S.ln.trim(),low=nm.toLowerCase();if(!nm||!S.lpw){S.err="Bitte Name und Passwort eingeben.";render();return}
      // Prüfung auf dem Server (die Passwort-Hashes werden nicht mehr an die Seite geschickt)
      var lpw0=S.lpw;S.err="";
      post({op:"login",name:nm,pw:lpw0}).then(function(j){
        var ss=j.role==="admin"?{role:"admin",token:j.token}:{role:"player",id:j.id,token:j.token};
        LB_AUTH=ss;
        return (db?db.reload():Promise.resolve()).then(function(){S.lpw="";setSess(ss);if(ss.role==="admin")S.apw=lpw0});
      }).catch(function(e){LB_AUTH=S.sess;S.err=e&&e.status===403?"Name oder Passwort ist falsch.":"Anmeldung fehlgeschlagen: "+((e&&e.message)||e);render()});
      return;
    }
    if(!db)return;
    if(/^r(edit|num|save|clr|close|rm|addgo)$/.test(a)){
      if(!isAdmin())return;
      if(a==="rnum"){var kr=+b.dataset.n,ir=S.asel.indexOf(kr);if(ir>-1)S.asel.splice(ir,1);else if(S.asel.length<PICK)S.asel.push(kr);render();return}
      if(a==="rclr"){S.asel=[];render();return}
      if(a==="rclose"){S.redit=null;S.asel=[];render();return}
      var rr=a==="rsave"?(S.redit&&S.redit.r):+b.dataset.r,dd0=rdoc(rr);if(!dd0)return;
      if(a==="redit"){var ii=+b.dataset.i;if(S.redit&&S.redit.r===rr&&S.redit.i===ii){S.redit=null;S.asel=[]}else{S.redit={r:rr,i:ii};S.asel=dd0.results[ii].numbers.slice()}render();return}
      if(a==="raddgo"){var sel=document.getElementById("radd"),pid=sel?sel.value:"";if(!pid)return;S.redit={r:rr,pid:pid};S.asel=[];render();return}
      var res0=dd0.results.slice();
      if(a==="rrm"){
        var ix=+b.dataset.i,x0=res0[ix];if(!x0)return;
        dlg({msg:x0.name+" aus "+rname(rr)+" entfernen?",cancel:true,ok:"Entfernen"}).then(function(ok){
          if(!ok)return;res0.splice(ix,1);S.redit=null;S.asel=[];
          return db.doc("draws/r"+rr).set(Object.assign({},dd0,{results:res0}));
        }).catch(fail);return;
      }
      if(a==="rsave"){
        if(S.asel.length!==PICK)return;
        var nn3=S.asel.slice().sort(function(x,y){return x-y}),E=S.redit;
        if(E.pid){var pp=allP().filter(function(p){return p.id===E.pid})[0];if(!pp)return;res0.push({id:pp.id,name:pp.name,numbers:nn3,hits:hits(nn3,dd0.numbers)})}
        else{var old=res0[E.i];if(!old)return;res0[E.i]=Object.assign({},old,{numbers:nn3,hits:hits(nn3,dd0.numbers)})}
        db.doc("draws/r"+rr).set(Object.assign({},dd0,{results:res0})).then(function(){S.redit=null;S.asel=[];render()}).catch(fail);
      }
      return;
    }
    if(a==="cpopen"){S.cpOpen=!S.cpOpen;S.cpOld=S.cpNew=S.cpNew2="";render();return}
    if(a==="cpsave"){
      if(!S.sess)return;
      if(!S.cpNew){note("Bitte ein neues Passwort eingeben.");return}
      if(S.sess.role==="admin"){
        if(S.cpNew!==S.cpNew2){note("Die beiden neuen Passwörter stimmen nicht überein.");return}
        setPwAdmin("admin",S.cpNew).then(function(){S.cpNew=S.cpNew2="";render(true);return note("Dein neues Passwort ist gespeichert.")}).catch(function(e){if(e&&e.message==="abgebrochen")return;fail(e)});
        return;
      }
      if(S.cpNew!==S.cpNew2){note("Die beiden neuen Passwörter stimmen nicht überein.");return}
      post({op:"setpw",id:S.sess.id,newpw:S.cpNew,auth:{role:"player",id:S.sess.id,token:S.sess.token||""}}).then(function(){S.cpOld=S.cpNew=S.cpNew2="";return db.reload()}).then(function(){render();return note("Dein neues Passwort ist gespeichert.")}).catch(fail);
      return;
    }
    if(a==="pwshow"){
      if(!isAdmin())return;
      note("Passwörter werden aus Sicherheitsgründen nicht mehr gespeichert und angezeigt. Du kannst beim Spieler unter „Bearbeiten“ ein neues Passwort vergeben.");
      return;
    }
    if(a==="aedit"||a==="anum"||a==="aold"||a==="aclr"||a==="asave"||a==="aclear"){
      if(!isAdmin())return;
      if(a==="aedit"){
        if(S.aedit===id){S.aedit=null;S.asel=[]}
        else{S.aedit=id;var ta=tipOf(id);S.asel=joined(id)?ta.numbers.slice():[]}
        render();
      }else if(a==="anum"){
        var ka=+b.dataset.n,ia=S.asel.indexOf(ka);
        if(ia>-1)S.asel.splice(ia,1);else if(S.asel.length<PICK)S.asel.push(ka);
        render();
      }else if(a==="aold"){var oa=oldNums(id);S.asel=oa?oa.slice():[];render()
      }else if(a==="aclr"){S.asel=[];render()
      }else if(a==="asave"){
        if(S.asel.length!==PICK||!S.active)return;
        var an=S.asel.slice().sort(function(x,y){return x-y});
        db.doc("tips/"+id).set({numbers:an,round:S.round,prev:oldNums(id)||[]}).then(function(){S.aedit=null;S.asel=[];render();
          if(!S.ended&&hits(an,S.drawn)===PICK){var w=bingoWinners();if(!w.some(function(p){return p.id===id})){var pp=allP().filter(function(p){return p.id===id})[0];if(pp)w.push(pp)}S.ended=true;render();return saveRound({ended:true}).then(function(){return note(bingoMsg(w))})}
        }).catch(fail);
      }else if(a==="aclear"){
        var pn=id==="admin"?ADMINP:S.players.filter(function(x){return x.id===id})[0];
        dlg({msg:"Zahlen von "+(pn?pn.name:"diesem Spieler")+" für diese Runde entfernen? Er ist danach nicht mehr dabei.",cancel:true,ok:"Entfernen"}).then(function(ok){
          if(!ok)return;
          var oc=oldNums(id);S.aedit=null;S.asel=[];
          return oc?db.doc("tips/"+id).set({numbers:oc,round:0,prev:oc,out:S.round,sitout:true}):db.doc("tips/"+id).delete();
        }).catch(fail);
      }
      return;
    }
    if(a==="newp"){S.newpOpen=true;S.npAnim=true;S.nameTxt="";S.pwTxt="";S.npPay="";S.npMail="";S.npNotify=false;S.npAdm=false;render(true);return}
    if(a==="newpclose"){S.newpOpen=false;render(true);return}
    if(a==="genpw"){var wd=["Sonne","Mond","Stern","Glueck","Kugel","Bingo","Lotto","Kleeblatt","Wolke","Blitz"];S.pwTxt=wd[Math.floor(Math.random()*wd.length)]+(10+Math.floor(Math.random()*90));render(true);return}
    if(a==="add"){
      var n=S.nameTxt.trim();if(!n||!S.pwTxt){note("Bitte Name und Passwort eingeben.");return}
      var npay=payClean(S.npPay),nmail=String(S.npMail||"").trim();
      if(npay&&(npay.indexOf("@")>-1||!/^[A-Za-z0-9._-]{2,40}$/.test(npay))){note("Bitte beim PayPal.me-Namen nur den Namen eintragen, z. B. MaxMuster.");return}
      if(nmail&&!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(nmail)){note("Bitte eine gültige E-Mail-Adresse eintragen.");return}
      if(S.npNotify&&!nmail){note("Für Benachrichtigungen bitte eine E-Mail-Adresse eintragen.");return}
      if(n.toLowerCase()===ADMIN||S.players.some(function(p){return p.name.trim().toLowerCase()===n.toLowerCase()})){note("Diesen Namen gibt es schon.");return}
      var npw=S.pwTxt;
      var newId=null;
      getAuth().then(function(){return phash(n,npw)}).then(function(h){return db.collection("players").add({name:n,ph:h,created:Date.now(),paypal:npay,nmail:nmail,notify:!!S.npNotify})}).then(function(r){newId=r.id;return setPwAdmin(r.id,npw)}).then(function(){if(S.npAdm&&newId)return adminPost({op:"setadmin",id:newId,val:true})}).then(function(){S.nameTxt="";S.pwTxt="";S.newpOpen=false;render(true);return note(n+" wurde angelegt. Passwort: "+npw)}).catch(function(e){if(e&&e.message==="abgebrochen")return;fail(e)});
    }else if(a==="pw"){
      var p=S.players.filter(function(x){return x.id===id})[0];if(!p)return;
      dlg({msg:"Neues Passwort für "+p.name+":",input:true,cancel:true,ok:"Speichern"}).then(function(np){
        if(!np)return;
        return setPwAdmin(id,np).then(function(){return note("Passwort für "+p.name+" gespeichert.")});
      }).catch(fail);
    }else if(a==="pedit"){
      var pe=id==="admin"?ADMINP:S.players.filter(function(x){return x.id===id})[0];if(!pe)return;
      if(S.pedit===id){S.pedit=null}else{S.pedit=id;S.peName=pe.name;S.pePw="";S.pePay=payMe(pe);S.peMail=payMail(pe);S.peDraw=pe.isAdmin===true}
      render();
    }else if(a==="psave"){
      var isA=id==="admin",pr=isA?{name:ADMINP.name}:S.players.filter(function(x){return x.id===id})[0];if(!pr)return;
      var nn=(S.peName||"").trim(),pw=S.pePw||"",low=nn.toLowerCase(),oldLow=pr.name.trim().toLowerCase();
      if(!nn){note("Bitte einen Namen eingeben.");return}
      if((!isA&&low===ADMIN)||S.players.some(function(x){return x.id!==id&&x.name.trim().toLowerCase()===low})){note("Diesen Namen gibt es schon.");return}
      var ren=nn!==pr.name;
      var permCh=!isA&&((pr.isAdmin===true)!==!!S.peDraw);
      var prs=isA?ADMINP:pr,payNew=payClean(S.pePay),mailNew="",payCh=payNew!==payMe(prs)||mailNew!==payMail(prs);
      if(!ren&&!pw&&!permCh&&!payCh){S.pedit=null;render();return}
      var pre=(pw||permCh)?getAuth():Promise.resolve();
      pre.then(function(){if(!ren)return;return isA?db.doc("config/admin").set({name:nn,ph:HASH,paypal:ADMINP.paypal||"",ppmail:ADMINP.ppmail||""}):db.doc("players/"+id).update({name:nn,hn:pr.hn||pr.name})}).then(function(){if(payCh)return isA?db.doc("config/admin").set({name:ren?nn:ADMINP.name,ph:HASH,paypal:payNew,ppmail:mailNew}):db.doc("players/"+id).update({paypal:payNew,ppmail:mailNew})}).then(function(){if(permCh)return adminPost({op:"setadmin",id:id,val:!!S.peDraw}).then(function(){return db.reload()})}).then(function(){if(pw)return setPwAdmin(id,pw)}).then(function(){
        if(!ren)return;
        // Namen auch in abgeschlossenen Runden aktualisieren
        var m0=function(x){return x.id===id||(!x.id&&x.name&&x.name.trim().toLowerCase()===oldLow)};
        return S.draws.filter(function(d){return d.results.some(m0)}).reduce(function(q,d){
          var res=d.results.map(function(x){return m0(x)?Object.assign({},x,{id:id,name:nn}):x});
          return q.then(function(){return db.doc("draws/r"+d.round).set(Object.assign({},d,{results:res}))});
        },Promise.resolve());
      }).then(function(){
        S.pedit=null;S.pePw="";render();
        return note((ren?pr.name+" heißt jetzt "+nn+". ":"")+(permCh?(S.peDraw?nn+" hat jetzt Admin-Rechte. ":nn+" hat keine Admin-Rechte mehr. "):"")+(payCh?"PayPal-Angabe gespeichert. ":"")+(pw?"Das neue Passwort ist gespeichert.":"Das Passwort bleibt unverändert."));
      }).catch(function(e){if(e&&e.message==="abgebrochen")return;fail(e)});
    }else if(a==="rm"){
      var p2=S.players.filter(function(x){return x.id===id})[0];
      if(p2)dlg({msg:p2.name+" wirklich entfernen?",cancel:true,ok:"Entfernen"}).then(function(ok){if(ok){db.doc("players/"+id).delete().then(function(){return db.doc("tips/"+id).delete().catch(function(){})}).catch(fail)}})
    }else if(a==="setname"){
      var rn=(S.rnTxt==null?"":S.rnTxt).trim();if(!rn)return;
      setNames(S.round,rn).then(function(){S.rnTxt=null;render()}).catch(fail);
    }else if(a==="setdl"){
      var v=document.getElementById("dl").value;if(!v)return;
      saveRound({deadline:new Date(v).getTime()}).catch(fail);
    }else if(a==="dsel"){if(!canDraw())return;
      var k0=+b.dataset.n,j=S.dsel.indexOf(k0);
      if(j>-1)S.dsel.splice(j,1);else if(S.dsel.length<DRAW)S.dsel.push(k0);
      render();
    }else if(a==="dclear"){S.dsel=[];render()
    }else if(a==="dconfirm"){if(!canDraw())return;
      if(S.dsel.length!==DRAW||!S.ddate)return;
      if(freeSaturdays().indexOf(S.ddate)<0){note("Für dieses Datum gibt es schon eine Ziehung, oder es ist kein Samstag.");return}
      var dn=S.dsel.slice().sort(function(x,y){return x-y}),dd=S.ddate;
      dlg({msg:"Ziehung vom "+fdate(dd)+" mit den Zahlen "+dn.join(", ")+" speichern?",cancel:true,ok:"Bestätigen"}).then(function(ok){
        if(!ok)return;
        var l=S.rdraws.concat([{date:dd,numbers:dn,by:myId(),at:Date.now(),man:true}]);S.rdraws=l;S.drawn=union(l);S.dsel=[];S.manOpen=false;
        var w=bingoWinners();if(w.length)S.ended=true;render();
        return saveRound(w.length?{draws:l,ended:true}:{draws:l}).then(function(){if(w.length)return note(bingoMsg(w))});
      }).catch(fail);
    }else if(a==="ddel"){if(!canDraw())return;
      var di=+b.dataset.i;
      dlg({msg:"Diese Ziehung wirklich löschen?",cancel:true,ok:"Löschen"}).then(function(ok){
        if(!ok)return;
        var l=S.rdraws.filter(function(_,q){return q!==di});S.rdraws=l;S.drawn=union(l);render();
        return saveRound({draws:l});
      }).catch(fail);
    }else if(a==="newopen"){
      S.newOpen=true;S.nrDate=toInput(nextSunday19());S.nrTxt=nrName(S.nrDate);S.nrAuto=true;render();
    }else if(a==="impx"||a==="impall"){
      if(!isAdmin()||S.busy)return;
      var pend=impPending(),list=a==="impall"?pend:pend.filter(function(x){return x.d[0][0]===b.dataset.k});if(!list.length)return;
      var miss1=[],prep=list.map(function(im){
        var idr=im.d.map(function(x){return{date:x[0],numbers:x[1]}}),iu=union(idr);
        var ires=im.p.map(function(x){var pl=allP().filter(function(p){return p.id===x[0]})[0]||allP().filter(function(p){return p.name.trim().toLowerCase()===x[1].toLowerCase()})[0];if(!pl&&miss1.indexOf(x[1])<0)miss1.push(x[1]);return{id:pl?pl.id:null,name:pl?pl.name:x[1],numbers:x[2],hits:hits(x[2],iu)}});
        return{im:im,idr:idr,iu:iu,ires:ires,win:ires.filter(function(x){return x.hits===PICK}).map(function(x){return x.name})};
      });
      var msg=list.length===1?list[0].name+" mit "+prep[0].ires.length+" Spielern und "+prep[0].idr.length+" Ziehungen ins Archiv übernehmen?":list.length+" Runden ins Archiv übernehmen ("+list.map(function(x){return x.name.replace("Runde ab ","")}).join(", ")+")?";
      dlg({msg:msg+(miss1.length?" Nicht gefunden (werden nur mit Namen eingetragen): "+miss1.join(", "):""),cancel:true,ok:"Übernehmen"}).then(function(ok){
        if(!ok||S.busy)return;S.busy=true;
        var nr0=Math.max.apply(null,[S.round].concat(S.draws.map(function(d){return d.round}))),done=[],nmA={};
        return prep.reduce(function(q,o){return q.then(function(){
          var sk=o.im.d[0][0],qd=sk.split("-");
          var emp=S.draws.filter(function(d){return d.old&&d.sk===sk&&!(d.draws||[]).length&&!d.results.length})[0];
          var inr=emp?emp.round:++nr0;
          return db.doc("draws/r"+inr).set({round:inr,numbers:o.iu,draws:o.idr,results:o.ires,at:Date.now(),deadline:new Date(+qd[0],+qd[1]-1,+qd[2],19,25).getTime(),sk:sk,old:true})
            .then(function(){if(!emp)nmA[inr]=o.im.name;done.push(o.im.name+(o.win.length?" (Bingo: "+o.win.join(", ")+")":""))});
        })},Promise.resolve())
          .then(function(){return db.doc("config/names").set({m:Object.assign({},S.names,nmA)})})
          .then(function(){render();return note("Übernommen: "+done.join("; ")+".")});
      }).catch(fail).then(function(){S.busy=false});
    }else if(a==="aoopen"){S.aoR=+b.dataset.r;S.aosel=[];S.aoDate="";render();
    }else if(a==="aoclose"){S.aoR=null;S.aosel=[];render();
    }else if(a==="aonum"){var an=+b.dataset.n,aj=S.aosel.indexOf(an);if(aj>-1)S.aosel.splice(aj,1);else if(S.aosel.length<DRAW)S.aosel.push(an);render();
    }else if(a==="aoadd"||a==="aodel"){
      if(!isAdmin())return;
      var ar=+b.dataset.r,ad0=rdoc(ar);if(!ad0)return;
      var save=function(l){var u=union(l);return db.doc("draws/r"+ar).set(Object.assign({},ad0,{draws:l,numbers:u,results:ad0.results.map(function(x){return Object.assign({},x,{hits:hits(x.numbers,u)})})}))};
      if(a==="aoadd"){
        if(S.aosel.length!==DRAW||!S.aoDate)return;
        var nl=(ad0.draws||[]).concat([{date:S.aoDate,numbers:S.aosel.slice().sort(function(x,y){return x-y})}]);
        save(nl).then(function(){S.aosel=[];S.aoDate="";render()}).catch(fail);
      }else{
        var di2=+b.dataset.i,dx=(ad0.draws||[])[di2];if(!dx)return;
        dlg({msg:"Ziehung vom "+fdate(dx.date)+" aus "+rname(ar)+" löschen?",cancel:true,ok:"Löschen"}).then(function(ok){if(!ok)return;return save(ad0.draws.filter(function(_,q){return q!==di2}))}).catch(fail);
      }
    }else if(a==="newcancel"){
      S.newOpen=false;render();
    }else if(a==="newround"){
      if(S.busy)return;
      var go=S.active?dlg({msg:rname(S.round)+" wird archiviert und eine neue Runde gestartet. Fortfahren?",cancel:true,ok:"Runde starten"}):Promise.resolve(true);
      go.then(function(ok){
      if(!ok||S.busy)return;S.busy=true;
      var nn2=(S.nrTxt||"").trim();
      var sitn=allP().filter(function(p){return joined(p.id)&&tipOf(p.id).sitnext}).map(function(p){return{id:p.id,n:tipOf(p.id).numbers.slice()}});
      var carry=allP().map(function(p){var t0=tipOf(p.id);if(!joined(p.id)&&sitting(t0))return null;if(joined(p.id)&&t0.sitnext)return null;var n=joined(p.id)?t0.numbers:oldNums(p.id);return n&&n.length===PICK?{id:p.id,n:n.slice()}:null}).filter(Boolean);
      var nr=Math.max.apply(null,[S.round].concat(S.draws.map(function(d){return d.round})))+1,res=allP().filter(function(p){return joined(p.id)}).map(function(p){var q=tipOf(p.id).numbers;return{id:p.id,name:p.name,numbers:q,hits:hits(q,S.drawn)}});
      var pre=(S.active&&(S.drawn.length||res.length))?db.doc("draws/r"+S.round).set({round:S.round,numbers:S.drawn,draws:S.rdraws,results:res,at:Date.now(),deadline:S.deadline,e:potE(S.round)}):Promise.resolve();
      return pre.then(function(){return saveRound({n:nr,active:true,ended:false,deadline:(S.nrDate?new Date(S.nrDate).getTime():nextSunday19()),draws:[],e:potE()})}).then(function(){
        return carry.reduce(function(q,c){return q.then(function(){return db.doc("tips/"+c.id).set({numbers:c.n,round:nr,prev:c.n})})},Promise.resolve())
          .then(function(){return sitn.reduce(function(q,c){return q.then(function(){return db.doc("tips/"+c.id).set({numbers:c.n,round:0,prev:c.n,out:nr,sitout:true})})},Promise.resolve())})
          .then(function(){return db.reload()});
      }).then(function(){S.rnTxt=null;S.nrTxt="";S.newOpen=false;if(nn2)return setNames(nr,nn2)}).catch(fail).then(function(){S.busy=false});
      });
    }else if(a==="reactivate"){
      if(S.busy)return;
      var rr=+b.dataset.r,d=rdoc(rr);if(!d)return;
      var curRes=allP().filter(function(p){return joined(p.id)}).map(function(p){var q=tipOf(p.id).numbers;return{id:p.id,name:p.name,numbers:q,hits:hits(q,S.drawn)}});
      var curHas=S.active&&(S.rdraws.length||curRes.length);
      var msg=rname(rr)+" wieder zur aktuellen Runde machen? "+(!S.active?"":curHas?rname(S.round)+" wird dafür archiviert.":rname(S.round)+" ist noch leer (keine Tipps, keine Ziehungen) und wird verworfen.");
      dlg({msg:msg,cancel:true,ok:"Wieder aktivieren"}).then(function(ok){
        if(!ok||S.busy)return;S.busy=true;
        var cr=S.round,jobs=[];
        if(curHas)jobs.push(function(){return db.doc("draws/r"+cr).set({round:cr,numbers:S.drawn,draws:S.rdraws,results:curRes,at:Date.now(),deadline:S.deadline,e:potE(cr)})});
        else if(S.active&&cr!==rr&&S.names[cr]!=null)jobs.push(function(){var m=Object.assign({},S.names);delete m[cr];return db.doc("config/names").set({m:m})});
        // Tipps der Runde wiederherstellen
        d.results.forEach(function(x){
          var pid=x.id;
          if(!pid){var pm=allP().filter(function(p){return x.name&&p.name.trim().toLowerCase()===x.name.trim().toLowerCase()})[0];pid=pm?pm.id:null}
          if(!pid||!allP().some(function(p){return p.id===pid}))return;
          var t=tipOf(pid),prev=(t&&t.round!==rr&&okN(t.numbers))?t.numbers:((t&&t.prev)||[]);
          jobs.push(function(){return db.doc("tips/"+pid).set({numbers:x.numbers,round:rr,prev:prev})});
        });
        var fd=(d.draws||[]).map(function(x){return x.date}).filter(Boolean).sort()[0],dl=d.deadline||(fd?(function(q){return new Date(+q[0],+q[1]-1,+q[2],19,25).getTime()})(fd.split("-")):(d.at||null)),dr=d.draws&&d.draws.length?d.draws:(d.numbers&&d.numbers.length?[{date:null,numbers:d.numbers}]:[]);
        jobs.push(function(){return db.doc("config/round").set(Object.assign({n:rr,deadline:dl,draws:dr,active:true,ended:false},d.e>0?{e:d.e}:{}))});
        jobs.push(function(){return db.doc("draws/r"+rr).delete()});
        return jobs.reduce(function(q,f){return q.then(f)},Promise.resolve()).then(function(){S.view=null;S.editRound=null;render();return note(rname(rr)+" ist wieder die aktuelle Runde."+(dl&&dl<Date.now()?" Die Tippabgabe ist gesperrt, weil die Frist abgelaufen ist. Wenn noch getippt werden soll, stell unter „Bearbeiten“ eine neue Frist ein.":""))});
      }).catch(fail).then(function(){S.busy=false});
    }else if(a==="editround"){
      var er0=+b.dataset.r;S.editRound=S.editRound===er0?null:er0;S.redit=null;S.aedit=null;S.asel=[];S.erTxt=rname(er0);S.dlTxt=S.deadline?toInput(S.deadline):"";render();try{window.scrollTo(0,0)}catch(x){}
    }else if(a==="saveedit"){
      var er1=S.editRound,nm1=(S.erTxt||"").trim(),jobs=[];
      if(er1==null)return;
      if(nm1)jobs.push(setNames(er1,nm1));
      if(er1===S.round&&S.dlTxt){var dv=new Date(S.dlTxt).getTime();if(!isNaN(dv))jobs.push(saveRound({deadline:dv}))}
      jobs.reduce(function(p,j){return p.then(function(){return j})},Promise.resolve()).then(function(){S.editRound=null;render()}).catch(fail);
    }else if(a==="endround"){
      dlg({msg:rname(S.round)+" beenden? Die Runde bleibt mit allen Zahlen und Ziehungen sichtbar, es sind aber keine Eintragungen mehr möglich. Du kannst sie jederzeit wieder starten.",cancel:true,ok:"Beenden"}).then(function(ok){
        if(!ok)return;
        S.ended=true;render();return saveRound({ended:true});
      }).catch(fail);
    }else if(a==="restartround"){
      dlg({msg:rname(S.round)+" wieder starten? Tipps und Ziehungen sind dann wieder möglich (vorbehaltlich der eingestellten Frist für die Tippabgabe).",cancel:true,ok:"Wieder starten"}).then(function(ok){
        if(!ok)return;
        S.ended=false;render();return saveRound({ended:false});
      }).catch(fail);
    }else if(a==="delcurrent"){
      var cr=S.round;
      dlg({msg:rname(cr)+" wirklich löschen? Ziehungen und Teilnahmen gehen verloren. Danach läuft keine Runde, bis du eine neue startest.",cancel:true,ok:"Löschen"}).then(function(ok){
        if(!ok)return;S.editRound=null;
        var m=Object.assign({},S.names);delete m[cr];
        var ids=Object.keys(S.tips).filter(function(id){return S.tips[id]&&S.tips[id].round===cr});
        return saveRound({active:false,ended:false,deadline:null,draws:[]}).then(function(){
          S.view=null;
          var jobs=[function(){return db.doc("config/names").set({m:m})},function(){return db.doc("draws/r"+cr).delete()}].concat(ids.map(function(id){return function(){return db.doc("tips/"+id).update({round:0})}}));
          return jobs.reduce(function(p,f){return p.then(function(){return f().catch(function(){})})},Promise.resolve());
        });
      }).catch(fail);
    }else if(a==="rnround"){
      var r=+b.dataset.r;
      dlg({msg:"Neuer Name für diese Runde:",input:true,def:rname(r),cancel:true,ok:"Speichern"}).then(function(x){if(x&&x.trim())return setNames(r,x.trim())}).catch(fail);
    }else if(a==="delround"){
      var r2=+b.dataset.r;
      dlg({msg:rname(r2)+" samt Ergebnis wirklich löschen?",cancel:true,ok:"Löschen"}).then(function(ok){
        if(!ok)return;S.editRound=null;
        if(S.view===r2)S.view=null;
        var m=Object.assign({},S.names);delete m[r2];
        return db.doc("draws/r"+r2).delete().then(function(){return db.doc("config/names").set({m:m})});
      }).catch(fail);
    }else if(a==="choose"){
      if(locked())return;
      S.choosing=true;render()
    }else if(a==="picknew"){S.choosing=false;S.picking=true;S.sel=[];render()
    }else if(a==="joinold"){
      var oj=oldNums(me);if(!me||!oj||oj.length!==PICK||locked())return;
      db.doc("tips/"+me).set({numbers:oj.slice().sort(function(x,y){return x-y}),round:S.round,prev:oj}).then(function(){render()}).catch(fail);
    }else if(a==="pickold"){var o1=oldNums(me);S.choosing=false;S.picking=true;S.sel=o1?o1.slice():[];render()
    }else if(a==="pickcur"){var tc=tipOf(me);S.choosing=false;S.picking=true;S.sel=tc?tc.numbers.slice():[];render()
    }else if(a==="cancel"){S.choosing=false;S.picking=false;S.sel=[];render()}
    else if(a==="rnd"){
      if(locked())return;
      var pool=[];for(var q=1;q<=MAX;q++)pool.push(q);
      for(var z=pool.length-1;z>0;z--){var w=Math.floor(Math.random()*(z+1)),tmp=pool[z];pool[z]=pool[w];pool[w]=tmp}
      S.sel=pool.slice(0,PICK).sort(function(x,y){return x-y});render(true);
    }
    else if(a==="num"){
      var k=+b.dataset.n,i=S.sel.indexOf(k);
      if(i>-1)S.sel.splice(i,1);else if(S.sel.length<PICK)S.sel.push(k);
      render();
    }else if(a==="save"){
      if(!me||S.sel.length!==PICK||locked())return;
      db.doc("tips/"+me).set({numbers:S.sel.slice().sort(function(x,y){return x-y}),round:S.round,prev:oldNums(me)||[]}).then(function(){S.picking=false;S.sel=[];render()}).catch(fail);
    }else if(a==="clearmine"){
      if(!me||locked())return;
      dlg({msg:"Aussetzen? Deine Zahlen werden gelöscht und du spielst nicht mehr mit – auch in den folgenden Runden, bis du wieder Zahlen abgibst oder deine alten Zahlen nimmst. Deine Zahlen bleiben als „alte Zahlen“ gespeichert.",cancel:true,ok:"Aussetzen"}).then(function(ok){
        if(!ok||locked())return;
        S.picking=false;S.sel=[];
        var on=oldNums(me);
        return on?db.doc("tips/"+me).set({numbers:on,round:0,prev:on,out:S.round,sitout:true}):db.doc("tips/"+me).delete();
      }).catch(fail);
    }
  });

  // Nach unten ziehen zum Aktualisieren
  (function(){
    var el=document.getElementById("ptr"),ic=el.querySelector(".ic"),tx=el.querySelector(".tx"),y0=null,dy=0,busy=false,TH=80;
    function show(d){var p=Math.min(d,TH*1.4);el.style.opacity=d>8?1:0;el.style.transform="translate(-50%,"+(p-60)+"px)";var go=d>=TH;el.classList.toggle("go",go);tx.textContent=go?"Loslassen zum Aktualisieren":"Zum Aktualisieren ziehen"}
    function reset(){el.style.transform="translate(-50%,-70px)";el.style.opacity=0;el.classList.remove("go")}
    document.addEventListener("touchstart",function(e){if(busy||document.getElementById("dlgW")||e.touches.length!==1||window.scrollY>0||(e.target&&/^(INPUT|SELECT|TEXTAREA|LABEL)$/.test(e.target.tagName))||typing()){y0=null;return}y0=e.touches[0].clientY;dy=0},{passive:true});
    document.addEventListener("touchmove",function(e){if(y0==null)return;if(window.scrollY>0){y0=null;reset();return}dy=(e.touches[0].clientY-y0)*0.6;if(dy>0)show(dy);else reset()},{passive:true});
    document.addEventListener("touchend",function(){if(y0==null)return;y0=null;
      if(dy>=TH){busy=true;el.classList.remove("go");el.classList.add("load");ic.textContent="↻";tx.textContent="Aktualisiere …";el.style.transform="translate(-50%,10px)";
        try{sessionStorage.setItem("view",JSON.stringify({tab:S.tab,ptab:S.ptab,t:Date.now()}))}catch(e){}
        setTimeout(function(){location.reload()},250);
      }else reset();dy=0});
  })();
  render();
  makeDb().then(function(d){
    db=d;
    ping();
    setInterval(function(){if(!document.hidden)ping()},5000);
    setTimeout(function(){importLotto(false)},3000);
    setTimeout(autoDraw,5000);setInterval(autoDraw,60000);
    setTimeout(loadSources,1500);setInterval(function(){if(!document.hidden)loadSources()},10*60000);
    loadOnline();setInterval(function(){if(!document.hidden&&S.sess)loadOnline()},3000);
    setInterval(function(){if(!document.hidden)importLotto(false)},30*60000);
    setInterval(function(){if(isAdmin()&&!document.hidden&&(S.tab==="spieler")){loadOnline();loadPw();loadPushList()}},10000);
    setTimeout(loadPushList,1200); // schon beim Start laden, nicht erst beim Öffnen der Spielerliste
    document.addEventListener("visibilitychange",function(){if(document.hidden)pingOff();else{ping();if(isAdmin())loadOnline()}});
    window.addEventListener("pagehide",pingOff);
    window.addEventListener("pageshow",function(e){if(e.persisted)ping()});
    db.collection("players").orderBy("created").onSnapshot(function(s){S.players=s.docs.map(function(d){return Object.assign({id:d.id},d.data())});S.loaded=true;render()});
    db.collection("tips").onSnapshot(function(s){var m={};s.docs.forEach(function(d){m[d.id]=d.data()});S.tips=m;S.tipsLoaded=true;render()});
    db.collection("draws").onSnapshot(function(s){S.draws=s.docs.map(function(d){return d.data()}).filter(function(d){return d&&d.results});S.drawsLoaded=true;render()});
    db.doc("config/round").onSnapshot(function(s){var o=s.exists?s.data():{};S.roundLoaded=true;S.round=o.n||1;S.active=o.active!==false;S.ended=o.ended===true;S.deadline=o.deadline||null;S.rE=o.e>0?o.e:null;S.rdraws=o.draws||(o.drawn&&o.drawn.length?[{date:null,numbers:o.drawn}]:[]);S.drawn=union(S.rdraws);render()});
    db.doc("config/admin").onSnapshot(function(s){var o=s.exists?s.data():{};if(o.name){ADMINP.name=o.name;ADMIN=o.name.trim().toLowerCase()}if(o.ph)HASH=o.ph;ADMINP.paypal=o.paypal||"";ADMINP.ppmail=o.ppmail||"";render()});
    db.doc("config/pot").onSnapshot(function(s){S.pot=(s.exists&&s.data())||{};render()});
    db.doc("config/potrel").onSnapshot(function(s){S.rel=(s.exists&&s.data().m)||{};render()});
    db.doc("config/plan").onSnapshot(function(s){S.plan=(s.exists&&s.data().m)||{};render()});
    db.doc("config/paid").onSnapshot(function(s){S.paid=(s.exists&&s.data().m)||{};render()});
    db.doc("config/names").onSnapshot(function(s){S.names=(s.exists&&s.data().m)||{};S.namesLoaded=true;render()});
    render();
  }).catch(function(e){db=null;dbErr=(e&&e.message)||String(e);render()});
  try{if("serviceWorker" in navigator)navigator.serviceWorker.register("sw.js").catch(function(){});pushRefresh()}catch(e){}
})();
</script>
</body>
</html>
