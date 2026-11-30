import '@fontsource/poppins/400.css';
import '@fontsource/poppins/600.css';
import '@fontsource/poppins/700.css';
import '../css/public.css';
import gsap from 'gsap';
import { Observer } from 'gsap/Observer';
gsap.registerPlugin(Observer);
const reduced = matchMedia('(prefers-reduced-motion: reduce)');
if (!reduced.matches) {
 const main=document.querySelector('main'), nav=document.querySelector('.nav');
 const download=document.querySelector('#download'), footer=document.querySelector('footer');
 const slides=[...document.querySelectorAll('.sequence .scene')];
 if(main && nav && download && slides.length){
  const last=document.createElement('div'); last.className='full-download';
  download.before(last); last.append(download); if(footer) last.append(footer); slides.push(last);
  const ids=slides.map(s=>s===last?'download':s.id);
  let current=Math.max(0,ids.indexOf(location.hash.slice(1))), busy=false, wheelUsed=false, touchUsed=false;
  document.body.classList.add('fullpage-mode');
  const resize=()=>main.style.setProperty('--nav-height',nav.offsetHeight+'px'); resize(); addEventListener('resize',resize);
  const panel=s=>s.querySelector('.panel,.download');
  const copy=s=>s.querySelector('.copy') || s.querySelector('.download > div:last-child');
  const visual=s=>[...s.querySelectorAll('.hero-photo,.mosaic,.device,.download-art')];
  const words=s=>Array.from(copy(s)?.children || []);
  const sync=()=>{
   slides.forEach((s,i)=>{s.inert=i!==current;s.setAttribute('aria-hidden',String(i!==current));});
   nav.querySelectorAll('nav a').forEach(a=>{const on=a.hash==='#'+(ids[current]==='panduan'?'fitur':ids[current]);a.classList.toggle('active',on);if(on)a.setAttribute('aria-current','location');else a.removeAttribute('aria-current');});
  };
  slides.forEach((s,i)=>{s.classList.add('full-slide');gsap.set(s,{visibility:i===current?'visible':'hidden',zIndex:i===current?2:0});}); sync();
  // V9: full-height vertical movement with no panel masking or opacity transition.
  let galleryMotion=[];
  function stopGallery(){
   galleryMotion.forEach(t=>{t.kill();}); galleryMotion=[];
  }
  function startGallery(s){
   stopGallery();
   s.querySelectorAll('.mosaic .strip').forEach((el,i)=>{
    const base=Number(gsap.getProperty(el,'y'))||0;
    galleryMotion.push(gsap.fromTo(el,{y:base},{y:base-60-i*18,duration:7+i*2,repeat:-1,yoyo:true,ease:'sine.inOut'}));
   });
  }
  function enter(tl,s,dir,start){
   const rows=s.querySelectorAll('.mock-row');
   if(rows.length)tl.fromTo(rows,{y:12,opacity:0},{y:0,opacity:1,duration:.24,stagger:.055,ease:'power2.out',clearProps:'transform,opacity'},start);
  }
  startGallery(slides[current]);
  function go(index){
   if(busy||index<0||index>=slides.length||index===current)return;
   busy=true;
   const old=slides[current],next=slides[index],dir=index>current?1:-1;
   if(old.contains(document.activeElement))nav.querySelector('a')?.focus({preventScroll:true});
   stopGallery();
   gsap.set(old.querySelectorAll('.strip'),{clearProps:'transform'});
   current=index; next.scrollTop=0; sync();
   gsap.set(old,{zIndex:1,yPercent:0,force3D:true});
   gsap.set(next,{zIndex:2,visibility:'visible',yPercent:dir*100,force3D:true});
   const tl=gsap.timeline({onComplete:()=>{
    gsap.set(old,{visibility:'hidden',zIndex:0});
    gsap.set([old,next],{clearProps:'transform'});
    busy=false;
    startGallery(next);
   }});
   tl.to(old,{yPercent:-dir*100,duration:.55,ease:'power2.inOut',force3D:true},0)
     .to(next,{yPercent:0,duration:.55,ease:'power2.inOut',force3D:true},0);
   enter(tl,next,dir,.15);
  }
  const canScroll=dir=>{const s=slides[current];return dir>0?s.scrollTop+s.clientHeight<s.scrollHeight-2:s.scrollTop>2;};
  let wheelTimer, wheelSum=0, wheelLocked=false, touchStart=null;
  function step(dir){
   if(busy)return;
   if(canScroll(dir)){slides[current].scrollBy({top:dir*slides[current].clientHeight*.8,behavior:'auto'});return;}
   go(current+dir);
  }
  main.addEventListener('wheel',e=>{
   if(e.ctrlKey||Math.abs(e.deltaX)>Math.abs(e.deltaY))return;
   e.preventDefault();
   clearTimeout(wheelTimer);
   wheelTimer=setTimeout(()=>{wheelLocked=false;wheelSum=0;},180);
   if(busy){wheelLocked=true;return;}
   if(wheelLocked)return;
   const delta=e.deltaY*(e.deltaMode===1?16:e.deltaMode===2?main.clientHeight:1);
   if(wheelSum*delta<0)wheelSum=0;
   wheelSum+=delta;
   if(Math.abs(wheelSum)>=24){wheelLocked=true;step(Math.sign(wheelSum));}
  },{passive:false});
  main.addEventListener('touchstart',e=>{
   touchStart=e.touches.length===1?{x:e.touches[0].clientX,y:e.touches[0].clientY,used:false}:null;
  },{passive:true});
  main.addEventListener('touchmove',e=>{
   if(!touchStart||e.touches.length!==1)return;
   const dx=touchStart.x-e.touches[0].clientX,dy=touchStart.y-e.touches[0].clientY;
   if(Math.abs(dy)<=Math.abs(dx))return;
   if(e.cancelable)e.preventDefault();
   if(!touchStart.used&&Math.abs(dy)>=35){touchStart.used=true;step(Math.sign(dy));}
  },{passive:false});
  main.addEventListener('touchend',()=>{touchStart=null;},{passive:true});
  main.addEventListener('touchcancel',()=>{touchStart=null;},{passive:true});
  document.addEventListener('keydown',e=>{if(e.altKey||e.ctrlKey||e.metaKey||e.target.closest('input,textarea,select,button,[contenteditable]'))return;const dir=['ArrowDown','PageDown'].includes(e.key)?1:['ArrowUp','PageUp'].includes(e.key)?-1:0;if(dir){e.preventDefault();if(canScroll(dir))slides[current].scrollBy({top:dir*slides[current].clientHeight*.7});else go(current+dir);}if(e.key==='Home'||e.key==='End'){e.preventDefault();go(e.key==='Home'?0:slides.length-1);}});
  document.addEventListener('click',e=>{const a=e.target.closest('a[href^="#"]');if(!a||e.ctrlKey||e.metaKey||e.shiftKey||e.altKey)return;const i=ids.indexOf(a.hash.slice(1));if(i>=0){e.preventDefault();go(i);}});
  reduced.addEventListener('change',()=>location.reload());
 }
}
