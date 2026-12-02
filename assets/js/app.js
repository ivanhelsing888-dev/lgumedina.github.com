(function(){
  var d=document;
  var m=d.getElementById('menu'),b=d.getElementById('burger');
  if(b)b.onclick=function(){m.classList.toggle('open')};
  var t=d.getElementById('theme');
  if(t)t.onclick=function(){var n=d.documentElement.dataset.theme==='dark'?'light':'dark';d.documentElement.dataset.theme=n;localStorage.setItem('theme',n)};
  var io=new IntersectionObserver(function(es){es.forEach(function(x){if(x.isIntersecting){x.target.classList.add('in');io.unobserve(x.target)}})},{threshold:.12});
  d.querySelectorAll('.reveal').forEach(function(el){io.observe(el)});
  var co=new IntersectionObserver(function(es){es.forEach(function(x){
    if(!x.isIntersecting)return;var el=x.target,end=parseInt(el.dataset.count,10)||0,s=null;
    function step(ts){if(!s)s=ts;var p=Math.min((ts-s)/1200,1);el.textContent=Math.floor(end*p).toLocaleString();if(p<1)requestAnimationFrame(step)}
    requestAnimationFrame(step);co.unobserve(el)})},{threshold:.5});
  d.querySelectorAll('[data-count]').forEach(function(el){co.observe(el)});
  d.querySelectorAll('[data-confirm]').forEach(function(el){el.addEventListener('click',function(ev){if(!confirm(el.dataset.confirm))ev.preventDefault()})});
})();
