"""End-to-end test against a local WordPress (see TESTING.md). Usage: python tests/e2e.py BASE_URL PAGE_ID"""
import subprocess, sys, pathlib
from playwright.sync_api import sync_playwright

BASE, PAGE = sys.argv[1], sys.argv[2]
WP = ["php", "/tmp/wp-cli.phar", "--path=/tmp/wp"]
OUT = pathlib.Path(__file__).resolve().parent.parent / "test-results"
CASES = [
    ("empty", {}),
    ("hw_only", {"height": 168, "weight": 62}),
    ("overlap", {"height": 164, "weight": 56}),
    ("body_first", {"chest": 100, "waist": 84, "height": 165, "weight": 60}),
    ("closest", {"chest": 97, "waist": 79}),
    ("outside", {"chest": 140}),
]
fails = 0
with sync_playwright() as p:
    b = p.chromium.launch()
    for loc in ["en_US", "fa_IR", "fr_FR"]:
        subprocess.run(WP + ["option", "update", "WPLANG", "" if loc == "en_US" else loc], capture_output=True)
        pg = b.new_page(viewport={"width": 900, "height": 900})
        errors, requests = [], []
        pg.on("pageerror", lambda e: errors.append(str(e)))
        pg.on("console", lambda m: m.type == "error" and errors.append(m.text))
        pg.goto(f"{BASE}/?page_id={PAGE}")
        pg.on("request", lambda r: requests.append(r.url))
        print(f"\n== {loc}  dir={pg.evaluate('document.documentElement.dir || getComputedStyle(document.body).direction')}")
        for name, vals in CASES:
            for f in ["height", "weight", "chest", "waist"]:
                pg.fill(f".sizematch input[name={f}]", "")
            for k, v in vals.items():
                pg.fill(f".sizematch input[name={k}]", str(v))
            pg.click(".sizematch-btn")
            txt = pg.inner_text(".sizematch-result").replace("\n", " | ")
            print(f"  {name}: {txt}")
            if not txt.strip(): fails += 1
            if name in ("body_first", "overlap"):
                pg.locator(".sizematch").screenshot(path=str(OUT / f"{loc}_{name}.png"))
        if errors: print("  JS errors:", errors); fails += 1
        if requests: print("  network requests after load:", requests); fails += 1
        else: print("  no network requests while sizing (privacy check ok)")
        pg.close()
    subprocess.run(WP + ["option", "update", "WPLANG", ""], capture_output=True)
    b.close()
sys.exit(1 if fails else 0)
