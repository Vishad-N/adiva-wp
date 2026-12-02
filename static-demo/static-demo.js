/**
 * Static demo only. Replaces what PHP does on a live site: search, sorting and
 * price filtering. Loads before main.js so the cards it renders get all the
 * normal interactions. Data comes from /static-demo/catalog.js (generated).
 */
(function () {
	'use strict';

	var $ = function (sel) { return document.querySelector(sel); };

	// No server to receive the newsletter form: never send the address anywhere.
	document.addEventListener('submit', function (e) {
		if (!e.target.matches('.newsletter__form')) { return; }
		e.preventDefault();
		var toast = $('.toast');
		toast.textContent = 'Demo site: newsletter sign-up is not connected.';
		toast.hidden = false;
		setTimeout(function () { toast.hidden = true; }, 3200);
	});

	var C = window.ADIVA_CATALOG;
	var host = $('.collection');
	if (!C || !host) { return; }

	var params = new URLSearchParams(location.search);
	var path = location.pathname.replace(/page\/\d+\/?$/, '').replace(/\/?$/, '/');
	var isSearch = path === '/search/';
	var term = (params.get('s') || '').trim();
	var orderby = params.get('orderby') || '';
	var min = parseFloat(params.get('min_price')) || 0;
	var max = parseFloat(params.get('max_price')) || 0;

	// Page 2+ of a collection must re-sort from page 1, like the live theme's links.
	var form = $('.toolbar__sort');
	if (form) { form.action = path; }

	if (!isSearch && !orderby && !min && !max) { return; } // the pre-rendered page is already right

	var cat = (path.match(/^\/product-category\/([^/]+)\//) || [])[1];
	var order = C.orders[orderby] || C.orders.menu_order;
	var ids = order.filter(function (id) {
		var p = C.products[id];
		return (!cat || (C.categories[cat] || []).indexOf(id) > -1) &&
			(!min || p.price >= min) && (!max || p.price <= max) &&
			(!term || p.text.indexOf(term.toLowerCase()) > -1);
	});

	// Grid (all matches at once, so no paging) or the empty state.
	host.querySelectorAll('.product-grid, .load-more, .empty-state').forEach(function (el) { el.remove(); });
	host.insertAdjacentHTML('beforeend', ids.length
		? '<ul class="product-grid" role="list" data-grid>' + ids.map(function (id) { return C.products[id].html; }).join('') + '</ul>'
		: C.empty);

	$('.toolbar__count').textContent = ids.length === 1 ? '1 product' : 'Showing ' + ids.length + ' of ' + ids.length + ' products';

	if (isSearch) {
		var title = term ? 'Results for “' + term + '”' : 'Search';
		$('.collection-title').textContent = title;
		$('.breadcrumb [aria-current]').textContent = title;
		document.querySelectorAll('.search-form__input').forEach(function (i) { i.value = term; });
	}

	// Keep search / price / sort together as the visitor changes one of them.
	if (orderby) { form.elements.orderby.value = orderby; }
	form.querySelectorAll('input[type="hidden"]').forEach(function (i) { i.remove(); });
	params.forEach(function (v, k) {
		if (['s', 'post_type', 'min_price', 'max_price'].indexOf(k) < 0) { return; }
		var i = document.createElement('input');
		i.type = 'hidden';
		i.name = k;
		i.value = v;
		form.appendChild(i);
	});

	var base = new URLSearchParams(params);
	base.delete('min_price');
	base.delete('max_price');
	document.querySelectorAll('.filter-list a[href*="_price="]').forEach(function (a) {
		var own = new URL(a.href).searchParams;
		var next = new URLSearchParams(base);
		own.forEach(function (v, k) { if (/_price$/.test(k)) { next.set(k, v); } });
		a.href = path + '?' + next;
		var on = (parseFloat(own.get('min_price')) || 0) === min && (parseFloat(own.get('max_price')) || 0) === max;
		a.classList.toggle('is-active', on);
		if (on) { a.setAttribute('aria-current', 'true'); }
	});
	if (min || max) {
		var clear = document.createElement('a');
		clear.className = 'link-underline';
		clear.href = path + (base.toString() ? '?' + base : '');
		clear.textContent = 'Clear price filter';
		$('.filter-group').appendChild(clear);
		$('.toolbar__filter').insertAdjacentHTML('beforeend', '<span class="toolbar__dot" aria-label="filters active"></span>');
	}
})();
