(function(){
	if(!matchMedia('(prefers-reduced-motion: reduce)').matches)document.documentElement.classList.add('mv');
	function path(u){return new URL(u,location.href).pathname}
	function isList(p){return (window.jdLists||[]).indexOf(p)>-1}
	function card(u){
		var a=[].slice.call(document.querySelectorAll('.work-card h3 a,.post-card h2 a,#cr .cs.on .cs-f')).filter(function(x){return x.pathname===path(u)})[0];
		if(!a)return null;
		var c=a.closest('.work-card,.post-card');return c?c.querySelector('.work-shot,.post-card-shot'):document.getElementById('cr');
	}
	function hero(u){return isList(path(u))&&!isList(location.pathname)?document.querySelector('.duo-r .cover,.duo-r .cr.one'):null}
	function seen(el){var r=el.getBoundingClientRect();return r.bottom>0&&r.top<innerHeight}
	function lend(el,vt){if(!el)return;el.style.viewTransitionName='shot';vt.finished.finally(function(){el.style.viewTransitionName=''})}
	addEventListener('pageswap',function(e){if(!e.viewTransition||!e.activation)return;var u=e.activation.entry.url,el=card(u)||hero(u);if(el&&seen(el))lend(el,e.viewTransition)});
	addEventListener('pagereveal',function(e){var n=window.navigation&&navigation.activation;if(e.viewTransition&&n&&n.from&&n.from.url)lend(card(n.from.url)||hero(n.from.url),e.viewTransition)});
})();
