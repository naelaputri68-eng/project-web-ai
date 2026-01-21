<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

/* ================= VISIT COUNTER ================= */
$counterDir  = __DIR__ . "/data";
$counterFile = $counterDir . "/visit.txt";
if (!is_dir($counterDir)) mkdir($counterDir, 0755, true);
if (!file_exists($counterFile)) file_put_contents($counterFile, "0");
$count = (int)file_get_contents($counterFile);
file_put_contents($counterFile, $count + 1);
/* ================================================= */
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>mymyohmy</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" href="/assets/epic.css">

<style>
body{
  margin:0;
  background:#0b0b0d;
  color:#fff;
  font-family:Arial,system-ui;
  display:flex;
  justify-content:center;
  align-items:center;
  min-height:100vh;
}
.box{
  width:360px;
  background:#151518;
  padding:26px;
  border-radius:18px;
  text-align:center;
  box-shadow:0 0 40px rgba(0,255,150,.05);
}
h1{margin:0;color:#00ff9c}
.tag{color:#888;font-size:13px;margin:6px 0 14px}
input,button{
  width:100%;
  padding:12px;
  border-radius:12px;
  border:none;
  margin-top:14px;
}
input{background:#1f1f24;color:#fff}
button{
  background:#00ff9c;
  color:#000;
  font-weight:bold;
  cursor:pointer;
}
button:disabled{
  opacity:.6;
  cursor:not-allowed;
}
.error{color:#ff6b6b;margin-top:12px}
.result a{
  display:block;
  margin-top:16px;
  background:#00c853;
  padding:12px;
  border-radius:12px;
  text-decoration:none;
  color:#000;
  font-weight:bold;
}

/* MENU */
.menu-btn{
  position:fixed;
  top:18px;
  right:18px;
  background:#1f1f24;
  padding:10px 14px;
  border-radius:12px;
  font-size:22px;
  cursor:pointer;
}
.menu-overlay{
  position:fixed;
  inset:0;
  background:rgba(0,0,0,.5);
  opacity:0;
  pointer-events:none;
  transition:.3s;
}
.menu-overlay.active{
  opacity:1;
  pointer-events:auto;
}
.menu-drawer{
  position:fixed;
  top:0;
  right:-280px;
  width:260px;
  height:100%;
  background:#111114;
  padding:20px;
  transition:.35s;
  display:flex;
  flex-direction:column;
}
.menu-drawer.active{right:0}
.menu-drawer a{
  margin-top:14px;
  padding:12px;
  background:#1b1b20;
  border-radius:10px;
  text-decoration:none;
  color:#fff;
}
.menu-footer{
  margin-top:auto;
  font-size:12px;
  color:#777;
  text-align:center;
}
.menu-footer a{
  color:#00ff9c;
  text-decoration:none;
  display:block;
  margin-top:6px;
}
</style>
</head>
<body>

<!-- MENU -->
<div class="menu-btn" onclick="openMenu()">☰</div>
<div class="menu-overlay" id="overlay" onclick="closeMenu()"></div>
<div class="menu-drawer" id="drawer">
  <a href="/">🏠 Home</a>
  <a href="/blog">📝 Blog</a>
  <a href="/game">🎮 Game</a>
  <div class="menu-footer">
    Follow me:
    <a href="https://instagram.com/d.syahlan" target="_blank">📸 Instagram</a>
    <a href="https://youtube.com/@FEMBOYmlbb" target="_blank">▶️ YouTube</a>
  </div>
</div>

<!-- MAIN -->
<div class="box">
  <h1>mymyohmy</h1>
  <div class="tag">simple downloader + free games hub</div>

  <input id="urlInput" placeholder="Paste link TikTok / Instagram / X / YouTube">
  <button id="processBtn">Process</button>

  <div id="errorBox" class="error" style="display:none"></div>
  <div id="resultBox" class="result"></div>

  <!-- EPIC FREE GAME -->
  <div class="epic-box" id="epicBox">
    <div class="epic-title">🎮 Free Game — Epic Games</div>
    <div class="epic-game" id="epicGame">Loading...</div>
    <a id="epicLink" class="epic-btn" target="_blank">Klaim Sekarang</a>
  </div>
</div>

<script src="/assets/epic.js"></script>
<script>
const drawer=document.getElementById('drawer');
const overlay=document.getElementById('overlay');
function openMenu(){
  drawer.classList.add('active');
  overlay.classList.add('active');
}
function closeMenu(){
  drawer.classList.remove('active');
  overlay.classList.remove('active');
}

/* ================= DOWNLOADER ================= */
const btn = document.getElementById('processBtn');
const input = document.getElementById('urlInput');
const errorBox = document.getElementById('errorBox');
const resultBox = document.getElementById('resultBox');

btn.onclick = async () => {
  errorBox.style.display = 'none';
  resultBox.innerHTML = '';

  const url = input.value.trim();
  if(!url){
    errorBox.innerText = 'Link kosong';
    errorBox.style.display = 'block';
    return;
  }

  btn.disabled = true;
  btn.innerText = 'Processing...';

  try{
    const res = await fetch('/api/process.php', {
      method:'POST',
      headers:{'Content-Type':'application/x-www-form-urlencoded'},
      body:'url=' + encodeURIComponent(url)
    });

    const data = await res.json();

    if(!data.success){
      throw data.message || 'Gagal memproses link';
    }

    // Auto judul (AMAN)
    if(data.title){
      document.title = data.title + ' • mymyohmy';
    }

    resultBox.innerHTML = `
      <a href="${data.download}" target="_blank">
        ⬇ Download Media
      </a>
    `;
  }catch(e){
    errorBox.innerText = e;
    errorBox.style.display = 'block';
  }

  btn.disabled = false;
  btn.innerText = 'Process';
};
</script>

</body>
</html>
