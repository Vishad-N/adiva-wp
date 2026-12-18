"""Pull the live store's products into the local preview - DEVELOPMENT ONLY.

    python dev-preview/fetch-live-products.py [store-url]

Reads the public WooCommerce Store API (no login, read-only) and writes
dev-preview/live-products.json. When that file exists, the preview router
shows these real products (photos hot-linked from the store) instead of the
illustrated demo catalogue. Delete the file to go back to the demo.

The live products currently have no categories, so this guesses them from
the product names, only so the preview's category rows have something in
them. Assign real categories in WooCommerce -> Products.
"""

import html
import json
import re
import sys
import urllib.request
from pathlib import Path

STORE = (sys.argv[1] if len(sys.argv) > 1 else "https://creative-deepskyblue-eel-22.hostingersite.com").rstrip("/")
OUT = Path(__file__).with_name("live-products.json")

# Name keyword -> theme category slugs (see inc/menus.php).
RULES = [
    (r"\bpouch\b", ["pouches"]),
    (r"coin", ["beaded-coin-pouches"]),
    (r"\btote\b", ["totes"]),
    (r"crochet|granny|macrame", ["macrame-bags"]),
    (r"raffia|jute", ["raffia-collection"]),
    (r"sling|crossbody|cross body", ["crossbody-bags"]),
    (r"clutch|envelope|evening", ["clutches", "special-occasion"]),
    (r"shoulder|hobo", ["shoulder-bags"]),
    (r"backpack", ["leather-bags"]),
    (r"suede|leather", ["leather-bags"]),
    (r"beaded|sequin", ["beaded-collection"]),
    (r"evil eye", ["evil-eye-collection"]),
    (r"floral|flower|bloom|sunflower|garden", ["floral-print"]),
]


def money(minor: str, unit: int) -> float:
    return int(minor or 0) / (10 ** unit)


def clean(text: str) -> str:
    return html.unescape(re.sub(r"<[^>]+>", " ", text or "")).strip()


def main() -> None:
    req = urllib.request.Request(
        f"{STORE}/wp-json/wc/store/v1/products?per_page=100",
        headers={"User-Agent": "adiva-theme-preview"},
    )
    with urllib.request.urlopen(req, timeout=30) as r:
        data = json.load(r)

    out = []
    for i, p in enumerate(data):  # API order: newest first
        pr = p["prices"]
        unit = pr["currency_minor_unit"]
        price = money(pr["price"], unit)
        regular = money(pr["regular_price"], unit)
        name = clean(p["name"])
        lname = name.lower()
        cats = ["handbags"] + [c["slug"] for c in p.get("categories", [])]
        for pattern, slugs in RULES:
            if re.search(pattern, lname):
                cats += slugs
        if i < 16:
            cats.append("new")
        if i % 3 == 0:
            cats.append("best-sellers")
        images = [img.get("thumbnail") or img["src"] for img in p["images"]] or [""]
        out.append({
            "slug": p["slug"],
            "title": name,
            "price": price,
            "regular_price": regular if regular > price else 0.0,
            "on_sale": regular > price,
            "rating": float(p.get("average_rating") or 0),
            "rating_count": int(p.get("review_count") or 0),
            "image": images[0],
            "image_alt": p["images"][0].get("alt") or name if p["images"] else name,
            "gallery": [img["src"] for img in p["images"]],
            "categories": sorted(set(cats)),
            "in_stock": bool(p["is_in_stock"]),
            "short": clean(p["short_description"]),
            "description": p["description"],
            "date": len(data) - i,
            "currency_symbol": pr["currency_symbol"],
        })

    OUT.write_text(json.dumps(out, ensure_ascii=False, indent=1), encoding="utf-8")
    print(f"{len(out)} products -> {OUT}")


if __name__ == "__main__":
    main()
