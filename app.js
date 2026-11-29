const U=JSON.parse(document.getElementById('unis')?.textContent||'[]'),$=s=>document.querySelector(s),dest=$('#dest'),uni=$('#uni'),fld=$('#fld');
function ff(){const x=U.find(y=>y.id==uni.value);fld.innerHTML=(x?x.fields.split(','):[]).map(f=>`<option>${f.trim()}</option>`).join('')}
function fu(){uni.innerHTML=U.filter(x=>x.country==dest.value).map(x=>`<option value="${x.id}">${x.name}</option>`).join('');ff()}
if(dest){dest.onchange=fu;uni.onchange=ff;fu()}
