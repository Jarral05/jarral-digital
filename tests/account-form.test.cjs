// node jarral-digital/tests/account-form.test.cjs   The sample contractor account form: the hard cases in a real browser. Ends with "wrong: 0" and exit code 0 only if everything is right.
// One part only: add its name, for example "keyboard". Parts run at the same time.
// Pictures and PDFs to look at: .qa/account-form (not in git). Needs Playwright (npx cache) and pdftotext (comes with Git for Windows).
const path = require('path'), fs = require('fs'), http = require('http'), { execFileSync } = require('child_process');
const { chromium } = require(process.env.LOCALAPPDATA + '/npm-cache/_npx/e41f203b7505f1fb/node_modules/playwright');
const HERE = path.resolve(__dirname, '../assets'), OUT = path.resolve(__dirname, '../../.qa/account-form' + (process.env.SITE ? '-wp' : '')), PORT = 8295;
// SITE=http://127.0.0.1:8181/ tests the page WordPress serves instead of the bare file.
const B = process.env.SITE || `http://127.0.0.1:${PORT}/`, PAGE = B + (process.env.SITE ? 'account-form-sample/' : 'samples/account-form/index.html');
fs.rmSync(OUT, { recursive: true, force: true }); fs.mkdirSync(OUT, { recursive: true });
const TYPES = { html: 'text/html; charset=utf-8', css: 'text/css', js: 'text/javascript', woff2: 'font/woff2' };
const srv = http.createServer((q, r) => { const f = path.join(HERE, decodeURIComponent(q.url.split('?')[0])); if (!f.startsWith(HERE) || !fs.existsSync(f)) { r.writeHead(404); return r.end(); } r.writeHead(200, { 'Content-Type': TYPES[f.split('.').pop()] || 'application/octet-stream' }); r.end(fs.readFileSync(f)); });
let count = 0, wrong = 0; const is = (what, ok, saw) => { count++; if (!ok) { wrong++; console.log('WRONG', what, saw === undefined ? '' : JSON.stringify(saw)); } };

const errors = [], outside = new Set(), posts = [];
async function open(b, w, h, touch = false) {
  const c = await b.newContext({ viewport: { width: w, height: h }, deviceScaleFactor: touch ? 2 : 1, isMobile: touch, hasTouch: touch, locale: 'en-US', acceptDownloads: true });
  const p = await c.newPage(); p.setDefaultTimeout(process.env.SITE ? 40000 : 8000); p.on('pageerror', e => errors.push(e.message));
  p.on('request', r => { const u = r.url(); if (r.method() !== 'GET') posts.push(u); if (!u.startsWith(B) && !/^(blob|data):/.test(u)) outside.add(u); });
  const first = await p.goto(PAGE); if (first.status() === 403) throw new Error('the hosting shows robots a check page first. Test the bare file or the test site instead; people do not see it'); await p.evaluate(() => document.fonts.ready); return p;
}
const step = p => p.locator('#where').innerText(), next = p => p.click('#next'), errs = p => p.locator('.err:visible').allInnerTexts();
const wide = p => p.evaluate(() => document.documentElement.scrollWidth - innerWidth);
async function scribble(p) {
  await p.locator('#ink').scrollIntoViewIfNeeded(); const r = await p.locator('#ink').boundingBox(); await p.mouse.move(r.x + r.width * .15, r.y + r.height * .6); await p.mouse.down();
  for (let i = 1; i <= 40; i++) await p.mouse.move(r.x + r.width * (.15 + i * .016), r.y + r.height * (.55 + .25 * Math.sin(i / 2.2))); await p.mouse.up();
}
async function pdf(p, name) {
  const [d] = await Promise.all([p.waitForEvent('download'), p.click('#save')]); const f = path.join(OUT, name + '.pdf'); await d.saveAs(f);
  const text = execFileSync('pdftotext', ['-raw', '-enc', 'UTF-8', f, '-'], { encoding: 'utf8' }); return { text, flat: text.replace(/\s+/g, ' '), pages: text.split('\f').length - 1, size: fs.statSync(f).size, file: d.suggestedFilename() };
}
const file = (name, mimeType, buffer) => ({ name, mimeType, buffer });

(async () => {
  await new Promise(ok => srv.listen(PORT, '127.0.0.1', ok)); const b = await chromium.launch({ channel: 'chrome' }).catch(() => chromium.launch());
  // A tab that dies is not a wrong answer of the form: say why, so nobody has to guess (oom = this computer is out of memory).
  const watch = await b.newBrowserCDPSession(); await watch.send('Target.setDiscoverTargets', { discover: true });
  watch.on('Target.targetCrashed', e => console.log(`TAB CRASHED: ${e.status}, code ${e.errorCode}, free memory ${Math.round(require('os').freemem() / 1e6)} MB`));
  const saved = [], parts = {
    /* 1. Wrong and empty answers, desktop */
    'wrong answers': async () => {
      let p, d;
    p = await open(b, 1366, 900);
    await p.screenshot({ path: OUT + '/desktop-empty.png', fullPage: true });
    await next(p); is('empty step stays', await step(p) === 'Step 1 of 4', await step(p)); is('every empty field says why', (await errs(p)).length === 7, await errs(p));
    is('first wrong field has the focus', await p.evaluate(() => document.activeElement.id) === 'biz');
    await p.fill('#biz', '   '); await next(p); is('spaces are not a name', (await errs(p)).length === 7);
    await p.fill('#biz', 'A <b>&amp; "Sons"</b> O’Neil'); is('error goes away while typing', (await errs(p)).length === 6);
    is('typed code stays text', (await p.locator('#copy dd').first().innerText()) === 'A <b>&amp; "Sons"</b> O’Neil');
    await p.selectOption('#work', 'Roofing'); await p.fill('#street', '1 Road'); await p.fill('#city', 'Akron'); await p.selectOption('#state', 'OH');
    await p.fill('#zip', '4410'); await p.fill('#phone', '555-0142'); await next(p); is('short ZIP and phone refused', (await errs(p)).length === 2, await errs(p));
    await p.fill('#zip', '44101-1234'); await p.fill('#phone', '+1 (216) 555-0142 x12'); await next(p); is('step 2', await step(p) === 'Step 2 of 4', await errs(p));
    await p.fill('#who', 'Dana'); for (const m of ['dana', 'dana@x', 'a b@x.com', 'dana@@x.com']) { await p.fill('#mail', m); await next(p); is('email refused: ' + m, (await errs(p)).some(t => /email/.test(t))); }
    await p.goBack(); is('browser Back goes one step back', await step(p) === 'Step 1 of 4'); is('answers are still there', await p.inputValue('#zip') === '44101-1234');
    await p.goForward(); is('and forward again', await step(p) === 'Step 2 of 4');
    await p.context().close();

    },
    /* 2. The example, drawn signature, certificate picture, sent twice */
    'example': async () => {
      let p, d;
    p = await open(b, 1366, 900); await p.click('#example'); await p.waitForFunction(() => /Added/.test(document.getElementById('cert-says').textContent));
    await p.screenshot({ path: OUT + '/desktop-example.png', fullPage: true });
    for (let i = 2; i <= 4; i++) { await next(p); is('example passes to step ' + i, await step(p) === `Step ${i} of 4`, await errs(p)); }
    await next(p); is('no signature, no yes: refused', (await errs(p)).length === 2, await errs(p));
    const r = await p.locator('#ink').boundingBox(); await p.mouse.click(r.x + 80, r.y + 50); await p.check('#agree'); await next(p); is('a stray tap is not a signature', (await errs(p)).length === 1, await errs(p));
    await p.click('#wipe'); await scribble(p); is('office copy counts to full', /10 of 10/.test(await p.locator('#count').innerText()), await p.locator('#count').innerText());
    await p.screenshot({ path: OUT + '/desktop-signed.png', fullPage: true });
    await p.evaluate(() => { const f = document.getElementById('form'); f.requestSubmit(); f.requestSubmit(); }); await p.waitForSelector('#done:visible');
    await p.screenshot({ path: OUT + '/desktop-done.png', fullPage: true });
    d = await pdf(p, 'example'); is('two pages', d.pages === 2, d.pages); is('file name', /^account-application-HC-\d{8}-\d{4}\.pdf$/.test(d.file), d.file);
    for (const t of ['Example Framing LLC', '120 Sample Street, Cleveland, OH 44101', '(216) 555-0142', 'dana@example.com', 'Luis Ortega', 'Sam Reed', 'Example Tool Rental', 'Exempt, certificate attached', 'Dana Miller, Owner', 'Page 2 of 2']) is('in the PDF: ' + t, d.flat.includes(t));
    const [tab] = await Promise.all([p.context().waitForEvent('page'), p.click('#open')]); is('PDF opens in a new tab', /^blob:|^$|about:blank|^:/.test(tab.url()), tab.url()); await tab.close();
    await p.click('#again'); await p.waitForFunction(() => document.getElementById('where').textContent === 'Step 1 of 4'); is('start again is empty', await p.inputValue('#biz') === '' && !(await p.locator('#done').isVisible()));
    await p.context().close();

    },
    /* 3. Longest and foreign names, typed signature, files that are not what they say */
    'names and files': async () => {
      let p, d;
    p = await open(b, 1366, 900); await p.click('#example'); await p.waitForFunction(() => /Added/.test(document.getElementById('cert-says').textContent));
    const long = 'Wolfeschlegelsteinhausenbergerdorff'.repeat(3).slice(0, 90); await p.fill('#biz', long); await next(p); await p.fill('#who', 'Łukasz Żółć 李小龍'); await p.fill('#buyers', Array.from({ length: 20 }, (_, i) => 'Buyer Number ' + i).join('\n')); await next(p);
    const bad = async (what, f, words) => { await p.setInputFiles('#cert', f); await p.waitForFunction(() => document.querySelector('#cert-f .err'), null, { timeout: 6000 }).catch(() => {}); const e = await errs(p); is(what, e.length === 1 && words.test(e[0]), e); is(what + ': not kept', !/attached/.test(await p.locator('#copy').innerText())); };
    await bad('a program called photo.jpg', file('photo.jpg', 'image/jpeg', Buffer.from('MZ' + 'x'.repeat(500))), /JPG, PNG/);
    await bad('half a photo', file('half.jpg', 'image/jpeg', Buffer.concat([Buffer.from([0xff, 0xd8, 0xff, 0xe0]), Buffer.alloc(900, 7)])), /can't be read/);
    await bad('a broken PDF', file('x.pdf', 'application/pdf', Buffer.from('%PDF-1.7\nbroken')), /locked or damaged/);
    await bad('an empty file', file('x.png', 'image/png', Buffer.alloc(0)), /JPG, PNG/);
    await bad('11 MB', file('big.jpg', 'image/jpeg', Buffer.alloc(11 * 1024 * 1024, 1)), /10 MB/);
    await next(p); is('exempt without certificate stays', await step(p) === 'Step 3 of 4');
    const lib = require(path.join(HERE, 'samples/account-form/lib/pdf-lib-1.17.1.min.js')), mk = async n => { const x = await lib.PDFDocument.create(); for (let i = 0; i < n; i++) x.addPage([400, 300]).drawText('Certificate page ' + (i + 1), { x: 40, y: 150 }); return Buffer.from(await x.save()); };
    await bad('6 page PDF', file('six.pdf', 'application/pdf', await mk(6)), /5 pages/);
    await p.setInputFiles('#cert', file('cert.pdf', 'application/pdf', await mk(2))); await p.waitForFunction(() => /Added: cert.pdf/.test(document.getElementById('cert-says').textContent)); await next(p); is('good PDF passes', await step(p) === 'Step 4 of 4', await errs(p));
    await p.click('#sign-type'); await p.fill('#typed', 'D'); await p.check('#agree'); await next(p); is('one letter is not a signature', (await errs(p)).length === 1);
    await p.fill('#typed', 'Łukasz Żółć'); await next(p); await p.waitForSelector('#done:visible'); d = await pdf(p, 'long-names');
    const bold = await (await lib.PDFDocument.create()).embedFont('Helvetica-Bold'), parts = d.text.split(/\r?\n/).map(t => t.replace(/^Business\s*/, '').trim()).filter(t => t.length > 5 && long.includes(t));
    is('long name stays inside the page', parts.length > 1 && parts.every(t => bold.widthOfTextAtSize(t, 11) <= 612 - 108 - 110), parts.map(t => Math.round(bold.widthOfTextAtSize(t, 11))));
    is('long name complete in the PDF', d.text.replace(/\s/g, '').includes(long), d.text.slice(0, 600)); is('20 buyers all there', d.flat.includes('Buyer Number 19')); is('their PDF is added', d.flat.includes('Certificate page 2'), d.pages); is('page numbers fit', d.flat.includes(`Page 1 of ${d.pages}`), d.pages);
    await p.context().close();

    },
    /* 4. No certificate; library can't load, then can */
    'no certificate': async () => {
      let p, d;
    p = await open(b, 1366, 900); await p.click('#example'); await p.waitForFunction(() => /Added/.test(document.getElementById('cert-says').textContent)); await next(p); await next(p); await p.check('[name=tax][value=No]'); is('certificate question goes away', !(await p.locator('#cert-f').isVisible())); await next(p);
    await scribble(p); await p.check('#agree'); await next(p); await p.waitForSelector('#done:visible'); d = await pdf(p, 'no-certificate'); is('one page, no certificate', d.pages === 1 && d.flat.includes('Charge sales tax'), d.pages); await p.context().close();
    const c = await b.newContext(); p = await c.newPage(); p.on('pageerror', e => errors.push(e.message)); await p.route('**/pdf-lib-*.min.js', r => r.abort()); await p.goto(PAGE); await p.click('#example'); await next(p); await next(p); await p.check('[name=tax][value=No]'); await next(p);
    await scribble(p); await p.check('#agree'); await next(p); await p.waitForSelector('#stop:visible'); is('no connection: plain words', /try again/.test(await p.locator('#stop').innerText())); await p.unroute('**/pdf-lib-*.min.js'); await next(p); await p.waitForSelector('#done:visible'); is('second try works', true); await c.close();

    },
    /* 5. Phones and tablets: nothing wider than the screen, buttons big enough, touch signature */
    'screens': async () => {
      let p, d;
    await Promise.all([[320, 640], [390, 844], [768, 1024], [900, 700], [1024, 768]].map(async ([w, h]) => {
      const p = await open(b, w, h, w < 1000); is(`${w}: not too wide`, await wide(p) <= 0, await wide(p)); await p.tap('#example').catch(() => p.click('#example')); await p.waitForFunction(() => /Added/.test(document.getElementById('cert-says').textContent));
      for (let i = 1; i <= 4; i++) {
        is(`${w} step ${i}: not too wide`, await wide(p) <= 0, await wide(p));
        const small = await p.evaluate(() => [...document.querySelectorAll('button,a,input:not([type=radio]):not([type=checkbox]),select,.pick')].filter(x => x.offsetParent && x.getBoundingClientRect().height < 43).map(x => x.id || x.className)); is(`${w} step ${i}: big enough to tap`, !small.length, small);
        if (w === 390) await p.screenshot({ path: `${OUT}/phone-${i}.png`, fullPage: true }); if (i < 4) await next(p);
      }
      await scribble(p); await p.check('#agree'); if (w === 390) await p.screenshot({ path: `${OUT}/phone-signed.png`, fullPage: true }); await next(p); await p.waitForSelector('#done:visible'); is(`${w} done: not too wide`, await wide(p) <= 0); if (w === 390) await p.screenshot({ path: `${OUT}/phone-done.png`, fullPage: true }); if (w === 320) { d = await pdf(p, 'phone'); is('phone PDF', d.pages === 2); }
      await p.context().close();
    }));

    },
    /* 6. Keyboard only */
    'keyboard': async () => {
      let p, d;
    p = await open(b, 1366, 900); await p.click('#example'); await p.waitForFunction(() => /Added/.test(document.getElementById('cert-says').textContent)); for (let i = 0; i < 3; i++) { await p.focus('#next'); await p.keyboard.press('Enter'); }
    await p.focus('#sign-type'); await p.keyboard.press('Enter'); await p.keyboard.type('Dana Miller'); await p.focus('#agree'); await p.keyboard.press('Space'); await p.focus('#next'); await p.keyboard.press('Enter'); await p.waitForSelector('#done:visible'); is('keyboard only works', true);

    saved.push(await p.evaluate(() => localStorage.length + sessionStorage.length + document.cookie.length));
    },
  };
  const only = process.argv[2], t0 = Date.now();
  // The small test server for WordPress answers one request at a time, so there the parts take turns.
  const todo = Object.entries(parts).filter(([n]) => !only || n === only), all = process.env.SITE ? async run => { for (const x of todo) await run(x); } : run => Promise.all(todo.map(run));
  await all(([n, run]) => run().catch(e => { wrong++; console.log('STOPPED in', n + ':', e.message.split('\n').slice(0, 6).join('\n')); }));
    /* 7. The promise on the page: nothing is sent or saved */
    is('nothing asked outside', !outside.size, [...outside]); is('nothing posted', !posts.length, posts);
    is('nothing saved', saved.every(n => n === 0), saved); is('no script errors', !errors.length, errors);
  await b.close(); srv.close(); console.log(`checks: ${count}  wrong: ${wrong}  seconds: ${Math.round((Date.now() - t0) / 1000)}`); process.exit(wrong ? 1 : 0);
})();
