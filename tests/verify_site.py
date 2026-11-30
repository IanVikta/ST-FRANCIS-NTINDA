"""Static quality gate for the public St. Francis website. Run from any directory."""
from pathlib import Path
from urllib.parse import urlsplit, unquote
from bs4 import BeautifulSoup
import re
import subprocess
import tempfile
import sys

root = Path(__file__).resolve().parents[1]
files = sorted(root.glob('*.html'))
failures = []
warn = []
script_count = 0
print(f'Checking {len(files)} public website pages...')
for page in files:
    html = page.read_text(encoding='utf-8')
    soup = BeautifulSoup(html, 'html.parser')
    title = soup.title.get_text(' ', strip=True) if soup.title else ''
    if not title: failures.append(f'{page.name}: missing title')
    if not soup.select_one('meta[name="description"]'): failures.append(f'{page.name}: missing description')
    if not soup.select_one('link[href^="assets/css/premium.css"]'): failures.append(f'{page.name}: design system missing')
    skip = soup.select_one('a.skip-link')
    if not skip or not soup.select_one(skip['href']): failures.append(f'{page.name}: skip link does not resolve')
    if not soup.select_one('button.mobile-nav-toggle[aria-expanded]'): failures.append(f'{page.name}: mobile nav missing aria expanded')
    if not soup.select_one('#navmenu a.login-btn[href="application-form.html"]'): failures.append(f'{page.name}: admissions CTA missing')
    for img in soup.select('img'):
        if not img.has_attr('alt'): failures.append(f'{page.name}: image missing alt')
    page_ids = {node['id'] for node in soup.select('[id]')}
    for el in soup.select('[href], [src]'):
        raw = el.get('href', el.get('src', ''))
        if not raw or raw.startswith(('mailto:', 'tel:', '//')): continue
        url = urlsplit(raw)
        if url.scheme: continue
        if raw.startswith('#'):
            if raw != '#' and raw[1:] not in page_ids: failures.append(f'{page.name}: missing anchor {raw}')
            continue
        asset = root / unquote(url.path).lstrip('/')
        if not asset.exists(): failures.append(f'{page.name}: missing local asset {raw}')
    for i, script in enumerate(soup.select('script:not([src])')):
        code = script.string or script.get_text()
        if not code.strip() or script.get('type') not in (None, 'text/javascript', 'module'): continue
        with tempfile.NamedTemporaryFile(suffix='.mjs', mode='w', encoding='utf-8', delete=False) as tmp:
            tmp.write(code)
            tmp_name = tmp.name
        try:
            proc = subprocess.run(['node', '--check', tmp_name], capture_output=True, text=True)
            script_count += 1
            if proc.returncode: failures.append(f'{page.name} inline script #{i}: {proc.stderr.strip()[:180]}')
        finally: Path(tmp_name).unlink(missing_ok=True)

index = (root / 'index.html').read_text(encoding='utf-8')
if 'preload="none"' not in index or 'data-src="assets/img/St. Francis Ntinda The Journey.mp4"' not in index:
    failures.append('Home video should only download on interaction')
for name in ('admin/login.html', 'admin/dashboard.html'):
    if 'quickFillBtn' in (root / name).read_text(): failures.append(f'Unsafe credential auto-fill found in {name}')
for name in ('admissions.html','application-form.html','assets/js/main.js'):
    if 'localStorage.setItem(storeKey' in (root/name).read_text(): failures.append(f'Private visitor data cache in {name}')
for name in ['admissions','messages','inquiries','tours','newsletter']:
    if (root/'data'/f'{name}.json').read_text().strip() != '[]':failures.append(f'Unexpected private test records in {name}.json')
try:
    import tinycss2
    for name in ('assets/css/premium.css','assets/css/gallery.css'):
        parsed = tinycss2.parse_stylesheet((root/name).read_text(), skip_comments=True, skip_whitespace=True)
        errors = [x for x in parsed if x.type == 'error']
        if errors:failures.append(f'{name} CSS parse failed: {errors[0]}')
except ImportError:
    warn.append('tinycss2 not available; skipped CSS syntax parse')
for php in list((root/'admin').glob('*.php'))+list((root/'forms').glob('*.php'))+list((root/'events').glob('*.php')):
    check=subprocess.run(['php','-l',str(php)],capture_output=True,text=True)
    if check.returncode:failures.append(f'{php.relative_to(root)}: PHP parse failed')
print(f'Checked: {len(files)} public pages, {script_count} inline scripts, local assets, CSS, PHP and security checks')
for msg in warn:print('NOTE:',msg)
if failures:
    for issue in failures:print('FAIL:',issue)
    print(f'{len(failures)} failure(s)')
    sys.exit(1)
print('PASS — automated static validation succeeded')
