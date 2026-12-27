/* Makes the finished PDF on the visitor's own device with pdf-lib (MIT, lib/).
   The library is about half a megabyte, so it is loaded only when it is needed the first time. */
window.AccountPdf = (function () {
	'use strict';
	const HERE = document.documentElement.dataset.files || document.currentScript.src.replace(/[^/]*$/, '');
	const W = 612, H = 792, SIDE = 54, FOOT = 60; // US Letter, in points
	let loading;
	const library = () => loading || (loading = new Promise((ok, no) => {
		const s = document.createElement('script'); s.src = HERE + 'lib/pdf-lib-1.17.1.min.js';
		s.onload = () => ok(window.PDFLib); s.onerror = () => { loading = null; s.remove(); no(new Error('library not loaded')); }; document.head.append(s);
	}));

	async function pages(bytes) { const { PDFDocument } = await library(); return (await PDFDocument.load(bytes)).getPageCount(); }

	async function make(a) {
		const { PDFDocument, StandardFonts, rgb } = await library();
		const doc = await PDFDocument.create(), ink = rgb(.09, .196, .302), soft = rgb(.31, .396, .478), hair = rgb(.78, .82, .85);
		const font = { plain: await doc.embedFont(StandardFonts.Helvetica), bold: await doc.embedFont(StandardFonts.HelveticaBold), hand: await doc.embedFont(StandardFonts.TimesRomanItalic) };
		doc.setTitle(`Account application ${a.ref}`); doc.setAuthor(a.shop);
		let page, y; const fresh = () => { page = doc.addPage([W, H]); y = H - SIDE; }; fresh();
		const room = need => { if (y - need < FOOT) fresh(); };

		/* The built-in PDF fonts know only Western letters. Anything else is drawn as a small picture, so no name is ever lost. */
		const knows = t => { try { font.plain.encodeText(t); return true; } catch (e) { return false; } };
		const css = (f, s) => `${f === 'bold' ? '600' : f === 'hand' ? 'italic 400' : '400'} ${s}px ${f === 'hand' ? 'Georgia, serif' : 'Arial, sans-serif'}`;
		const ruler = document.createElement('canvas').getContext('2d');
		const wide = (t, f, s) => { if (knows(t)) return font[f].widthOfTextAtSize(t, s); ruler.font = css(f, s); return ruler.measureText(t).width; };
		async function put(t, x, at, f = 'plain', s = 11, color = ink) {
			if (!t) return; if (knows(t)) return page.drawText(t, { x, y: at, size: s, font: font[f], color });
			const c = document.createElement('canvas'), k = 4, w = wide(t, f, s) + 4; c.width = Math.ceil(w * k); c.height = Math.ceil(s * 1.6 * k);
			const p = c.getContext('2d'); p.scale(k, k); p.font = css(f, s); p.fillStyle = '#17324d'; p.fillText(t, 0, s * 1.15);
			page.drawImage(await doc.embedPng(c.toDataURL('image/png')), { x, y: at - s * .45, width: w, height: s * 1.6 });
		}
		/** Lines that fit: breaks between words, and inside a word only when the word alone is too long. */
		function lines(text, max, f = 'plain', s = 11) {
			const out = [];
			for (const part of String(text).split('\n')) {
				let now = '';
				for (let word of part.split(/\s+/).filter(Boolean)) {
					if (now && wide(now + ' ' + word, f, s) <= max) { now += ' ' + word; continue; }
					if (now) { out.push(now); now = ''; }
					while (wide(word, f, s) > max) { const letters = [...word]; let n = letters.length - 1; while (n > 1 && wide(letters.slice(0, n).join(''), f, s) > max) n--; out.push(letters.slice(0, n).join('')); word = letters.slice(n).join(''); }
					now = word;
				}
				out.push(now);
			}
			return out;
		}

		await put(a.shop, SIDE, y - 14, 'bold', 16); await put(a.ref, W - SIDE - wide(a.ref, 'plain', 11), y - 14); y -= 26;
		page.drawLine({ start: { x: SIDE, y }, end: { x: W - SIDE, y }, thickness: 2, color: ink }); y -= 34;
		await put('Contractor account application', SIDE, y, 'bold', 20); y -= 18; await put('Filled in and signed online on ' + a.when, SIDE, y, 'plain', 10, soft); y -= 20;

		for (const [name, text] of a.rows) {
			const list = lines(text || 'None', W - 2 * SIDE - 110, 'bold'); room(list.length * 15 + 12);
			await put(name, SIDE, y - 12, 'plain', 11, soft);
			for (const l of list) { await put(l, SIDE + 110, y - 12, 'bold'); y -= 15; }
			y -= 7; page.drawLine({ start: { x: SIDE, y }, end: { x: W - SIDE, y }, thickness: .6, color: hair }); y -= 3;
		}

		const terms = a.terms.map((t, i) => lines(`${i + 1}. ${t}`, W - 2 * SIDE, 'plain', 10)); room(40 + terms.flat().length * 13);
		y -= 24; await put('Terms agreed to (sample wording)', SIDE, y, 'bold', 12); y -= 6;
		for (const l of terms.flat()) { y -= 13; await put(l, SIDE, y, 'plain', 10); }

		/* Signature, name and date stay together on one page. */
		room(150); y -= 26; await put('Signature', SIDE, y, 'bold', 12); y -= 8;
		const boxW = 260, boxH = 84, k = Math.min(boxW / 600, boxH / a.tall);
		if (a.typed) { let s = 30; while (s > 9 && wide(a.typed, 'hand', s) > boxW) s--; await put(a.typed, SIDE, y - 58, 'hand', s); await put('Typed as a signature', SIDE + boxW + 16, y - 58, 'plain', 9, soft); }
		else for (const d of a.strokes) page.drawSvgPath(d, { x: SIDE, y, scale: k, borderColor: ink, borderWidth: 4, borderLineCap: 1 });
		y -= boxH; page.drawLine({ start: { x: SIDE, y }, end: { x: SIDE + boxW, y }, thickness: 1, color: ink });
		for (const l of lines(`${a.signer}, ${a.role}`, W - 2 * SIDE, 'plain', 10)) { y -= 14; await put(l, SIDE, y, 'plain', 10); }
		y -= 14; await put(a.when, SIDE, y, 'plain', 10, soft);

		if (a.cert && a.cert.jpg) {
			fresh(); await put('Certificate sent with this application', SIDE, y - 12, 'bold', 12); y -= 28;
			const pic = await doc.embedJpg(a.cert.jpg), fit = Math.min((W - 2 * SIDE) / pic.width, (y - FOOT) / pic.height, 1);
			page.drawImage(pic, { x: SIDE, y: y - pic.height * fit, width: pic.width * fit, height: pic.height * fit });
		}
		const own = doc.getPageCount();
		if (a.cert && a.cert.pdf) { const from = await PDFDocument.load(a.cert.pdf); for (const p of await doc.copyPages(from, from.getPageIndices())) doc.addPage(p); }

		const all = doc.getPages();
		for (let i = 0; i < own; i++) { page = all[i]; await put(`${a.ref}   Page ${i + 1} of ${all.length}   Sample: ${a.shop} is a made-up company.`, SIDE, 34, 'plain', 9, soft); }
		return { bytes: await doc.save(), pages: all.length };
	}
	return { make, pages };
})();
