# Static demo (branch `vercel-static`)

A plain-HTML copy of the theme's demo preview, for sharing the design on Vercel.
It is not the store: the theme itself lives on `main` and needs WordPress + WooCommerce.

- `public/` — the generated site; this is all Vercel serves. Don't edit it by hand.
- `static-demo/export.mjs` — renders every page and records the catalogue.
- `static-demo/static-demo.js` — search, sort and price filters in the browser.
- `vercel.json` — serves `public/` with no build step, and asks search engines not to index the demo.

## Deploy

In Vercel, import the repository and set **Settings → Environments → Production → Branch Tracking**
to `vercel-static`. Leave the build settings alone; `vercel.json` covers them.

## Rebuild after changing the theme

```bash
git merge main
node static-demo/export.mjs   # PHP 8+ and Node 18+
git add -A && git commit -m "Rebuild static demo"
```

## Limits

Cart, checkout and account are placeholder pages, Add to Bag only shows a message, and the
newsletter form is disconnected. Sorted, filtered and searched results show all at once
instead of using Load More.
