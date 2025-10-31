//Highscores.js - LBDigitalWorks
(() => {
  const API  = (window.HS_CFG && window.HS_CFG.api)  || '/api/highscores.php';
  const BASE = (window.HS_CFG && window.HS_CFG.base) || '/';

  const SKILLS = [
    {key:'total',label:'Total',col:'overall_xp',showTotal:true},
    {key:'agility',label:'Agility',col:'agility_xp'},
    {key:'attack',label:'Attack',col:'attack_xp'},
    {key:'construction',label:'Construction',col:'construction_xp'},
    {key:'cooking',label:'Cooking',col:'cooking_xp'},
    {key:'crafting',label:'Crafting',col:'crafting_xp'},
    {key:'defence',label:'Defence',col:'defence_xp'},
    {key:'farming',label:'Farming',col:'farming_xp'},
    {key:'firemaking',label:'Firemaking',col:'firemaking_xp'},
    {key:'fishing',label:'Fishing',col:'fishing_xp'},
    {key:'fletching',label:'Fletching',col:'fletching_xp'},
    {key:'herblore',label:'Herblore',col:'herblore_xp'},
    {key:'hitpoints',label:'Hitpoints',col:'hitpoints_xp'},
    {key:'hunter',label:'Hunter',col:'hunter_xp'},
    {key:'magic',label:'Magic',col:'magic_xp'},
    {key:'mining',label:'Mining',col:'mining_xp'},
    {key:'prayer',label:'Prayer',col:'prayer_xp'},
    {key:'ranged',label:'Ranged',col:'ranged_xp'},
    {key:'runecrafting',label:'Runecrafting',col:'runecrafting_xp'},
    {key:'slayer',label:'Slayer',col:'slayer_xp'},
    {key:'smithing',label:'Smithing',col:'smithing_xp'},
    {key:'strength',label:'Strength',col:'strength_xp'},
    {key:'thieving',label:'Thieving',col:'thieving_xp'},
    {key:'woodcutting',label:'Woodcutting',col:'woodcutting_xp'},
  ];

  const qsIn = new URLSearchParams(location.search);
  const paramSkill = qsIn.get('skill');
  const paramMode  = qsIn.get('mode');
  const paramDir   = qsIn.get('dir');
  const paramPage  = parseInt(qsIn.get('page')||'1',10);

  const MANIFEST_URL = `${BASE}assets/data/hs_manifest.json`;
  let ICONS = { skills:{}, ranks:{} };

  async function loadManifest(){
    try {
      const r = await fetch(MANIFEST_URL, { cache:'no-store' });
      if (r.ok) {
        const j = await r.json();
        ICONS.skills = j.skills || {};
        ICONS.ranks  = j.ranks  || {};
      }
    } catch {}
  }

  const listEl  = document.getElementById('hsSkills');

  // Validate URL to prevent javascript: and data: URI XSS
  function isValidUrl(url) {
    if (!url) return false;
    try {
      const parsed = new URL(url, window.location.origin);
      return parsed.protocol === 'http:' || parsed.protocol === 'https:';
    } catch {
      return false;
    }
  }

  function iconDot(k){
    const url = ICONS.skills?.[k];
    if (url && isValidUrl(url)) return `<span class="sk-ico"><img src="${escapeHtml(url)}" alt=""></span>`;
    return `<span class="sk-ico"></span>`;
  }
  function buildSidebar(activeKey){
    listEl.innerHTML = SKILLS.map((s)=>`
      <li class="hs-skill ${s.key===activeKey?'is-active':''}" data-key="${s.key}">
        ${iconDot(s.key)} <span>${s.label}</span>
      </li>
    `).join('');
  }

  // XP → level
  const XP_TABLE = (() => {
    const t=[0]; let pts=0;
    for(let lvl=1; lvl<=99; lvl++){
      pts += Math.floor(lvl + 300*Math.pow(2, lvl/7));
      t[lvl] = Math.floor(pts/4);
    }
    return t;
  })();
  function levelFromXp(xp){
    if (xp >= XP_TABLE[99]) return 99;
    for (let i=1;i<=99;i++){ if (xp < XP_TABLE[i]) return i-1; }
    return 99;
  }
  const fmt = n => Number(n).toLocaleString();

  // HTML sanitization to prevent XSS attacks
  function escapeHtml(str) {
    if (str == null) return '';
    const div = document.createElement('div');
    div.textContent = String(str);
    return div.innerHTML;
  }

  // Minimal rank map (you can expand/colour later from manifest/meta)
  const RANKS = {
    0:{n:'PLAYER',c:'#aaa'},
    14:{n:'HELPER',c:'#7bdcff'},
    15:{n:'MODERATOR',c:'#2ec4a6'},
    16:{n:'ADMIN',c:'#f59e0b'},
    18:{n:'MANAGER',c:'#f5b7ff'},
    19:{n:'OWNER',c:'#f5ff0f'},
    22:{n:'IRONMAN',c:'#e84'},
    23:{n:'ULTIMATE IRON',c:'#f86'},
    24:{n:'HARDCORE IRON',c:'#f33'},
    27:{n:'GROUP IRON',c:'#6cf'},
  };
  const badge = id => {
    const r = RANKS[id] || {n:'Unknown',c:'#888'};
    const iconUrl = ICONS.ranks?.[id];
    const icon = (iconUrl && isValidUrl(iconUrl)) ? `<img src="${escapeHtml(iconUrl)}" alt="" class="rank-ico">` : '';
    return `<span class="rank-badge" style="--rank:${escapeHtml(r.c)}">${icon}${escapeHtml(r.n.replaceAll('_',' '))}</span>`;
  };

  const titleEl=document.getElementById('hsTitle');
  const headEl=document.getElementById('hsHead');
  const bodyEl=document.getElementById('hsBody');
  const infoEl=document.getElementById('hsInfo');
  const prevEl=document.getElementById('hsPrev');
  const nextEl=document.getElementById('hsNext');
  const selMode=document.getElementById('hsMode');
  const selDir=document.getElementById('hsDir');
  const inputSearch=document.getElementById('hsSearch');
  const btnGo=document.getElementById('hsGo');

  let page=Math.max(1, paramPage||1),limit=25;
  let current=SKILLS.find(s=>s.key===paramSkill) || SKILLS[0];

  function renderHead(){
    if (current.key==='total'){
      titleEl.textContent='Total level';
      headEl.innerHTML=`<th>#</th><th>Username</th><th>Rank</th><th>Mode</th><th>Total lvl</th><th>Overall XP</th>`;
    } else {
      titleEl.textContent=current.label;
      headEl.innerHTML=`<th>#</th><th>Username</th><th>Rank</th><th>Mode</th><th>Level</th><th>XP</th>`;
    }
  }

  function userLink(name){
    const u = encodeURIComponent(name);
    return `${BASE}pages/player.php?u=${u}`;
  }

  function rowHtml(row, idx){
    const rankNo=(page-1)*limit+idx+1;
    const uname = `<a class="hs-link" href="${userLink(row.username)}">${escapeHtml(row.username)}</a>`;
    const mode = escapeHtml(row.mode);
    if (current.key==='total'){
      return `<tr>
        <td>${rankNo}</td>
        <td>${uname}</td>
        <td>${badge(row.rights)}</td>
        <td>${mode}</td>
        <td>${row.total_level}</td>
        <td>${fmt(row.overall_xp)}</td>
      </tr>`;
    } else {
      const xp=row[current.col]||0;
      const lvl=levelFromXp(xp);
      return `<tr>
        <td>${rankNo}</td>
        <td>${uname}</td>
        <td>${badge(row.rights)}</td>
        <td>${mode}</td>
        <td>${lvl}</td>
        <td>${fmt(xp)}</td>
      </tr>`;
    }
  }

  function syncUrl(){
    const q = new URLSearchParams();
    q.set('skill', current.key);
    if (selMode.value) q.set('mode', selMode.value);
    if (selDir.value !== 'desc') q.set('dir', selDir.value);
    if (page>1) q.set('page', String(page));
    history.replaceState(null, '', `?${q.toString()}`);
  }

  async function load(){
    bodyEl.innerHTML=`<tr><td colspan="6" class="muted">Loading…</td></tr>`;
    syncUrl();

    const qs=new URLSearchParams({page,limit,sort:current.col,dir:selDir.value});
    if(selMode.value)qs.set('mode',selMode.value);

    const res=await fetch(`${API}?${qs.toString()}`);
    const data=await res.json();
    if(!data.ok){
      bodyEl.innerHTML=`<tr><td colspan="6" class="muted">${escapeHtml(data.error)||'Failed to load'}</td></tr>`;
      return;
    }
    bodyEl.innerHTML=data.rows.map((r,i)=>rowHtml(r,i)).join('')||`<tr><td colspan="6" class="muted">No results.</td></tr>`;
    const pages=Math.max(1,Math.ceil(data.total/limit));
    infoEl.textContent=`Page ${page}/${pages} • ${data.total}`;
    prevEl.disabled=page<=1; nextEl.disabled=page>=pages;
  }

  prevEl.onclick=()=>{if(page>1){page--;load();}};
  nextEl.onclick=()=>{page++;load();};
  selMode.onchange=()=>{page=1;load();};
  selDir.onchange=()=>{page=1;load();};

  listEl.addEventListener('click', e=>{
    const li=e.target.closest('.hs-skill');
    if(!li)return;
    const s=SKILLS.find(x=>x.key===li.dataset.key);
    if(!s)return;
    [...listEl.children].forEach(el=>el.classList.remove('is-active'));
    li.classList.add('is-active');
    current=s;page=1;renderHead();load();
  });

  // Search: enter/Go → player page
  function goSearch(){
    const v = (inputSearch?.value||'').trim();
    if (!v) return;
    location.href = userLink(v);
  }
  inputSearch?.addEventListener('keydown', e => { if (e.key==='Enter') goSearch(); });
  btnGo?.addEventListener('click', goSearch);

  (async function init(){
    await loadManifest();
    buildSidebar(current.key);
    if (paramMode) selMode.value = String(paramMode);
    if (paramDir)  selDir.value  = String(paramDir);
    renderHead();
    load();
  })();
})();
