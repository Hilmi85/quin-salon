// Membuat pembungkus CSS ikon SVG (mask) untuk halaman customer,
// menggantikan pemuatan webfont Font Awesome (lebih ringan, tanpa font swap).
import { readFile, writeFile } from 'node:fs/promises';
import { resolve } from 'node:path';

const root = process.cwd();
const svgRoot = resolve(root, 'public/assets/admin/extensions/@fortawesome/fontawesome-free/svgs');
const output = resolve(root, 'public/assets/customer/css/customer-icons.css');

// Nama kelas FA6 (yang dipakai di view) -> berkas SVG FA 5.15
const icons = {
    'arrow-down': 'solid/arrow-down',
    'arrow-down-wide-short': 'solid/sort-amount-down',
    'arrow-left': 'solid/arrow-left',
    'arrow-right': 'solid/arrow-right',
    'arrow-up': 'solid/arrow-up',
    'arrows-rotate': 'solid/sync-alt',
    'arrow-up-right-from-square': 'solid/external-link-alt',
    'bag-shopping': 'solid/shopping-bag',
    'bars': 'solid/bars',
    'box': 'solid/box',
    'calendar-days': 'solid/calendar-alt',
    'calendar-xmark': 'solid/calendar-times',
    'cart-shopping': 'solid/shopping-cart',
    'check': 'solid/check',
    'circle': 'solid/circle',
    'circle-check': 'solid/check-circle',
    'circle-exclamation': 'solid/exclamation-circle',
    'circle-info': 'solid/info-circle',
    'clock': 'solid/clock',
    'clock-rotate-left': 'solid/history',
    'crown': 'solid/crown',
    'envelope': 'solid/envelope',
    'facebook-f': 'brands/facebook-f',
    'gears': 'solid/cogs',
    'gift': 'solid/gift',
    'hand-sparkles': 'solid/hand-sparkles',
    'house': 'solid/home',
    'instagram': 'brands/instagram',
    'location-dot': 'solid/map-marker-alt',
    'magnifying-glass': 'solid/search',
    'minus': 'solid/minus',
    'mobile-screen': 'solid/mobile-alt',
    'plus': 'solid/plus',
    'quote-left': 'solid/quote-left',
    'rotate': 'solid/sync',
    'rotate-left': 'solid/undo',
    'shield-halved': 'solid/shield-alt',
    'shirt': 'solid/tshirt',
    'sliders': 'solid/sliders-h',
    'spa': 'solid/spa',
    'sparkles': 'solid/star',
    'star': 'solid/star',
    'tag': 'solid/tag',
    'tiktok': 'brands/tiktok',
    'trash': 'solid/trash',
    'triangle-exclamation': 'solid/exclamation-triangle',
    'user-group': 'solid/users',
    'wand-magic-sparkles': 'solid/magic',
    'warning': 'solid/exclamation-triangle',
    'whatsapp': 'brands/whatsapp',
    'xmark': 'solid/times',
};

const encode = (svg) =>
    svg
        .replace(/<!--[\s\S]*?-->/g, '')
        .replace(/\s+/g, ' ')
        .replace(/"/g, "'")
        .replace(/%/g, '%25')
        .replace(/#/g, '%23')
        .replace(/</g, '%3C')
        .replace(/>/g, '%3E')
        .trim();

const rules = [];
const widths = [];

for (const [name, file] of Object.entries(icons)) {
    const raw = await readFile(resolve(svgRoot, `${file}.svg`), 'utf8');
    const viewBox = raw.match(/viewBox="([\d.\s-]+)"/);
    if (!viewBox) throw new Error(`viewBox tidak ditemukan: ${file}`);
    const [, , w, h] = viewBox[1].trim().split(/\s+/).map(Number);
    const inner = raw.match(/<svg[^>]*>([\s\S]*)<\/svg>/)[1];
    const svg = `<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 ${w} ${h}'>${inner}</svg>`;
    const ratio = Math.round((w / h) * 10000) / 10000;

    if (ratio !== 1) widths.push(`.fa-${name}{width:calc(1em * ${ratio})}`);
    rules.push(`.fa-${name}::before{--qs-i:url("data:image/svg+xml,${encode(svg)}")}`);
}

const css = `/* Ikon SVG (mask) — menggantikan webfont Font Awesome, dibuat oleh scripts/build-customer-icons.mjs */
.fa,.fab,.fas,.far{display:inline-block;width:1em;height:1em;font-style:normal;font-weight:400;font-variant:normal;line-height:1;text-rendering:auto;vertical-align:-.125em}
.fa::before,.fab::before,.fas::before,.far::before{display:block;width:100%;height:100%;background-color:currentColor;content:"";-webkit-mask-image:var(--qs-i);mask-image:var(--qs-i);-webkit-mask-position:center;mask-position:center;-webkit-mask-repeat:no-repeat;mask-repeat:no-repeat;-webkit-mask-size:contain;mask-size:contain}
${widths.join('\n')}
${rules.join('\n')}
`;

await writeFile(output, css, 'utf8');
console.log(`customer-icons.css ditulis: ${css.length} bytes, ${Object.keys(icons).length} ikon`);
