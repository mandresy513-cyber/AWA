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
document.querySelectorAll('.addbtn').forEach(function(b){b.addEventListener('click',function(){const w=b.closest('.card')||b.closest('td');if(!w)return;const on=w.classList.toggle('showadd');b.textContent=on?'Masquer les ajouts':'Ajouter les dossiers';});});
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
