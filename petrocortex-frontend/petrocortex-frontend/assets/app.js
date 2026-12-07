/* ===== API: غيّر العنوان ده لعنوان الـ Laravel عندك ===== */
const API='/api'; // مثال: POST /api/contact-inquiries  |  GET /api/certificates/verify/{code}

/* nav + reveal */
const nav=document.getElementById('nav');
addEventListener('scroll',()=>nav.classList.toggle('s',scrollY>40),{passive:true});
const io=new IntersectionObserver(e=>e.forEach(x=>{if(x.isIntersecting){x.target.classList.add('on');io.unobserve(x.target)}}),{threshold:.15});
document.querySelectorAll('.rv').forEach((el,i)=>{el.style.transitionDelay=(i%3)*.12+'s';io.observe(el)});

/* counters */
document.querySelectorAll('[data-n]').forEach(el=>{
  const n=+el.dataset.n;let s=null;
  const f=t=>{s??=t;const p=Math.min((t-s)/1800,1);el.textContent=Math.round(n*(1-Math.pow(1-p,3))).toLocaleString('ar-EG');if(p<1)requestAnimationFrame(f)};
  requestAnimationFrame(f);
});

/* hero: seismic strata */
const cv=document.getElementById('strata'),cx=cv.getContext('2d');let W,H,mx=.5,my=.5;
const rs=()=>{const d=devicePixelRatio||1;W=cv.width=innerWidth*d;H=cv.height=cv.offsetHeight*d;cx.scale(1,1)};
rs();addEventListener('resize',rs);
addEventListener('mousemove',e=>{mx=e.clientX/innerWidth;my=e.clientY/innerHeight});
const reduce=matchMedia('(prefers-reduced-motion:reduce)').matches;
function draw(t){
  cx.clearRect(0,0,W,H);const L=34;
  for(let i=0;i<L;i++){
    const y0=H*(.12+.8*i/L),a=14+i*1.6;
    cx.beginPath();
    for(let x=0;x<=W;x+=14){
      const y=y0+Math.sin(x*.0028+i*.35+t*.0004)*a+Math.sin(x*.0075+i*.8-t*.0003)*a*.35+(my-.5)*i*3+(mx-.5)*Math.sin(x*.002)*20;
      x?cx.lineTo(x,y):cx.moveTo(x,y);
    }
    const k=i/L;
    cx.strokeStyle=`rgba(${212+28*k|0},${173-4*k|0},${106-47*k|0},${.05+.22*Math.sin(k*Math.PI)})`;
    cx.lineWidth=1.2;cx.stroke();
  }
  if(!reduce)requestAnimationFrame(draw);
}
requestAnimationFrame(draw);

/* AI terminal typing */
const lines=[
 ['d','> ما هو معدل انخفاض الإنتاج في البئر A-17؟'],
 ['g','تحليل سجلات آخر ١٢ شهراً…'],
 ['a','انخفاض سنوي ٨٫٤٪، أبطأ من متوسط الحقل ١١٪.'],
 ['d','المصدر: تقرير الإنتاج الربع سنوي، ص ٣٢'],
 ['g','توصية: رفع الضغط ٥٪ قد يؤخر الانخفاض شهرين.']];
const T=document.getElementById('t');let li=0,ci=0,cur;
function type(){
  if(li>=lines.length)return;
  if(!ci){cur=document.createElement('div');cur.className=lines[li][0];cur.style.marginBottom='.8rem';cur.style.direction='rtl';T.appendChild(cur)}
  cur.textContent=lines[li][1].slice(0,++ci);
  if(ci>=lines[li][1].length){li++;ci=0;setTimeout(type,700)}else setTimeout(type,reduce?0:28);
}
new IntersectionObserver((e,o)=>{if(e[0].isIntersecting){type();o.disconnect()}}).observe(T);

/* certificate verify */
document.getElementById('vb').onclick=async()=>{
  const c=document.getElementById('code').value.trim(),r=document.getElementById('vr');
  if(!c){r.textContent='أدخل رمز التحقق أولاً.';return}
  r.textContent='جارٍ التحقق…';
  try{
    const res=await fetch(`${API}/certificates/verify/${encodeURIComponent(c)}`);
    if(!res.ok)throw 0;const d=await res.json();
    r.textContent='✓ شهادة صالحة: '+(d.holder||'')+' — '+(d.course||'');
  }catch{r.textContent='تعذر التحقق. تأكد من الرمز وحاول مرة أخرى.'}
};

/* contact */
document.getElementById('sb').onclick=async()=>{
  const f=document.querySelectorAll('#cf input,#cf textarea'),r=document.getElementById('sr');
  if([...f].some(x=>!x.value.trim())){r.textContent='املأ كل الحقول قبل الإرسال.';return}
  try{
    const res=await fetch(`${API}/contact-inquiries`,{method:'POST',headers:{'Content-Type':'application/json',Accept:'application/json'},
      body:JSON.stringify({name:f[0].value,email:f[1].value,message:f[2].value})});
    if(!res.ok)throw 0;r.textContent='تم إرسال رسالتك. سنرد عليك قريباً.';f.forEach(x=>x.value='');
  }catch{r.textContent='لم تصل الرسالة. حاول مرة أخرى بعد قليل.'}
};