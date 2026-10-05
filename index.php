<?php
declare(strict_types=1);

// Lightweight PHP backend proxy for the free Al Quran Cloud API.
if (isset($_GET['api'])) {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    $api = (string) $_GET['api'];
    $url = $api === 'surahs'
        ? 'https://api.alquran.cloud/v1/surah'
        : (preg_match('/^surah\/([1-9]|[1-9][0-9]|1[0-1][0-9]|11[0-4])$/', $api, $m)
            ? 'https://api.alquran.cloud/v1/surah/' . $m[1] . '/ar.alafasy'
            : '');
    if (!$url) { http_response_code(400); echo json_encode(['error'=>'طلب غير صالح']); exit; }
    $context = stream_context_create(['http'=>['timeout'=>12,'ignore_errors'=>true,'header'=>"User-Agent: QuranLight/1.0\r\n"]]);
    $result = @file_get_contents($url, false, $context);
    if ($result === false) { http_response_code(503); echo json_encode(['error'=>'تعذر الاتصال بالخدمة حالياً']); exit; }
    echo $result; exit;
}
?><!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>نور القرآن</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Tajawal:wght@400;500;700&display=swap');
:root{--bg:#f5f7f8;--surface:#fff;--text:#17242b;--muted:#6e7c82;--primary:#009e91;--primary2:#087f75;--gold:#d3a84e;--line:#e8eeee;--shadow:0 8px 25px #153b4212}
*{box-sizing:border-box}body{margin:0;background:var(--bg);color:var(--text);font-family:"Tajawal","Tahoma",Arial,sans-serif;transition:.25s;color-scheme:light}
body.dark{--bg:#101b1d;--surface:#172629;--text:#eef8f6;--muted:#a9bfbd;--line:#284043;--shadow:0 8px 24px #0005;color-scheme:dark}
.wrap{max-width:1180px;margin:auto;padding:24px 20px 55px}.hero{text-align:center;padding:24px 0 26px}.mark{width:88px;height:88px;border-radius:50%;margin:auto auto 15px;display:grid;place-items:center;font-size:48px;background:linear-gradient(145deg,#f6df9b,#bc8731);box-shadow:0 5px 18px #9a722444;border:4px solid var(--surface)}h1{font-size:30px;margin:0 0 7px;color:var(--primary2)}.subtitle{margin:0;color:var(--muted);font-size:14px}.toolbar{display:flex;gap:10px;align-items:center;margin:0 0 25px}.search{flex:1;padding:14px 17px;border:1px solid var(--line);border-radius:12px;background:var(--surface);color:var(--text);font-size:15px;outline:none;box-shadow:var(--shadow)}.search:focus{border-color:var(--primary)}button{border:0;border-radius:10px;padding:12px 17px;color:white;background:var(--primary);font:inherit;cursor:pointer;transition:.2s}button:hover{transform:translateY(-2px);filter:brightness(1.05)}.theme{background:var(--text);color:var(--bg);white-space:nowrap}.grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}.card{background:var(--surface);border:1px solid var(--line);border-radius:14px;padding:21px;box-shadow:var(--shadow);animation:up .35s both}.card h2{margin:0 0 14px;font-size:18px}.card h2 span{font-weight:normal;color:var(--muted);font-size:14px}.meta{color:var(--muted);font-size:14px;margin-bottom:19px}.actions{display:flex;gap:7px}.actions button{font-size:13px;padding:10px 12px}.play{background:#43ad50}.empty,.loading{text-align:center;color:var(--muted);padding:40px;grid-column:1/-1}.modal{position:fixed;inset:0;background:#061416aa;display:none;place-items:center;padding:18px;z-index:5}.modal.show{display:grid}.dialog{background:var(--surface);width:min(760px,100%);max-height:88vh;overflow:auto;border-radius:18px;padding:23px;box-shadow:0 20px 70px #0006}.dialog-head{display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid var(--line);padding-bottom:14px;margin-bottom:15px}.dialog h2{margin:0}.close{background:transparent;color:var(--text);font-size:22px;padding:2px 8px}.ayah{font-size:21px;line-height:2.25;padding:14px 5px;border-bottom:1px solid var(--line)}.num{color:var(--primary);font-size:13px;margin-right:7px}.notice{font-size:13px;color:var(--muted);text-align:center;margin-top:24px}@keyframes up{from{opacity:0;transform:translateY(9px)}to{opacity:1;transform:none}}@media(max-width:800px){.grid{grid-template-columns:repeat(2,1fr)}}@media(max-width:550px){.wrap{padding:14px 12px 35px}.toolbar{align-items:stretch;flex-direction:column}.theme{width:100%}.grid{grid-template-columns:1fr}.hero{padding-top:18px}h1{font-size:25px}.actions button{flex:1}}
/* Reading view: one continuous Mushaf-like text block */
.dialog{width:min(850px,100%);max-height:92vh;padding:25px 28px;border-radius:20px}
.dialog h2{font-family:"Amiri",serif;font-size:26px}
.ayah{font-family:"Amiri","Traditional Arabic",serif;font-size:26px;line-height:2.25;text-align:justify;word-spacing:5px;padding:2px 3px;border:0}
.num{font-family:"Tajawal",sans-serif;font-size:15px;color:var(--primary);margin:0 4px}
</style></head><body>
<main class="wrap"><header class="hero"><div class="mark">☪</div><h1>نور القرآن</h1><p class="subtitle">تلاوة، تدبر، وطمأنينة في كل آية</p></header>
<section class="toolbar"><button class="theme" id="themeBtn">☾ الوضع الليلي</button><input id="search" class="search" type="search" placeholder="قلب على سورة..." autocomplete="off"></section>
<section id="grid" class="grid"><div class="loading">جاري تحميل السور...</div></section><p class="notice">المصدر: Al Quran Cloud API · موقع خفيف ومفتوح للجميع</p></main>
<div id="modal" class="modal"><div class="dialog"><div class="dialog-head"><h2 id="modalTitle"></h2><button class="close" id="close">×</button></div><div id="ayahs"></div></div></div>
<script>
const grid=document.querySelector('#grid'), search=document.querySelector('#search'), modal=document.querySelector('#modal'), ayahs=document.querySelector('#ayahs'), title=document.querySelector('#modalTitle');let surahs=[];
const esc=s=>String(s).replace(/[&<>"']/g,m=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[m]));
function render(list){grid.innerHTML=list.length?list.map((s,i)=>`<article class="card" style="animation-delay:${Math.min(i,12)*.025}s"><h2>${esc(s.name)} <span>(${esc(s.englishName)})</span></h2><div class="meta">عدد الآيات: ${s.numberOfAyahs} · ${s.revelationType==='Meccan'?'مكية':'مدنية'}</div><div class="actions"><button onclick="view(${s.number})">عرض السورة</button><button class="play" onclick="play(${s.number})">▶ استماع</button></div></article>`).join(''):'<div class="empty">ما لقيتش سورة بهاد الاسم</div>'}
async function load(){try{let r=await fetch('?api=surahs'),j=await r.json();surahs=j.data||[];render(surahs)}catch(e){grid.innerHTML='<div class="empty">وقع مشكل فالاتصال. عاود المحاولة من بعد.</div>'}}
search.oninput=()=>{let q=search.value.trim().toLowerCase();render(surahs.filter(s=>s.name.includes(q)||s.englishName.toLowerCase().includes(q)||String(s.number).includes(q)))};
async function view(n){modal.classList.add('show');ayahs.innerHTML='<div class="loading">جاري تحميل السورة كاملة...</div>';let s=surahs.find(x=>x.number===n);title.textContent=s.name;try{let r=await fetch('?api=surah/'+n),j=await r.json();ayahs.innerHTML='<div class="ayah">'+j.data.ayahs.map(a=>`${esc(a.text)} <span class="num">﴿${a.numberInSurah}﴾</span>`).join(' ')+'</div>'}catch(e){ayahs.innerHTML='<div class="empty">تعذر تحميل السورة</div>'}}
async function play(n){try{let r=await fetch('?api=surah/'+n),j=await r.json(),i=0;let next=()=>{if(i>=j.data.ayahs.length)return;let a=new Audio('https://cdn.islamic.network/quran/audio/128/ar.alafasy/'+j.data.ayahs[i++].number+'.mp3');a.onended=next;a.play()};next()}catch(e){view(n)}}
document.querySelector('#close').onclick=()=>modal.classList.remove('show');modal.onclick=e=>{if(e.target===modal)modal.classList.remove('show')};document.querySelector('#themeBtn').onclick=()=>{document.body.classList.toggle('dark');let d=document.body.classList.contains('dark');localStorage.theme=d?'dark':'light';document.querySelector('#themeBtn').textContent=d?'☀ الوضع النهاري':'☾ الوضع الليلي'};if(localStorage.theme==='dark')document.querySelector('#themeBtn').click();load();
</script></body></html>
