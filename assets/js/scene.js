/* The scene in "How a project runs" (template-parts/process-scene.php). GSAP is
   fetched only when the visitor comes near it. Its addresses are in
   window.jdScene, printed by inc/enqueue.php. */
(function(){
	var mo=document.querySelector('.mo'),st=mo&&mo.querySelector('.st');
	if(!st||!window.jdScene||!document.documentElement.classList.contains('mv'))return;
	function load(f){return new Promise(function(ok,no){var s=document.createElement('script');s.src=f;s.onload=ok;s.onerror=no;document.head.appendChild(s)})}
	/* near = less than 1000 px away and visible. Asked on every scroll until it is true once, so a jump or a turned tablet can't miss it. */
	function near(){
		var r=st.getBoundingClientRect();
		if(!r.width||r.top>innerHeight+1000||r.bottom<-1000)return;
		removeEventListener('scroll',near);removeEventListener('resize',near);
		load(jdScene[0]).then(function(){return load(jdScene[1])}).then(run).catch(function(){/* the finished picture stays */});
	}
	addEventListener('scroll',near,{passive:true});addEventListener('resize',near);near();

	function run(){
		gsap.registerPlugin(ScrollTrigger);
		gsap.ticker.lagSmoothing(0); /* on a slow phone the picture must not trail behind the scroll */
		var q=gsap.utils.selector(st),care=st.classList.contains('care'),li=gsap.utils.toArray(mo.querySelectorAll('.step')),rows=q('.row'),bl=[q('.b1')[0],q('.b2')[0],q('.b3')[0]],now=-1;
		var shut='inset(0% 0% 100% 0%)',open='inset(-1% -1% -1% -1%)',left='inset(0% 100% 0% 0%)';
		function top(el){return el.getBoundingClientRect().top-gsap.getProperty(el,'y')}
		var tl=gsap.timeline({paused:true,defaults:{ease:'power2.inOut',duration:.4}});
		tl.set(q('.sheet'),{autoAlpha:1},0)
		/* step 1: the lines are written */
		.fromTo(rows,{clipPath:left},{clipPath:open,stagger:.14,duration:.3,ease:'none'},.05)
		.fromTo(q('.sum'),{autoAlpha:0},{autoAlpha:1,duration:.15},.6)
		/* step 2: the lines spread out together, then each becomes its part */
		.to(q('.sheet h4,.sum'),{autoAlpha:0,duration:.15},1)
		.fromTo(q('.paper'),{autoAlpha:1},{autoAlpha:0,duration:.2},1.1);
		rows.forEach(function(r,i){var at=1.38+i*.16;
			tl.to(r,{y:function(){return top(bl[i])-top(r)},duration:.3},1.06)
			.to(r,{autoAlpha:0,duration:.12},at)
			.fromTo(bl[i],{clipPath:shut},{clipPath:open,duration:.28},at);
		});
		var note=[{autoAlpha:0,scale:.85,transformOrigin:'100% 0%'},{autoAlpha:1,scale:1,duration:.22,ease:'back.out(1.6)'}],arr=[{autoAlpha:0,y:26},{autoAlpha:1,y:0,duration:.25,ease:'back.out(1.5)'}];
		if(care){
			/* step 3: month after month. step 4: the client writes, the answer comes */
			tl.fromTo(q('.mo12 span'),{'--t':0},{'--t':1,stagger:.06,duration:.12},2.08)
			.fromTo(q('.note'),note[0],note[1],3.08).fromTo(q('.arr'),arr[0],arr[1],3.4);
		}else{
			tl.fromTo(q('.not'),{autoAlpha:0,y:-34},{autoAlpha:1,y:0,duration:.25},.7)
			/* step 3: the client writes, the headline changes */
			.fromTo(q('.vid'),{autoAlpha:0},{autoAlpha:1,duration:.12},2)
			.fromTo(q('.vid u i'),{scaleX:0},{scaleX:1,duration:.85,ease:'none'},2.05)
			.fromTo(q('.note'),note[0],note[1],2.12)
			.fromTo(q('.h-old'),{clipPath:open},{clipPath:'inset(0% 0% 0% 100%)',duration:.22},2.45)
			.fromTo(q('.h-new'),{clipPath:left},{clipPath:open,duration:.3},2.6)
			/* step 4: own address, thirty days, first message */
			.to(q('.note,.vid'),{autoAlpha:0,duration:.15},3)
			.fromTo(q('.u1'),{autoAlpha:1,y:0},{autoAlpha:0,y:-14,duration:.2},3.08)
			.fromTo(q('.u2'),{autoAlpha:0,y:14},{autoAlpha:1,y:0,duration:.2},3.14)
			.fromTo(q('.d30'),{autoAlpha:0},{autoAlpha:1,duration:.1},3.08)
			.fromTo(q('.d30 u i'),{scaleY:0},{scaleY:1,stagger:.012,duration:.08},3.1)
			.fromTo(q('.arr'),arr[0],arr[1],3.3);
		}
		tl.set({},{},4);

		/* where the visitor is: step number plus the part of that step above the line. Steps may have different heights. */
		var small=matchMedia('(max-width: 959px)');
		function place(){
			var y=innerHeight*(small.matches?.8:.55),t=0;
			li.forEach(function(x){var r=x.getBoundingClientRect();t+=Math.max(0,Math.min(1,(y-r.top)/r.height))});return t;
		}
		function go(first){
			var t=place(),i=Math.min(3,Math.floor(t));
			if(i!==now){now=i;li.forEach(function(x,k){x.classList.toggle('now',k===i)})}
			if(first===true)tl.time(t);else gsap.to(tl,{time:t,duration:.5,ease:'power2.out',overwrite:true});
		}
		ScrollTrigger.create({trigger:mo,start:'top bottom',end:'bottom top',onUpdate:go,onRefresh:function(){tl.time(0).invalidate();go(true)}});
		var rail=mo.querySelector('.rail i');
		if(rail)gsap.fromTo(rail,{scaleY:0},{scaleY:1,ease:'none',scrollTrigger:{trigger:mo.querySelector('.steps'),start:'top 25%',end:'bottom 85%',scrub:true}});
	}
})();
