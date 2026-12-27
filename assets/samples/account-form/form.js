/* Contractor account form sample: steps, checks, signature, office copy.
   Nothing leaves the browser: no fetch, no storage, no cookies. The PDF is made on the device by pdf.js. */
(function () {
	'use strict';
	const $ = id => document.getElementById(id);
	const form = $('form'), steps = [...form.querySelectorAll('fieldset')];
	const SHOP = 'Harrow Creek Supply', MAX_FILE = 10 * 1024 * 1024;
	const STATES = 'AL AK AZ AR CA CO CT DE DC FL GA HI ID IL IN IA KS KY LA ME MD MA MI MN MS MO MT NE NV NH NJ NM NY NC ND OH OK OR PA RI SC SD TN TX UT VT VA WA WV WI WY'.split(' ');
	let now = 0, cert = null, strokes = [], typing = false, link = '', certJob = 0;

	$('state').append(new Option('Choose', ''), ...STATES.map(s => new Option(s, s)));

	/* ---- answers ---- */
	const val = id => $(id).value.trim();
	const taxed = () => (form.querySelector('[name=tax]:checked') || {}).value || '';
	const join = (...parts) => parts.filter(Boolean).join(', ');
	/** One list feeds both the yellow copy and the PDF, so they can't say different things. */
	function answers() {
		return [
			['Business', val('biz')],
			['Work', val('work')],
			['Address', join(val('street'), val('city'), [val('state'), val('zip')].filter(Boolean).join(' '))],
			['Phone', val('phone')],
			['Bills go to', [val('who'), val('mail')].filter(Boolean).join('\n')],
			['May buy', val('buyers').split(/\n+/).map(s => s.trim()).filter(Boolean).join('\n'), 'optional'],
			['Supplier 1', [val('ref1'), val('ref1tel')].filter(Boolean).join('\n')],
			['Supplier 2', [val('ref2'), val('ref2tel')].filter(Boolean).join('\n')],
			['Sales tax', taxed() === 'Yes' ? (cert ? 'Exempt, certificate attached' : 'Exempt, certificate missing') : taxed() ? 'Charge sales tax' : ''],
			['Signed by', join(val('signer'), val('role'))],
		];
	}
	const rows = answers().map(([name]) => {
		const div = document.createElement('div'), dt = document.createElement('dt'), dd = document.createElement('dd');
		dt.textContent = name; div.append(dt, dd); $('copy').append(div); return dd;
	});
	function copy() {
		const list = answers(); let full = 0, all = 1;
		list.forEach(([, text, optional], i) => { rows[i].textContent = text; if (!optional) { all++; if (text) full++; } });
		if (signed()) full++;
		$('count').textContent = `${full} of ${all} filled in`;
	}

	/* ---- checks ---- */
	const LIKE = {
		zip: [/^\d{5}(-\d{4})?$/, 'A ZIP code has 5 numbers, like 44101.'],
		mail: [/^[^\s@<>"]+@[^\s@<>"]+\.[^\s@<>"]{2,}$/, 'Please check the email address.'],
		phone: [{ test: v => { const n = v.replace(/\D/g, '').length; return n >= 10 && n <= 15 && /^[\d\s().+\-x]+$/i.test(v); } }, 'Please type the full number with area code.'],
	};
	function say(box, words, field) {
		const old = box.querySelector('.err'); if (old) old.remove();
		box.classList.toggle('bad', !!words);
		if (field) { if (words) field.setAttribute('aria-invalid', 'true'); else { field.removeAttribute('aria-invalid'); field.removeAttribute('aria-describedby'); } }
		if (!words) return;
		const p = document.createElement('p'); p.className = 'err'; p.textContent = words; p.id = 'err-' + (box.id || field.id); box.append(p);
		if (field) field.setAttribute('aria-describedby', p.id);
	}
	/** Checks one step, writes the reasons beside the fields and returns the first field that needs work. */
	function check(n) {
		let first = null; const bad = (box, words, field, focus) => { say(box, words, field); if (words && !first) first = focus || field; };
		for (const el of steps[n].querySelectorAll('[data-need]')) {
			const v = el.value.trim(), like = LIKE[el.dataset.like];
			bad(el.closest('.f'), !v ? el.dataset.need : like && !like[0].test(v) ? like[1] : '', el);
		}
		if (n === 2) {
			bad($('tax-f'), taxed() ? '' : 'Please choose one.', null, form.querySelector('[name=tax]'));
			if (taxed() === 'Yes') bad($('cert-f'), cert ? '' : 'Please add the certificate, or choose "No, charge sales tax".', $('cert'));
		}
		if (n === 3) {
			bad($('sign-f'), signed() ? '' : typing ? 'Please type your name as your signature.' : 'Please sign in the box.', null, typing ? $('typed') : $('sign-type'));
			bad($('agree-f'), $('agree').checked ? '' : 'Please tick the box if you agree.', $('agree'));
		}
		return first;
	}

	/* ---- steps ---- */
	function show(n, focus = true) {
		now = n; steps.forEach((s, i) => { s.hidden = i !== n; });
		$('where').textContent = `Step ${n + 1} of ${steps.length}`; $('bar').style.width = (n + 1) / steps.length * 100 + '%';
		$('back').hidden = !n; $('next').textContent = n === steps.length - 1 ? 'Sign and finish' : 'Next'; $('stop').hidden = true;
		$('asking').hidden = false; $('done').hidden = true;
		if (n === 3) { if (!val('signer')) $('signer').value = val('who'); size(); }
		copy();
		if (focus) { steps[n].querySelector('legend').focus({ preventScroll: true }); $('where').scrollIntoView({ block: 'start' }); }
	}
	/** The phone's own Back button goes one step back instead of leaving the form. */
	const go = n => { history.pushState({ step: n }, ''); show(n); };
	history.replaceState({ step: 0 }, '');
	addEventListener('popstate', e => show(Math.min((e.state && e.state.step) || 0, steps.length - 1)));
	$('back').onclick = () => history.back();
	form.onsubmit = async e => {
		e.preventDefault();
		const wrong = check(now); if (wrong) { wrong.focus(); return; }
		if (now < steps.length - 1) return go(now + 1);
		for (let i = 0; i < steps.length; i++) { const w = check(i); if (w) { show(i); w.focus(); return; } }
		const button = $('next'); if (button.disabled) return;
		button.disabled = true; button.textContent = 'Making the PDF'; $('stop').hidden = true;
		try { await finish(); } catch (err) {
			console.error(err); $('stop').textContent = "The PDF couldn't be made. Please try again. If you added a certificate, try a photo of it instead."; $('stop').hidden = false;
		} finally { button.disabled = false; button.textContent = 'Sign and finish'; }
	};

	/* ---- signature: kept as lines in a 600 wide space, so it stays sharp in the PDF ---- */
	const ink = $('ink'), pen = ink.getContext('2d'); let line = null;
	const length = () => strokes.reduce((sum, s) => sum + s.slice(1).reduce((a, p, i) => a + Math.hypot(p[0] - s[i][0], p[1] - s[i][1]), 0), 0);
	/** A stray tap is not a signature. */
	function signed() { return typing ? val('typed').length > 1 : length() > 60; }
	const path = s => 'M' + s.map(p => p[0].toFixed(1) + ' ' + p[1].toFixed(1)).join('L') + (s.length === 1 ? 'l.1 .1' : '');
	const tall = () => ink.clientHeight / ink.clientWidth * 600 || 180;
	function size() { if (!ink.clientWidth) return; const d = devicePixelRatio || 1; ink.width = Math.round(ink.clientWidth * d); ink.height = Math.round(ink.clientHeight * d); draw(); }
	function draw() {
		const k = ink.width / 600; pen.setTransform(k, 0, 0, k, 0, 0); pen.clearRect(0, 0, 600, 600);
		pen.lineWidth = 3.4; pen.lineCap = pen.lineJoin = 'round'; pen.strokeStyle = '#17324d'; strokes.forEach(s => pen.stroke(new Path2D(path(s))));
		$('wipe').hidden = !strokes.length;
		const svg = $('copy-ink'); svg.replaceChildren(); svg.setAttribute('viewBox', `0 0 600 ${Math.round(tall())}`);
		const add = (tag, set, text) => { const x = document.createElementNS('http://www.w3.org/2000/svg', tag); for (const k in set) x.setAttribute(k, set[k]); if (text) x.textContent = text; svg.append(x); };
		if (typing) { if (val('typed')) add('text', { x: 0, y: 100, textLength: Math.min(590, val('typed').length * 26) }, val('typed')); } else strokes.forEach(s => add('path', { d: path(s) }));
	}
	const at = e => { const r = ink.getBoundingClientRect(), k = 600 / r.width; return [(e.clientX - r.left) * k, Math.max(0, Math.min((e.clientY - r.top) * k, tall()))]; };
	ink.onpointerdown = e => { if (e.button || line) return; e.preventDefault(); ink.setPointerCapture(e.pointerId); line = [at(e)]; line.id = e.pointerId; strokes.push(line); draw(); };
	ink.onpointermove = e => { if (!line || line.id !== e.pointerId) return; for (const p of e.getCoalescedEvents && e.getCoalescedEvents().length ? e.getCoalescedEvents() : [e]) { const a = at(p), b = line[line.length - 1]; if (Math.hypot(a[0] - b[0], a[1] - b[1]) > 1) line.push(a); } draw(); };
	ink.onpointerup = ink.onpointercancel = e => { if (line && line.id === e.pointerId) { line = null; copy(); if (signed()) say($('sign-f'), ''); } };
	$('wipe').onclick = () => { strokes = []; draw(); copy(); };
	$('sign-type').onclick = () => {
		typing = !typing; $('pad').hidden = typing; $('typed').hidden = !typing; say($('sign-f'), '');
		$('sign-type').textContent = typing ? 'Draw it instead' : 'Type it instead'; $('sign-q').textContent = typing ? 'Type your name as your signature' : 'Sign here with your finger or mouse';
		if (typing) $('typed').focus(); else size(); draw(); copy();
	};
	$('typed').oninput = () => { draw(); };
	addEventListener('resize', () => { if (now === 3) size(); });

	/* ---- certificate ---- */
	const starts = (b, ...n) => n.every((x, i) => b[i] === x);
	/** Looks at the first bytes: a file is a photo because of what is in it, not because of its name. */
	function kind(b) { return starts(b, 0xff, 0xd8, 0xff) || starts(b, 0x89, 0x50, 0x4e, 0x47) || (starts(b, 0x52, 0x49, 0x46, 0x46) && b[8] === 0x57) ? 'photo' : starts(b, 0x25, 0x50, 0x44, 0x46) ? 'pdf' : ''; }
	const drop = words => { cert = null; $('cert').value = ''; $('cert-says').textContent = words; copy(); };
	async function take(blob, name) {
		const mine = ++certJob; cert = null; copy(); say($('cert-f'), '', $('cert'));
		const no = words => { if (mine === certJob) { drop('Taking a photo with your phone is fine. The file stays on this device.'); say($('cert-f'), words, $('cert')); } };
		if (blob.size > MAX_FILE) return no('This file is over 10 MB. Please take a photo of it instead.');
		const bytes = new Uint8Array(await blob.arrayBuffer()), what = kind(bytes); let made;
		if (!what) return no('Please choose a photo (JPG, PNG) or a PDF.');
		try {
			if (what === 'pdf') { const pages = await AccountPdf.pages(bytes); if (pages > 5) return no('This PDF has more than 5 pages. Please add only the certificate.'); made = { pdf: bytes }; }
			else made = { jpg: await smaller(blob) };
		} catch (e) { return no(what === 'pdf' ? 'This PDF is locked or damaged. Please take a photo of it instead.' : "This photo can't be read. Please choose another one."); }
		if (mine !== certJob) return; // a newer file was chosen meanwhile
		cert = made; $('cert-says').textContent = 'Added: ' + name; copy();
	}
	/** Phone photos are huge. 1,600 dots on the long side is enough to read a certificate. */
	async function smaller(blob) {
		const pic = await createImageBitmap(blob, { imageOrientation: 'from-image' }), k = Math.min(1, 1600 / Math.max(pic.width, pic.height));
		const c = document.createElement('canvas'); c.width = Math.max(1, Math.round(pic.width * k)); c.height = Math.max(1, Math.round(pic.height * k));
		const x = c.getContext('2d'); x.fillStyle = '#fff'; x.fillRect(0, 0, c.width, c.height); x.drawImage(pic, 0, 0, c.width, c.height); pic.close();
		const out = await new Promise(ok => c.toBlob(ok, 'image/jpeg', .85)); if (!out) throw new Error('no picture'); return new Uint8Array(await out.arrayBuffer());
	}
	$('cert').onchange = e => { const f = e.target.files[0]; if (f) take(f, f.name); else { certJob++; drop('Taking a photo with your phone is fine. The file stays on this device.'); } };
	function sampleCert() {
		const c = document.createElement('canvas'); c.width = 1100; c.height = 780; const x = c.getContext('2d');
		x.fillStyle = '#fdfcf7'; x.fillRect(0, 0, 1100, 780); x.strokeStyle = '#17324d'; x.lineWidth = 6; x.strokeRect(36, 36, 1028, 708); x.lineWidth = 2; x.strokeRect(50, 50, 1000, 680);
		x.fillStyle = '#17324d'; x.textAlign = 'center';
		[['600 54px Plex, sans-serif', 'Resale certificate', 190], ['400 30px Plex, sans-serif', 'Example only, not a real document', 250], ['600 40px Plex, sans-serif', val('biz') || 'Example Framing LLC', 400], ['400 28px Plex, sans-serif', 'Certificate number: EXAMPLE-0000', 470]].forEach(([font, text, y]) => { x.font = font; x.fillText(text, 550, y, 940); });
		return new Promise(ok => c.toBlob(ok, 'image/png'));
	}
	const useSample = async () => { $('cert').value = ''; await take(await sampleCert(), 'example certificate'); };
	$('cert-example').onclick = useSample;

	/* ---- example, typing, finish ---- */
	$('example').onclick = async () => {
		const x = { biz: 'Example Framing LLC', work: 'Framing and carpentry', street: '120 Sample Street', city: 'Cleveland', state: 'OH', zip: '44101', phone: '(216) 555-0142', who: 'Dana Miller', mail: 'dana@example.com', buyers: 'Luis Ortega\nSam Reed', ref1: 'Example Roofing Supply', ref1tel: '(216) 555-0117', ref2: 'Example Tool Rental', ref2tel: '(216) 555-0163', signer: 'Dana Miller', role: 'Owner' };
		for (const id in x) $(id).value = x[id];
		form.querySelector('[name=tax][value=Yes]').checked = true; $('cert-f').hidden = false;
		form.querySelectorAll('.f').forEach(f => say(f, '', f.querySelector('input,select'))); await useSample(); copy(); $('example').textContent = 'Example filled in. Press Next to look through it, then sign.'; $('example').disabled = true;
	};
	form.addEventListener('input', e => {
		if (e.target.name === 'tax') { $('cert-f').hidden = taxed() !== 'Yes'; if (taxed() !== 'Yes') { certJob++; drop('Taking a photo with your phone is fine. The file stays on this device.'); say($('cert-f'), '', $('cert')); } }
		const box = e.target.closest('.f'); if (box && box.classList.contains('bad') && e.target.id !== 'cert') say(box, '', e.target.type === 'radio' ? null : e.target);
		copy();
	});
	async function finish() {
		const day = new Date(), two = n => String(n).padStart(2, '0');
		const ref = `HC-${day.getFullYear()}${two(day.getMonth() + 1)}${two(day.getDate())}-${String(crypto.getRandomValues(new Uint16Array(1))[0] % 10000).padStart(4, '0')}`;
		const { bytes, pages } = await AccountPdf.make({
			shop: SHOP, ref, when: day.toLocaleString('en-US', { dateStyle: 'long', timeStyle: 'short' }), rows: answers(), terms: [...$('terms').children].map(li => li.textContent),
			signer: val('signer'), role: val('role'), typed: typing ? val('typed') : '', strokes: typing ? [] : strokes.map(path), tall: tall(), cert,
		});
		if (link) URL.revokeObjectURL(link);
		link = URL.createObjectURL(new Blob([bytes], { type: 'application/pdf' }));
		$('open').href = $('save').href = link; $('save').download = `account-application-${ref}.pdf`;
		$('done-says').textContent = `Application ${ref} is one PDF with ${pages} pages: every answer, the signature${cert ? ' and the certificate' : ''}.`;
		$('asking').hidden = true; $('done').hidden = false; $('done-title').focus({ preventScroll: true }); document.querySelector('.sheet').scrollIntoView({ block: 'start' });
	}
	$('again').onclick = () => { if (link) URL.revokeObjectURL(link); link = ''; location.reload(); };
	form.reset(); show(0, false);
})();
