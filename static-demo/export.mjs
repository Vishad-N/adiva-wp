/**
 * Export the local preview to plain files in public/ for Vercel.
 *   node static-demo/export.mjs        (needs PHP 8+ on PATH and Node 18+)
 */
import { spawn } from 'node:child_process';
import { cp, mkdir, rm, writeFile } from 'node:fs/promises';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const out = path.join(root, 'public');
const port = 8097;
const origin = `http://127.0.0.1:${port}`;

const php = spawn('php', ['-S', `127.0.0.1:${port}`, '-t', root, 'dev-preview/router.php'], { cwd: root, stdio: 'ignore' });
const get = async (p) => { const r = await fetch(origin + p); return { status: r.status, html: await r.text() }; };
const decode = (s) => s.replace(/&quot;/g, '"').replace(/&#0?39;/g, "'").replace(/&lt;/g, '<').replace(/&gt;/g, '>').replace(/&amp;/g, '&');

const cards = (html) => {
	const grid = html.match(/<ul class="product-grid"[\s\S]*?<\/ul>/)?.[0] ?? '';
	return [...grid.matchAll(/<li class="product-grid__item">[\s\S]*?<\/li>/g)]
		.map(([li]) => ({ li, data: JSON.parse(decode(li.match(/data-product="([^"]*)"/)[1])) }));
};
async function allCards(base, query = '') {
	const list = [];
	const total = Number((await get(base + query)).html.match(/of (\d+) products/)?.[1] ?? 0);
	for (let n = 1; n <= Math.max(1, Math.ceil(total / 12)); n++) {
		list.push(...cards((await get(`${base}${n > 1 ? `page/${n}/` : ''}${query}`)).html));
	}
	return list;
}

function transform(html, p) {
	if (/Fatal error|<b>(Warning|Notice|Deprecated)<\/b>/.test(html)) throw new Error(`PHP error on ${p}`);
	const catalog = html.includes('class="container collection"') ? '<script defer src="/static-demo/catalog.js"></script>\n' : '';
	return html
		// Search gets its own page because there is no server to read /?s=
		.replace(/(<form role="search"[^>]*action=")[^"]*"/g, '$1/search/"')
		.replace(/href="[^"]*\/\?s=/g, 'href="/search/?s=')
		.replace(/(<form class="newsletter__form"[^>]*action=")[^"]*"/g, '$1#"')
		.replaceAll(origin, '')
		.replace(/<script[^>]+src="[^"]*main\.js/, (m) => `${catalog}<script defer src="/static-demo/static-demo.js"></script>\n${m}`);
}
async function save(p, html) {
	const file = path.join(out, p.endsWith('/') ? `${p}index.html` : p);
	await mkdir(path.dirname(file), { recursive: true });
	await writeFile(file, transform(html, p));
}

try {
	for (let i = 0; ; i++) {
		try { await get('/'); break; } catch (e) { if (i > 40) throw e; await new Promise((r) => setTimeout(r, 150)); }
	}
	await rm(out, { recursive: true, force: true });
	await cp(path.join(root, 'assets'), path.join(out, 'assets'), { recursive: true });

	// Crawl every internal link.
	const queue = ['/', '/shop/'];
	const seen = new Set(queue);
	const broken = [];
	const categories = {};
	while (queue.length) {
		const p = queue.shift();
		const { status, html } = await get(p);
		if (status !== 200) { broken.push(p); continue; }
		await save(p, html);
		const cat = p.match(/^\/product-category\/([^/]+)\/$/)?.[1];
		if (cat) categories[cat] = (await allCards(p)).map((c) => c.data.id);
		for (const [, href] of html.matchAll(/href="([^"#]+)"/g)) {
			const u = new URL(decode(href), origin + p);
			if (u.origin !== origin || u.search || /^\/(assets|wp-)/.test(u.pathname)) continue;
			const next = u.pathname.replace(/\/?$/, '/');
			if (!seen.has(next)) { seen.add(next); queue.push(next); }
		}
	}

	// Sort orders are recorded from the theme itself, so they match PHP exactly.
	const shop = (await get('/shop/')).html;
	const keys = [...shop.match(/<select name="orderby"[\s\S]*?<\/select>/)[0].matchAll(/value="([^"]+)"/g)].map((m) => m[1]);
	const orders = {};
	const products = {};
	for (const k of new Set(['menu_order', ...keys])) {
		const list = await allCards('/shop/', `?orderby=${k}`);
		orders[k] = list.map((c) => c.data.id);
		for (const { li, data } of list) {
			const amounts = [...decode(data.price.replace(/<[^>]+>/g, ' ')).matchAll(/\$\s*([\d.,]+)/g)].map((m) => Number(m[1].replace(/,/g, '')));
			// On sale, the current price is always the lower of the two shown.
			products[data.id] ??= { price: Math.min(...amounts), text: `${data.title} ${data.short}`.toLowerCase(), html: li.replaceAll(origin, '') };
		}
	}
	const empty = (await get('/?s=zzzz-no-match')).html.match(/<div class="empty-state">[\s\S]*?<\/div>/)[0].replaceAll(origin, '');
	await mkdir(path.join(out, 'static-demo'), { recursive: true });
	await writeFile(path.join(out, 'static-demo/catalog.js'), `window.ADIVA_CATALOG=${JSON.stringify({ orders, categories, products, empty })};\n`);
	await cp(path.join(root, 'static-demo/static-demo.js'), path.join(out, 'static-demo/static-demo.js'));
	await save('/search/', (await get('/?s=')).html);
	await save('/404.html', (await get('/no-such-page/')).html);

	console.log(`${seen.size - broken.length} pages, ${Object.keys(products).length} products, orders: ${Object.keys(orders).join(', ')}`);
	console.log('broken links:', broken.length ? broken.join(' ') : 'none');
	console.log('prices:', Object.values(products).map((p) => p.price).join(' '));
} finally {
	php.kill();
}
