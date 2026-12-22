"""Admin + WooCommerce end-to-end test against a local WordPress. Usage: python tests/e2e_admin.py BASE_URL"""
import subprocess, sys, pathlib
from playwright.sync_api import sync_playwright

BASE = sys.argv[1]
WP = ["php", "/tmp/wp-cli.phar", "--path=/tmp/wp"]
OUT = pathlib.Path(__file__).resolve().parent.parent / "test-results"
CSV = "size,chest_min,chest_max,waist_min,waist_max,hip_min,hip_max\n36,78,82,60,64,86,90\n38,82,86,64,68,90,94\n40,86,90,68,72,94,98"
ok = True
with sync_playwright() as p:
    b = p.chromium.launch(); pg = b.new_page(viewport={"width": 1200, "height": 1000}); errs = []
    pg.on("pageerror", lambda e: errs.append(str(e)))
    pg.goto(f"{BASE}/wp-login.php"); pg.fill("#user_login", "admin"); pg.fill("#user_pass", "admin"); pg.click("#wp-submit")
    pg.goto(f"{BASE}/wp-admin/options-general.php?page=sizematch")
    n = pg.locator("fieldset").count()
    last = pg.locator("fieldset").nth(n - 1)
    last.locator("input[type=text]").fill("Dresses")
    last.locator("textarea").fill(CSV)
    pg.click("#submit")
    saved = pg.inner_text(".wrap")
    print("admin save:", "dresses" in saved, "| notices:", [t for t in pg.locator(".notice").all_inner_texts()][:3])
    ok &= 'sizematch chart="dresses"' in saved
    pg.screenshot(path=str(OUT / "admin_settings.png"), full_page=True)
    # WooCommerce product with chart selected through the product editor field
    pid = subprocess.run(WP + ["wc", "product", "create", "--name=Test Dress", "--regular_price=50", "--user=admin", "--porcelain"],
                         capture_output=True, text=True).stdout.strip()
    pg.goto(f"{BASE}/wp-admin/post.php?post={pid}&action=edit")
    pg.select_option("#_sizematch_chart", "dresses")
    pg.click("#publish")
    pg.wait_for_load_state()
    meta = subprocess.run(WP + ["post", "meta", "get", pid, "_sizematch_chart"], capture_output=True, text=True).stdout.strip()
    print("product meta saved:", meta); ok &= meta == "dresses"
    pg.goto(f"{BASE}/?p={pid}")
    tab = pg.locator("a[href='#tab-sizematch']")
    print("product tab present:", tab.count() == 1); ok &= tab.count() == 1
    if tab.count():
        tab.click()
        pg.fill("#tab-sizematch input[name=chest]", "84"); pg.fill("#tab-sizematch input[name=waist]", "66"); pg.fill("#tab-sizematch input[name=hip]", "92")
        pg.click("#tab-sizematch .sizematch-btn")
        res = pg.inner_text("#tab-sizematch .sizematch-result"); print("tab result:", res.splitlines()[0]); ok &= "38" in res
        pg.locator("#tab-sizematch").screenshot(path=str(OUT / "woocommerce_tab.png"))
    print("JS errors:", errs); ok &= not errs
    b.close()
sys.exit(0 if ok else 1)
