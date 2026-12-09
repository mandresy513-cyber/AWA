const U=JSON.parse(document.getElementById('unis')?.textContent||'[]'),$=s=>document.querySelector(s),dest=$('#dest'),uni=$('#uni'),fld=$('#fld');
function ff(){const x=U.find(y=>y.id==uni.value);fld.innerHTML=(x?x.fields.split(','):[]).map(f=>`<option>${f.trim()}</option>`).join('')}
function fu(){uni.innerHTML=U.filter(x=>x.country==dest.value).map(x=>`<option value="${x.id}">${x.name}</option>`).join('');ff()}
if(dest){dest.onchange=fu;uni.onchange=ff;fu()}
function tg(r){var c=document.querySelector('.herocard');if(c){c.style.display='';}document.getElementById('loginbox').style.display=r?'none':'';document.getElementById('regbox').style.display=r?'':'none';if(c)c.scrollIntoView({behavior:'smooth',block:'center'});}
function tgdest(){var d=document.getElementById('destcard');if(!d)return;var vis=d.style.display!=='none';d.style.display=vis?'none':'';if(vis)return;var c={};U.forEach(function(x){(c[x.country]=c[x.country]||[]).push(x.name);});var h='<h2>Nos destinations</h2>';Object.keys(c).sort().forEach(function(k){h+='<h3>'+esc(k)+'</h3><p>'+c[k].map(esc).join(' \u00b7 ')+'</p>';});d.innerHTML=h;}

const FT={pdf:'PDF',doc:'Word',docx:'Word',xls:'Excel',xlsx:'Excel',jpg:'Image',jpeg:'Image',png:'Image',webp:'Image',gif:'Image'};
const IC={clip:'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.57a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>',
file:'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M16 13H8"/><path d="M16 17H8"/></svg>',
img:'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>'};
const esc=x=>x.replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
document.querySelectorAll('input[type=file]').forEach(function(inp){
 inp.classList.add('filehide');
 const b=document.createElement('label');b.className='filebtn';b.innerHTML=IC.clip+'<span>Choisir un fichier</span>';
 inp.parentNode.insertBefore(b,inp);
 b.addEventListener('click',function(){inp.click();});
 inp.addEventListener('change',function(){const f=inp.files[0];if(!f)return;const e=(f.name.split('.').pop()||'').toLowerCase();const t=FT[e]||e.toUpperCase();const ic=(t==='Image')?IC.img:IC.file;let th='';if((f.type||'').indexOf('image/')===0)th='<img src="'+URL.createObjectURL(f)+'" alt="" style="width:34px;height:34px;object-fit:cover;border-radius:6px">';b.innerHTML=ic+th+'<span>'+esc(t+' \u2014 '+f.name)+'</span>';b.classList.add('has');});
});

document.querySelectorAll('.voirbtn').forEach(function(b){b.addEventListener('click',function(){const r=document.getElementById(b.dataset.c);if(!r)return;const v=r.style.display==='none';r.style.display=v?'':'none';b.textContent=v?'Masquer \u25B4':'Voir \u25BE';});});
/* Panneau flottant « Dossiers à fournir » : s'ouvre hors du contenu (comme le menu hamburger),
   ne pousse pas la page, se referme immédiatement (✕, Échap, clic dehors ou rebasculer). */
let dpEl=null,dpBtn=null,dpZones=[];
function dpClose(){
 if(!dpBtn&&!dpZones.length)return;
 dpZones.forEach(function(z){z.p.insertBefore(z.el,z.n);});
 dpZones=[];if(dpEl)dpEl.classList.remove('open');
 if(dpBtn)dpBtn.textContent=dpBtn.dataset.ob||'Choisir les dossiers';dpBtn=null;
}
function dpOpen(btn,nodes,title){
 dpClose();
 const zones=nodes&&nodes.length?nodes:[];
 if(!zones.length){btn.dataset.ob=btn.textContent;btn.textContent='Aucun dossier \u00e0 ajouter';setTimeout(function(){btn.textContent=btn.dataset.ob;},1500);return;}
 dpBtn=btn;dpBtn.dataset.ob=btn.textContent;
 dpEl=document.getElementById('docpanel');
 if(!dpEl){
  dpEl=document.createElement('div');dpEl.id='docpanel';
  dpEl.innerHTML='<div class=dph><b></b><button type=button class=dpx aria-label="Fermer">\u2715</button></div><div class=dpc></div><div class=drs title="Redimensionner"></div>';
  try{const pp=JSON.parse(localStorage.getItem('docpanel-pos')||'null');if(pp&&pp.x!=null){dpEl.style.left=Math.min(pp.x,Math.max(0,window.innerWidth-280))+'px';dpEl.style.top=Math.min(pp.y,Math.max(0,window.innerHeight-160))+'px';dpEl.style.right='auto';}}catch(_){}
  try{const ps=JSON.parse(localStorage.getItem('docpanel-size')||'null');if(ps&&ps.w){dpEl.style.width=Math.min(ps.w,window.innerWidth-16)+'px';dpEl.style.height=Math.min(ps.h,window.innerHeight-16)+'px';}}catch(_){}
  document.body.appendChild(dpEl);
  const hd=dpEl.querySelector('.dph');
  hd.addEventListener('mousedown',dpDown);
  hd.addEventListener('touchstart',dpDown,{passive:false});
  dpEl.querySelector('.dpx').addEventListener('click',dpClose);
  document.addEventListener('keydown',function(e){if(e.key==='Escape')dpClose();});
  document.addEventListener('click',function(e){if(dpEl&&dpEl.classList.contains('open')&&!dpEl.contains(e.target)&&!dpBtn.contains(e.target))dpClose();});
 }
 dpZones=Array.prototype.map.call(zones,function(el){return{el:el,p:el.parentNode,n:el.nextSibling};});
 const box=dpEl.querySelector('.dpc');box.innerHTML='';
 dpZones.forEach(function(z){box.appendChild(z.el);});
 dpEl.querySelector('.dph b').textContent=title;
 try{const r=dpEl.getBoundingClientRect();if(dpEl.style.left){const mx=Math.max(0,window.innerWidth-120),my=Math.max(0,window.innerHeight-120);dpEl.style.left=Math.min(Math.max(0,r.left),mx)+'px';dpEl.style.top=Math.min(Math.max(0,r.top),my)+'px';}}catch(_){}
 dpEl.classList.add('open');
 btn.textContent='Masquer les dossiers';
}
/* Déplacement du panneau n'importe où (souris + tactile), position mémorisée */
let dpd=null;
function dpPlace(x,y){if(!dpEl)return;const mx=Math.max(0,window.innerWidth-dpEl.offsetWidth),my=Math.max(0,window.innerHeight-dpEl.offsetHeight);dpEl.style.left=Math.min(Math.max(0,x-dpd.dx),mx)+'px';dpEl.style.top=Math.min(Math.max(0,y-dpd.dy),my)+'px';dpEl.style.right='auto';}
function dpSave(){try{const r=dpEl.getBoundingClientRect();localStorage.setItem('docpanel-pos',JSON.stringify({x:r.left,y:r.top}));}catch(_){}}
function dpDown(e){if(!dpEl||!dpEl.classList.contains('open'))return;const t=e.touches?e.touches[0]:e;const r=dpEl.getBoundingClientRect();dpd={dx:t.clientX-r.left,dy:t.clientY-r.top};if(e.preventDefault)e.preventDefault();}
window.addEventListener('mousemove',function(e){if(dpd)dpPlace(e.clientX,e.clientY);});
window.addEventListener('mouseup',function(){if(dpd){dpd=null;dpSave();}});
window.addEventListener('touchmove',function(e){if(dpd){const t=e.touches[0];dpPlace(t.clientX,t.clientY);}},{passive:true});
window.addEventListener('touchend',function(){if(dpd){dpd=null;dpSave();}});
window.addEventListener('resize',function(){if(dpEl&&dpEl.classList.contains('open')&&dpEl.style.left){dpd={dx:0,dy:0};dpPlace(parseFloat(dpEl.style.left)+0,parseFloat(dpEl.style.top)+0);dpd=null;}});
/* Redimensionnement par la poignée (coin bas-droit), souris + tactile, taille mémorisée */
let dpr=null;
function dpSaveSize(){try{localStorage.setItem('docpanel-size',JSON.stringify({w:dpEl.offsetWidth,h:dpEl.offsetHeight}));}catch(_){}}
function dpRMove(x,y){if(!dpr||!dpEl)return;const w=Math.min(Math.max(300,dpr.w+(x-dpr.x)),window.innerWidth-16);const h=Math.min(Math.max(220,dpr.h+(y-dpr.y)),window.innerHeight-16);dpEl.style.width=w+'px';dpEl.style.height=h+'px';}
function dpRStart(e){if(!dpEl||!dpEl.classList.contains('open'))return;const t=e.touches?e.touches[0]:e;const r=dpEl.getBoundingClientRect();dpr={x:t.clientX,y:t.clientY,w:r.width,h:r.height};if(e.preventDefault)e.preventDefault();}
document.addEventListener('mousedown',function(e){if(e.target&&e.target.classList&&e.target.classList.contains('drs'))dpRStart(e);});
document.addEventListener('mousemove',function(e){if(dpr)dpRMove(e.clientX,e.clientY);});
document.addEventListener('mouseup',function(){if(dpr){dpr=null;dpSaveSize();}});
document.addEventListener('touchstart',function(e){if(e.target&&e.target.classList&&e.target.classList.contains('drs'))dpRStart(e);},{passive:false});
document.addEventListener('touchmove',function(e){if(dpr){const t=e.touches[0];dpRMove(t.clientX,t.clientY);}},{passive:true});
document.addEventListener('touchend',function(){if(dpr){dpr=null;dpSaveSize();}});
document.querySelectorAll('.addbtn').forEach(function(b){b.addEventListener('click',function(){const w=b.closest('.card')||b.closest('td');if(!w)return;if(dpBtn===b)dpClose();else dpOpen(b,w.querySelectorAll('.addzone:not([data-old]):not(.payzone)'),'Dossiers \u00e0 fournir \u2014 ajouter les fichiers');});});
/* « Choisir les dossiers » (partenaires) : ouvre le même panneau flottant au lieu de dérouler dans le tableau */
document.querySelectorAll('details.ckd').forEach(function(d){const sm=d.querySelector('summary');if(!sm)return;sm.addEventListener('click',function(e){e.preventDefault();if(dpBtn===sm)dpClose();else dpOpen(sm,[d.querySelector('form')],'Choisir les dossiers du partenaire');});});
function payform(f){const k=f.querySelector('select[name=kind]'),m=f.querySelector('select[name=mode]');if(!k||!m)return;const o=k.options[k.selectedIndex];const a=o.getAttribute('data-amt')||'';const u=o.getAttribute('data-amtu')||'';const c=o.getAttribute('data-cur')||'';const ag=m.value==='agent';const amt=f.querySelector('input[name=amount]');const cur=f.querySelector('select[name=cur]');if(amt){if(ag&&a)amt.value=a;if(!ag&&u)amt.value=u;amt.readOnly=ag&&!!a;amt.placeholder=ag?'Montant (AR)':'Montant';}if(cur){if(ag){cur.value='MGA';cur.disabled=true;}else{if(c){cur.value=c;cur.disabled=true;}else{cur.disabled=false;}}}const pn=f.querySelector('.pnum');if(pn)pn.style.display=ag?'':'none';const fl=f.querySelector('input[type=file]');if(fl)fl.required=!ag;}
document.querySelectorAll('form').forEach(function(f){const k=f.querySelector('select[name=kind]'),m=f.querySelector('select[name=mode]');if(!k||!m)return;payform(f);k.addEventListener('change',function(){payform(f);});m.addEventListener('change',function(){payform(f);});});
function inPer(t,p){if(!t)return false;const d=new Date(t.replace(' ','T'));const n=new Date();const day=(n.getDay()+6)%7;const mon=new Date(n);mon.setDate(n.getDate()-day);mon.setHours(0,0,0,0);
if(p=='week')return d>=mon&&d<=n;
if(p=='pweek'){const pm=new Date(mon);pm.setDate(mon.getDate()-7);return d>=pm&&d<mon;}
if(p=='month'){const fm=new Date(n.getFullYear(),n.getMonth(),1);return d>=fm&&d<=n;}
if(p=='year'){const fy=new Date(n.getFullYear(),0,1);return d>=fy&&d<=n;}
return false;}
document.querySelectorAll('.agper').forEach(function(b){b.addEventListener('click',function(){const w=b.closest('.agwrap');w.querySelectorAll('.agper').forEach(function(x){x.classList.remove('on');});b.classList.add('on');let v=0;w.querySelectorAll('tr.agact').forEach(function(r){const sh=inPer(r.dataset.t,b.dataset.p);r.style.display=sh?'':'none';if(sh)v++;});const c=w.querySelector('.agcount');if(c)c.textContent=v+' action(s) sur la période';});});
document.querySelectorAll('.agcandbtn').forEach(function(b){b.addEventListener('click',function(){const d=b.closest('.agwrap').querySelector('.agcand');const v=d.style.display==='none';d.style.display=v?'':'none';b.textContent=v?'Masquer les candidats ▴':'Voir les candidats ajoutés ▾';});});
document.querySelectorAll('.agwrap').forEach(function(w){const b=w.querySelector('.agper[data-p="week"]');if(b)b.click();});
const hb=document.getElementById('hambbtn'),hm=document.getElementById('hmenu');
if(hb)hb.addEventListener('click',function(e){e.stopPropagation();hm.classList.toggle('open');});
document.addEventListener('click',function(e){if(hm&&hm.classList.contains('open')&&!hm.contains(e.target)&&e.target!==hb)hm.classList.remove('open');});
const tb=document.getElementById('themebtn'),SUN='<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>',MOON='<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>';
function setTheme(t){const lt=t==='lt';document.body.classList.toggle('lt',lt);if(tb)tb.innerHTML=lt?MOON+' Mode sombre':SUN+' Mode clair';try{localStorage.setItem('theme',t);}catch(e){}}
if(tb)tb.addEventListener('click',function(){setTheme(document.body.classList.contains('lt')?'dk':'lt');});
try{setTheme(localStorage.getItem('theme')||'dk');}catch(e){setTheme('dk');}
setTimeout(function(){var sp=document.getElementById('splash');if(sp)sp.remove();},2700);
document.querySelectorAll('.srch').forEach(function(inp){inp.addEventListener('input',function(){const sc=document.querySelector(inp.dataset.scope);if(!sc)return;const q=inp.value.trim().toLowerCase();sc.querySelectorAll('[data-s]').forEach(function(r){const ok=!q||r.dataset.s.toLowerCase().indexOf(q)>=0;r.style.display=ok?'':'none';if(r.dataset.pair){const p=sc.querySelector('#'+r.dataset.pair);if(p)p.style.display='none';}});});});
document.querySelectorAll('.slwrap').forEach(function(w){const t=w.querySelector('.sltrack');if(!t||!t.children.length)return;const n=t.children.length;let idx=0,timer=null;function go(i){idx=(i+n)%n;t.style.transform='translateX(-'+(idx*230)+'px)';}function auto(){if(timer)clearInterval(timer);timer=setInterval(function(){go(idx+1);},3000);}w.addEventListener('mouseenter',function(){if(timer){clearInterval(timer);timer=null;}});w.addEventListener('mouseleave',auto);w.querySelector('.slL').addEventListener('click',function(){go(idx-1);});w.querySelector('.slR').addEventListener('click',function(){go(idx+1);});auto();});

/* =====================================================================
   À PROPOS — bouton « ! » flottant, présent sur toutes les pages.
   Style « carte noire » : avatar à bordure verte avec une LUMIÈRE qui
   court en douceur autour, nom, rôle, localisation, contacts et bouton
   Découvrir. Glissable à la souris ET au doigt (téléphone).
   >>> MODIFIEZ FACILEMENT VOS INFOS CI-DESSOUS <<<
===================================================================== */
(() => {
'use strict';
const APROPOS = {
    photo           : '',
    initiales       : 'MM',
    nom             : 'MANITRA MANDRESY',
    role            : 'DEVELOPER & IT',
    lieu            : 'Antananarivo, MG',
    telephone       : '+261385022255',
    telephoneAffiche: '038 50 222 55',
    whatsapp        : 'https://wa.me/261385022255',
    email           : 'mandresy513@gmail.com',
    lien            : 'https://mandresy513-cyber.github.io/Portfolio_manitra.com/',
};
if (document.getElementById('ap-btn')) return;

const st = document.createElement('style');
st.textContent = `
#ap-btn{position:fixed;right:16px;bottom:16px;z-index:99990;width:44px;height:44px;border:2px solid #ED8A2E;border-radius:50%;cursor:pointer;font-size:24px;font-weight:900;line-height:1;color:#fff;background:#0d1117;box-shadow:0 0 14px rgba(237,138,46,.45);animation:ap-flotte 2.6s ease-in-out infinite,ap-respire 2s ease-in-out infinite;touch-action:none;user-select:none;-webkit-user-select:none;padding:0}
#ap-btn:active{cursor:grabbing}
@keyframes ap-flotte{0%,100%{transform:translateY(0)}50%{transform:translateY(-7px)}}
@keyframes ap-respire{0%,100%{box-shadow:0 0 10px 2px rgba(237,138,46,.35)}50%{box-shadow:0 0 22px 7px rgba(237,138,46,.7)}}
#ap-voile{position:fixed;inset:0;z-index:99991;background:rgba(0,0,0,.6);display:flex;align-items:center;justify-content:center;padding:16px;opacity:0;pointer-events:none;transition:opacity .25s}
#ap-voile.ouvert{opacity:1;pointer-events:auto}
.ap-carte{position:relative;background:#0d1117;color:#fff;border:1px solid rgba(255,255,255,.12);border-radius:22px;box-shadow:0 24px 70px rgba(0,0,0,.6);max-width:340px;width:100%;padding:30px 22px 24px;text-align:center;transform:scale(.88) translateY(14px);transition:transform .25s;overflow:hidden}
.ap-carte::before{content:'';position:absolute;top:-60px;left:-60px;width:190px;height:190px;border-radius:50%;background:radial-gradient(circle,rgba(237,138,46,.18),transparent 70%);pointer-events:none}
#ap-voile.ouvert .ap-carte{transform:scale(1) translateY(0)}
.ap-fermer{position:absolute;top:10px;right:10px;z-index:2;width:30px;height:30px;border:1px solid rgba(255,255,255,.18);border-radius:50%;background:rgba(255,255,255,.06);cursor:pointer;color:#cbd5e1;display:flex;align-items:center;justify-content:center;padding:0;transition:background .15s,color .15s}
.ap-fermer:hover{background:rgba(255,255,255,.14);color:#fff}
.ap-x{width:14px;height:14px;display:block}
@property --ap-a{syntax:'<angle>';initial-value:0deg;inherits:false}
.ap-anneau{width:78px;height:78px;margin:0 auto 14px;border-radius:22px;padding:3px;background:conic-gradient(from var(--ap-a),rgba(237,138,46,0) 0deg,#ED8A2E 70deg,rgba(237,138,46,0) 150deg,rgba(247,178,107,.9) 230deg,rgba(237,138,46,0) 310deg);animation:ap-tourne 3.4s linear infinite;position:relative}
@keyframes ap-tourne{to{--ap-a:360deg}}
.ap-avatar{width:100%;height:100%;border-radius:19px;background:linear-gradient(160deg,#1c1410,#0d1117);border:1px solid rgba(237,138,46,.4);color:#f0a35c;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:26px;letter-spacing:2px;overflow:hidden}
.ap-avatar img{width:100%;height:100%;object-fit:cover;border-radius:19px}
.ap-nom{margin:2px 0 4px;font-size:19px;font-weight:800;letter-spacing:1.5px}
.ap-role{margin:0;font-size:15px;font-weight:600;color:#f0a35c;letter-spacing:2.5px}
.ap-lieu{margin:4px 0 16px;color:#9ca3af;font-size:13px}
.ap-lieu i{font-style:normal;margin-right:5px}
.ap-ligne{display:flex;align-items:center;gap:11px;margin:8px 0;padding:11px 13px;border-radius:13px;background:rgba(255,255,255,.05);color:#fff;text-decoration:none;font-size:14.5px;border:1px solid rgba(255,255,255,.12);text-align:left;transition:border-color .15s,background .15s}
.ap-ligne:hover{border-color:rgba(237,138,46,.7);background:rgba(237,138,46,.08)}
.ap-ico{width:20px;height:20px;flex:none}
.ap-decouvrir{display:flex;align-items:center;justify-content:center;gap:9px;margin:18px auto 0;padding:12px 32px;border-radius:999px;background:linear-gradient(145deg,#f09a45,#d9741a);color:#fff;font-weight:700;text-decoration:none;font-size:15px;box-shadow:0 6px 18px rgba(237,138,46,.4);transition:transform .15s,box-shadow .15s}
.ap-decouvrir:hover{transform:translateY(-2px) scale(1.03);box-shadow:0 10px 24px rgba(237,138,46,.55)}
`;
document.head.appendChild(st);

/* --- Bouton flottant « ! » --- */
const btn = document.createElement('button');
btn.id = 'ap-btn';
btn.type = 'button';
btn.textContent = '!';
btn.title = 'À propos du développeur';
document.body.appendChild(btn);

/* Retrouve la dernière position où l'utilisateur l'avait laissé (remis dans l'écran si besoin). */
const place = (x, y) => {
    const maxX = Math.max(0, window.innerWidth - btn.offsetWidth);
    const maxY = Math.max(0, window.innerHeight - btn.offsetHeight);
    const cx = Math.min(Math.max(0, x), maxX);
    const cy = Math.min(Math.max(0, y), maxY);
    btn.style.left = cx + 'px'; btn.style.top = cy + 'px';
    btn.style.right = 'auto'; btn.style.bottom = 'auto';
};
try {
    const p = JSON.parse(localStorage.getItem('auawa-ap-pos') || 'null');
    if (p && p.x != null) place(p.x, p.y);
} catch (_) {}
window.addEventListener('resize', () => {
    if (btn.style.left) place(parseFloat(btn.style.left), parseFloat(btn.style.top));
});

/* Déplacement (souris + tactile). Un simple clic (sans glisser) ouvre la carte. */
let drag = null;
const debut = (e) => {
    const t = e.touches ? e.touches[0] : e;
    const r = btn.getBoundingClientRect();
    drag = { dx: t.clientX - r.left, dy: t.clientY - r.top, sx: t.clientX, sy: t.clientY };
};
const deplace = (e) => {
    if (!drag) return;
    const t = e.touches ? e.touches[0] : e;
    const x = Math.min(Math.max(0, t.clientX - drag.dx), window.innerWidth - btn.offsetWidth);
    const y = Math.min(Math.max(0, t.clientY - drag.dy), window.innerHeight - btn.offsetHeight);
    btn.style.left = x + 'px'; btn.style.top = y + 'px'; btn.style.right = 'auto'; btn.style.bottom = 'auto';
};
const fin = (e) => {
    if (!drag) return;
    const t = e.changedTouches ? e.changedTouches[0] : e;
    const bouge = Math.hypot(t.clientX - drag.sx, t.clientY - drag.sy) > 6;
    drag = null;
    if (bouge) {
        try { localStorage.setItem('auawa-ap-pos', JSON.stringify({ x: parseFloat(btn.style.left), y: parseFloat(btn.style.top) })); } catch (_) {}
    } else {
        ouvre();
    }
};
btn.addEventListener('mousedown', debut);
window.addEventListener('mousemove', deplace);
window.addEventListener('mouseup', fin);
btn.addEventListener('touchstart', debut, { passive: true });
window.addEventListener('touchmove', deplace, { passive: true });
window.addEventListener('touchend', fin);
window.addEventListener('touchcancel', () => { drag = null; });

/* --- Carte « À propos » --- */
const PHOTO = APROPOS.photo ? `<img src="${APROPOS.photo}" alt="">` : APROPOS.initiales;
const voile = document.createElement('div');
voile.id = 'ap-voile';
voile.innerHTML = `<div class="ap-carte" role="dialog" aria-label="À propos du développeur">
  <button class="ap-fermer" type="button" aria-label="Fermer"><svg class="ap-x" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg></button>
  <div class="ap-anneau"><div class="ap-avatar">${PHOTO}</div></div>
  <div class="ap-nom">${APROPOS.nom}</div>
  <div class="ap-role">${APROPOS.role}</div>
  <div class="ap-lieu"><i><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/></svg></i>${APROPOS.lieu}</div>
  <a class="ap-ligne" href="tel:${APROPOS.telephone}"><svg class="ap-ico" style="color:#f0a35c" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg> <span>${APROPOS.telephoneAffiche}</span></a>
  <a class="ap-ligne" href="${APROPOS.whatsapp}" target="_blank" rel="noopener"><svg class="ap-ico" style="color:#25D366" viewBox="0 0 24 24" fill="currentColor" stroke="none"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.52.149-.174.198-.298.297-.497.1-.198.05-.371-.025-.52-.074-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg> <span>WhatsApp : ${APROPOS.telephoneAffiche}</span></a>
  <a class="ap-ligne" href="mailto:${APROPOS.email}"><svg class="ap-ico" style="color:#f59e0b" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 5L2 7"/></svg> <span>${APROPOS.email}</span></a>
  <a class="ap-decouvrir" href="${APROPOS.lien}" target="_blank" rel="noopener"><svg class="ap-ico" style="color:#fff" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg> <span>Découvrir</span></a>
</div>`;
document.body.appendChild(voile);
const ouvre = () => voile.classList.add('ouvert');
const ferme = () => voile.classList.remove('ouvert');
voile.addEventListener('click', (e) => { if (e.target === voile) ferme(); });
voile.querySelector('.ap-fermer').addEventListener('click', ferme);
document.addEventListener('keydown', (e) => { if (e.key === 'Escape') ferme(); });
})();

/* ===== v61 : filtres par destination + document de contrat (panneau) ===== */
document.querySelectorAll('.desttabs').forEach(w=>{
  const t=document.querySelector(w.dataset.t);if(!t)return;
  w.addEventListener('click',e=>{
    const b=e.target.closest('button[data-d]');if(!b)return;
    w.querySelectorAll('button').forEach(x=>x.classList.toggle('on',x===b));
    const d=b.dataset.d;
    if(t.tagName==='TABLE'){
      t.querySelectorAll('tr[data-pair]').forEach(r=>{
        r.style.display=(!d||r.dataset.d===d)?'':'none';
        const p=document.getElementById(r.dataset.pair);if(p)p.style.display='none';
      });
    }else{
      t.querySelectorAll('.card').forEach(c=>{c.style.display=(!d||c.dataset.d===d)?'':'none';});
    }
  });
});
document.querySelectorAll('.ctb').forEach(b=>{
  const w=b.nextElementSibling;if(!w)return;
  b.addEventListener('click',()=>{const z=w.querySelectorAll('.addzone');if(z.length)dpOpen(b,z,'Document de contrat (Word / PDF)');});
});

/* ===== v65 : signature numérique — toutes les zones de signature (souris / doigt) ===== */
function fbSig(root){
root.querySelectorAll('canvas.sigpad').forEach((cv) => {
  const form = cv.closest('form');
  if (!form || form.dataset.sigpad) return;
  form.dataset.sigpad = '1';
  const val = form.querySelector('.sigval');
  const clr = form.querySelector('.sigclear');
  const ctx = cv.getContext('2d');
  let draw = false, has = false;
  const pos = (e) => {
    const r = cv.getBoundingClientRect();
    const t = e.touches ? e.touches[0] : e;
    return [(t.clientX - r.left) * cv.width / r.width, (t.clientY - r.top) * cv.height / r.height];
  };
  const start = (e) => { draw = true; has = true; const p = pos(e); ctx.beginPath(); ctx.moveTo(p[0], p[1]); };
  const move = (e) => {
    if (!draw) return;
    if (e.touches) e.preventDefault();
    const p = pos(e);
    ctx.strokeStyle = '#0E4147'; ctx.lineWidth = 2.6; ctx.lineCap = 'round'; ctx.lineJoin = 'round';
    ctx.lineTo(p[0], p[1]); ctx.stroke();
  };
  const end = () => { draw = false; };
  cv.addEventListener('mousedown', start);
  window.addEventListener('mousemove', move);
  window.addEventListener('mouseup', end);
  cv.addEventListener('touchstart', start, { passive: true });
  cv.addEventListener('touchmove', move, { passive: false });
  cv.addEventListener('touchend', end);
  cv.addEventListener('touchcancel', end);
  const clear = () => { ctx.clearRect(0, 0, cv.width, cv.height); has = false; if (val) val.value = ''; };
  if (clr) clr.addEventListener('click', (e) => { e.preventDefault(); clear(); });
  form.addEventListener('submit', (e) => {
    if (!has || cv.toDataURL('image/png').length < 1200) {
      e.preventDefault();
      alert('Veuillez dessiner la signature dans le cadre avant de valider.');
      return;
    }
    if (val) val.value = cv.toDataURL('image/png');
  });
});
}
fbSig(document);

/* ===== v65 : après une action, la page reste sur le dossier concerné ===== */
if (location.hash) {
  const h = location.hash.slice(1);
  let e = document.getElementById(h);
  if (!e && h.indexOf('card') === 0) e = document.getElementById('row' + h.slice(4));
  if (e) setTimeout(() => e.scrollIntoView({ block: 'start' }), 60);
}

/* ===== v66 : après l'envoi d'un document, le panneau « Dossiers à fournir » se rouvre automatiquement ===== */
if (window.DPOPEN) {
  const card = document.getElementById('card' + window.DPOPEN);
  if (card) {
    const btn = card.querySelector('.addbtn');
    if (btn) dpOpen(btn, card.querySelectorAll('.addzone'), 'Dossiers à fournir — ajouter les fichiers');
  }
}

/* ===== v68 : style Facebook — les actions s'exécutent en arrière-plan (fetch),
   la page ne se recharge plus : on reste toujours au même endroit ===== */
(() => {
function fbToast(t){
  let d=document.getElementById('fbtoast');
  if(!d){d=document.createElement('div');d.id='fbtoast';d.className='note';d.style.cssText='position:fixed;top:14px;left:50%;transform:translateX(-50%);z-index:99999;max-width:92vw;box-shadow:0 8px 30px rgba(0,0,0,.25);transition:opacity .4s';document.body.appendChild(d);}
  d.textContent=t;d.style.opacity='1';d.style.display='block';
  clearTimeout(d._t);d._t=setTimeout(function(){d.style.opacity='0';setTimeout(function(){d.style.display='none';},450);},4200);
}
function fbRebind(root){
  if(!root)return;
  root.querySelectorAll('.addbtn').forEach(function(b){
    if(b.dataset.fbb)return;b.dataset.fbb='1';
    b.addEventListener('click',function(){const w=b.closest('.card')||b.closest('td');if(!w)return;if(dpBtn===b)dpClose();else dpOpen(b,w.querySelectorAll('.addzone:not([data-old]):not(.payzone)'),'Dossiers à fournir — ajouter les fichiers');});
  });
  root.querySelectorAll('input[type=file]').forEach(function(inp){
    if(inp.previousElementSibling&&inp.previousElementSibling.classList.contains('filebtn'))return;
    if(inp.closest('#docpanel'))return;
    inp.classList.add('filehide');
    const b=document.createElement('label');b.className='filebtn';b.innerHTML=IC.clip+'<span>Choisir un fichier</span>';
    inp.parentNode.insertBefore(b,inp);
    b.addEventListener('click',function(){inp.click();});
    inp.addEventListener('change',function(){const f=inp.files[0];if(!f)return;const e=(f.name.split('.').pop()||'').toLowerCase();const t=FT[e]||e.toUpperCase();const ic=(t==='Image')?IC.img:IC.file;let th='';if((f.type||'').indexOf('image/')===0)th='<img src="'+URL.createObjectURL(f)+'" alt="" style="width:34px;height:34px;object-fit:cover;border-radius:6px">';b.innerHTML=ic+th+'<span>'+esc(t+' \u2014 '+f.name)+'</span>';b.classList.add('has');});
  });
  root.querySelectorAll('.voirbtn').forEach(function(b){
    if(b.dataset.fbv)return;b.dataset.fbv='1';
    b.addEventListener('click',function(){const r=document.getElementById(b.dataset.c);if(!r)return;const v=r.style.display==='none';r.style.display=v?'':'none';b.textContent=v?'Masquer \u25B4':'Voir \u25BE';});
  });
  root.querySelectorAll('form').forEach(function(f){
    const k=f.querySelector('select[name=kind]'),m=f.querySelector('select[name=mode]');
    if(!k||!m||f.dataset.fbp)return;f.dataset.fbp='1';
    payform(f);k.addEventListener('change',function(){payform(f);});m.addEventListener('change',function(){payform(f);});
  });
  if(typeof fbSig==='function')fbSig(root);
}
document.addEventListener('submit',function(e){
  const f=e.target;
  if(!f||!f.closest)return;
  const card=f.closest('.card')||(f.closest('#docpanel')&&dpBtn?dpBtn.closest('.card'):null);
  if(!card||!card.id||card.id.indexOf('card')!==0)return;
  if(f.dataset.fbs)return;f.dataset.fbs='1';
  e.preventDefault();
  const wasOpen=dpEl&&dpEl.classList.contains('open');
  const dptitle=wasOpen?dpEl.querySelector('.dph b').textContent:'';
  const btn=f.querySelector('button:not([type=button])');
  if(btn)btn.disabled=true;
  fetch(location.pathname+location.search,{method:'POST',body:new FormData(f),credentials:'same-origin'})
   .then(function(r){return r.text();})
   .then(function(html){
      const doc=new DOMParser().parseFromString(html,'text/html');
      const nc=doc.getElementById(card.id);
      if(!nc){location.hash=card.id;location.reload();return;}
      if(typeof dpClose==='function')dpClose();
      card.replaceWith(nc);
      history.replaceState(null,'',location.pathname+location.search);
      const fm=doc.getElementById('fmsg');
      if(fm&&fm.textContent.trim())fbToast(fm.textContent.trim());
      fbRebind(nc);
      if(wasOpen){const b=nc.querySelector('.addbtn');if(b)dpOpen(b,nc.querySelectorAll('.addzone:not([data-old]):not(.payzone)'),dptitle||'Dossiers \u00e0 fournir \u2014 ajouter les fichiers');}
      nc.scrollIntoView({block:'nearest',behavior:'smooth'});
   })
   .catch(function(){location.hash=card.id;location.reload();});
});
})();

/* ===== v78 : navigation entre les listes d'étapes (Précédent/Suivant + compteur) ===== */
function stSections(card){return Array.prototype.filter.call(card.querySelectorAll('.stsec'),function(x){return x.dataset.step;}).sort(function(a,b){return (parseInt(a.dataset.step,10)||0)-(parseInt(b.dataset.step,10)||0);});}
function stShow(card,idx){const secs=stSections(card);secs.forEach(function(x,i){x.style.display=i===idx?'':'none';});const nav=card.querySelector('.stnav');const pos=nav&&nav.querySelector('.stpos');if(pos)pos.textContent=(idx+1)+' / '+secs.length;}
document.addEventListener('click',function(e){
 const b=e.target.closest('.stnb');if(!b)return;
 const card=b.closest('.card');if(!card)return;
 const secs=stSections(card);
 if(secs.length<2){const nav=b.closest('.stnav');if(nav)nav.style.display='none';return;}
 let cur=0;secs.forEach(function(x,i){if(x.style.display!=='none')cur=i;});
 cur+=(b.getAttribute('data-t')==='prev')?-1:1;
 cur=Math.max(0,Math.min(secs.length-1,cur));
 stShow(card,cur);
 b.scrollIntoView({behavior:'smooth',block:'nearest'});
});
document.addEventListener('click',function(e){
 const b=e.target.closest('.stjump');if(!b)return;
 const card=b.closest('.card');if(!card)return;
 const sec=card.querySelector('.stcur')||card.querySelector('.secpay');if(!sec)return;
 const secs=stSections(card);const idx=secs.indexOf(sec);
 if(idx>=0)stShow(card,idx);
 sec.scrollIntoView({behavior:'smooth',block:'start'});
});
function stInit(){document.querySelectorAll('.stnav').forEach(function(nav){const card=nav.closest('.card');if(!card)return;const secs=stSections(card);if(secs.length<2){nav.style.display='none';return;}let cur=0;secs.forEach(function(x,i){if(x.style.display!=='none')cur=i;});const pos=nav.querySelector('.stpos');if(pos)pos.textContent=(cur+1)+' / '+secs.length;});}
stInit();
