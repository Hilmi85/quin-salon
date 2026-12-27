// Membuat pembungkus CSS ikon SVG (mask) untuk halaman autentikasi,
// menggantikan pemuatan webfont Bootstrap Icons.
import { readFile, writeFile } from 'node:fs/promises';
import { resolve } from 'node:path';

const root = process.cwd();
const svgRoot = resolve(root, 'public/assets/admin/extensions/bootstrap-icons/icons');
const output = resolve(root, 'public/assets/auth/css/auth-icons.css');

const icons = [
    'arrow-left',
    'arrow-right',
    'bag-check',
    'box2-heart',
    'check2-circle',
    'envelope',
    'eye',
    'eye-slash',
    'shield-check',
    'shield-lock',
    'whatsapp',
];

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

for (const name of icons) {
    const raw = await readFile(resolve(svgRoot, `${name}.svg`), 'utf8');
    const viewBox = raw.match(/viewBox="([\d.\s-]+)"/);
    if (!viewBox) throw new Error(`viewBox tidak ditemukan: ${name}`);
    const [, , w, h] = viewBox[1].trim().split(/\s+/).map(Number);
    const inner = raw.match(/<svg[^>]*>([\s\S]*)<\/svg>/)[1];
    const svg = `<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 ${w} ${h}'>${inner}</svg>`;
    const ratio = Math.round((w / h) * 10000) / 10000;

    if (ratio !== 1) widths.push(`.bi-${name}{width:calc(1em * ${ratio})}`);
    rules.push(`.bi-${name}::before{--qs-bi:url("data:image/svg+xml,${encode(svg)}")}`);
}

const css = `/* Ikon SVG (mask) untuk halaman auth — dibuat oleh scripts/build-auth-icons.mjs */
.bi{display:inline-block;width:1em;height:1em;font-style:normal;font-weight:400;line-height:1;vertical-align:-.125em}
.bi::before{display:block;width:100%;height:100%;background-color:currentColor;content:"";-webkit-mask-image:var(--qs-bi);mask-image:var(--qs-bi);-webkit-mask-position:center;mask-position:center;-webkit-mask-repeat:no-repeat;mask-repeat:no-repeat;-webkit-mask-size:contain;mask-size:contain}
${widths.join('\n')}
${rules.join('\n')}
`;

await writeFile(output, css, 'utf8');
console.log(`auth-icons.css ditulis: ${css.length} bytes, ${icons.length} ikon`);
