<meta name="color-scheme" content="light dark">
<script>
(function(){var d=document.documentElement,t='system',c=null;
try{t=localStorage.getItem('axcore-theme')||'system';c=localStorage.getItem('axcore-sidebar');}catch(e){}
if(t!=='light'&&t!=='dark')t='system';
var dark=t==='dark'||(t==='system'&&window.matchMedia&&matchMedia('(prefers-color-scheme: dark)').matches);
d.setAttribute('data-theme',dark?'dark':'light');d.setAttribute('data-theme-pref',t);d.style.colorScheme=dark?'dark':'light';
@if (! empty($sidebar))
var w=window.innerWidth;if(w>=1180?c==='collapsed':w>=768)d.classList.add('sb-rail');
@endif
})();
</script>
