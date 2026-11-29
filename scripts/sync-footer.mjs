/**
 * Syncs the canonical footer partial (components/footer.html)
 * into every public HTML page in the project root.
 *
 * Usage: npm run sync:footer
 */
import fs from 'node:fs';
import path from 'node:path';

const root = process.cwd();
const partialPath = path.join(root, 'components', 'footer.html');
const footerPartial = fs.readFileSync(partialPath, 'utf8').trim();

const htmlFiles = fs.readdirSync(root).filter(f => f.endsWith('.html')).sort();
const markerRe = /<!--\s*SF-FOOTER:START\s*-->[\s\S]*?<!--\s*SF-FOOTER:END\s*-->/i;
const legacyFooterRe = /<footer\b[^>]*id=["']footer["'][^>]*>[\s\S]*?<\/footer>/i;

let updated = 0;
for (const file of htmlFiles) {
  const fullPath = path.join(root, file);
  const html = fs.readFileSync(fullPath, 'utf8');
  let next;

  if (markerRe.test(html)) {
    next = html.replace(markerRe, footerPartial);
  } else if (legacyFooterRe.test(html)) {
    next = html.replace(legacyFooterRe, footerPartial);
  } else {
    throw new Error(`Could not find footer marker or <footer id="footer"> in ${file}`);
  }

  fs.writeFileSync(fullPath, next, 'utf8');
  updated++;
}

console.log(`Synced components/footer.html into ${updated} public HTML pages.`);
