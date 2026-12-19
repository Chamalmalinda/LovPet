function showToast(message,type='success'){
  const region=document.getElementById('lp-notices');
  const note=document.createElement('div');
  note.className='lp-note';
  note.dataset.error=type==='error';
  note.setAttribute('role',type==='error'?'alert':'status');
  const icon=document.createElement('i');
  icon.dataset.lucide=type==='error'?'circle-alert':'circle-check';
  const close=document.createElement('button');
  close.textContent='×';
  close.setAttribute('aria-label','Dismiss notification');
  close.onclick=()=>note.remove();
  note.append(icon,document.createTextNode(message),close);
  region.append(note);
  if(region.children.length>3)region.firstChild.remove();
  lucide.createIcons({root:note});
  let timer;
  function start(){timer=setTimeout(()=>note.remove(),type==='error'?8000:4800)}
  note.onmouseenter=note.onfocusin=()=>clearTimeout(timer);
  note.onmouseleave=note.onfocusout=start;
  start();
}
(()=>{
 const region=document.createElement('div');
 region.id='lp-notices';
 document.body.append(region);
 const toggle=document.querySelector('.lp-toggle');
 if(toggle){
   const set=open=>toggle.setAttribute('aria-expanded',String(open));
   toggle.onclick=()=>set(toggle.getAttribute('aria-expanded')!=='true');
   document.addEventListener('click',e=>{if(!e.target.closest('.lp-nav'))set(false)});
   document.addEventListener('keydown',e=>{if(e.key==='Escape'&&toggle.getAttribute('aria-expanded')==='true'){set(false);toggle.focus()}});
 }
 function fallback(img){
   if(img instanceof HTMLImageElement && !img.src.endsWith('/unavailable.svg') && (img.getAttribute('src')||!['modalImage','previewImage'].includes(img.id)))img.src='img/unavailable.svg';
 }
 document.addEventListener('error',e=>fallback(e.target),true);
 for(const img of document.images)if(img.complete&&!img.naturalWidth)fallback(img);
 const flash=document.getElementById('lp-flash');
 if(flash)showToast(flash.textContent,/failed|invalid|not match|already|could not/i.test(flash.textContent)?'error':'success');
 document.querySelectorAll('.alert.error,.alert.alert-error,.alert.alert-success,.error-message').forEach(el=>{
   if(el.textContent.trim())showToast(el.textContent.trim(),el.matches('.alert-success')?'success':'error');
 });
 document.querySelectorAll('.input-group').forEach((group,i)=>{
   const field=group.querySelector('select,input'),label=group.querySelector('label');
   if(field&&label){field.id ||= 'lp-field-'+i;label.htmlFor=field.id}
 });
 lucide.createIcons();
 document.querySelectorAll('.toggle-icon').forEach(icon=>{
   if(!icon.closest('.password-input'))return;
   icon.setAttribute('role','button');icon.setAttribute('tabindex','0');icon.setAttribute('aria-label','Show password');
 });
 document.addEventListener('click',e=>{
   const icon=e.target.closest('.password-input .toggle-icon');
   if(!icon)return;
   const input=icon.closest('.password-input').querySelector('input');
   const reveal=input.type==='password';
   input.type=reveal?'text':'password';
   icon.dataset.lucide=reveal?'eye-off':'eye';
   icon.setAttribute('aria-label',reveal?'Hide password':'Show password');
   lucide.createIcons();
 });
 document.addEventListener('keydown',e=>{
   if(e.target.matches('.password-input .toggle-icon')&&['Enter',' '].includes(e.key)){e.preventDefault();e.target.dispatchEvent(new MouseEvent('click',{bubbles:true}));document.getElementById(e.target.id)?.focus()}
 });
})();
