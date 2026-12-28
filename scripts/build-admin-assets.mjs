import { createHash } from 'node:crypto';
import { readdir, readFile, writeFile } from 'node:fs/promises';
import { resolve } from 'node:path';
import { transform } from 'esbuild';
import postcss from 'postcss';
import selectorParser from 'postcss-selector-parser';

// Bangun satu stylesheet head Admin yang sudah di-purge dan diminifikasi.
// Tujuan: mengurangi jumlah request CSS yang memblokir render dan membuang
// selector Bootstrap/template lama yang tidak dipakai halaman admin aktif.
const root = process.cwd();

async function readSourceFiles(directory) {
    const entries = await readdir(directory, { withFileTypes: true });
    const files = [];

    for (const entry of entries) {
        const path = resolve(directory, entry.name);

        if (entry.isDirectory()) {
            files.push(...await readSourceFiles(path));
        } else if (/\.(?:blade\.php|php|html?|[cm]?js)$/i.test(entry.name)) {
            files.push(path);
        }
    }

    return files;
}

const candidateNames = new Set();
const addNames = (value) => {
    for (const match of value.matchAll(/[A-Za-z_][A-Za-z0-9_-]*/g)) {
        candidateNames.add(match[0]);
    }
};

const sourceRoots = [
    'resources/views',
    'app',
    'routes',
];
const sourceFiles = (await Promise.all(
    sourceRoots.map((directory) => readSourceFiles(resolve(root, directory))),
)).flat();

for (const sourceFile of sourceFiles) {
    addNames(await readFile(sourceFile, 'utf8'));
}

// Kelas yang ditambahkan saat runtime oleh app.js, dark.js, dan komponen Bootstrap.
const runtimeClasses = [
    'active', 'disabled', 'show', 'fade', 'collapse', 'collapsing', 'collapsed',
    'open', 'light', 'dark', 'inactive', 'submenu-open', 'submenu-closed', 'has-sub',
    'sidebar-item', 'sidebar-link', 'sidebar-backdrop', 'sidebar-desktop', 'sidebar-hide',
    'submenu', 'submenu-item', 'submenu-link', 'burger-btn', 'is-selected', 'is-invalid',
    'is-valid', 'modal-open', 'modal-backdrop', 'offcanvas-backdrop', 'dropdown-menu',
    'tooltip', 'popover', 'toast', 'tab-pane', 'accordion-collapse', 'carousel-item',
    'carousel-item-next', 'carousel-item-start', 'carousel-item-prev', 'carousel-item-end',
];
runtimeClasses.forEach((name) => candidateNames.add(name));

// Ambil juga nama kelas dari querySelector/classList di bundle app.js.
const appJs = await readFile(resolve(root, 'public/assets/admin/compiled/js/app.js'), 'utf8');
for (const match of appJs.matchAll(/classList\.(?:add|remove|toggle|contains)\(([^)]*)\)/g)) {
    addNames(match[1]);
}
for (const match of appJs.matchAll(/querySelector(?:All)?\(([^)]*)\)/g)) {
    addNames(match[1]);
}

const cssSources = [
    'public/assets/css/quin-design-tokens.css',
    'public/assets/admin/compiled/css/app.css',
    'public/assets/admin/css/quin-admin.css',
    'public/assets/admin/css/admin-responsive.css',
];
const combined = (await Promise.all(
    cssSources.map((file) => readFile(resolve(root, file), 'utf8')),
)).join('\n');

const stylesheet = postcss.parse(combined);
let removedSelectorCount = 0;

stylesheet.walkRules((rule) => {
    const selectors = selectorParser((selectorList) => {
        selectorList.each((selector) => {
            let hasUnreferencedClass = false;

            selector.walkClasses((classSelector) => {
                if (!candidateNames.has(classSelector.value)) {
                    hasUnreferencedClass = true;
                }
            });

            if (hasUnreferencedClass) {
                selector.remove();
                removedSelectorCount++;
            }
        });
    }).processSync(rule.selector);

    if (selectors.trim()) {
        rule.selector = selectors;
    } else {
        rule.remove();
    }
});

// Output berada di public/assets/admin/css/, sedangkan app.css aslinya berada
// di public/assets/admin/compiled/css/. Perbaiki path font relatif.
// Ikon memakai font hasil subset di public/assets/admin/fonts/.
// Sertakan hash isi font pada URL agar cache browser lama tidak menahan glyph
// ikon yang baru ditambahkan ke subset.
const iconFontPath = resolve(root, 'public/assets/admin/fonts/bootstrap-icons.woff2');
const iconFontVersion = createHash('sha1')
    .update(await readFile(iconFontPath))
    .digest('hex')
    .slice(0, 10);
const withFixedUrls = stylesheet.toString()
    .replaceAll('url(../fonts/', 'url(../compiled/fonts/')
    .replaceAll(
        'url(../compiled/fonts/bootstrap-icons.woff2)',
        `url(../fonts/bootstrap-icons.woff2?v=${iconFontVersion})`,
    );

const minified = await transform(withFixedUrls, {
    loader: 'css',
    minify: true,
    legalComments: 'eof',
});

const outputPath = resolve(root, 'public/assets/admin/css/admin.head.min.css');
await writeFile(outputPath, minified.code);

console.log(`Admin CSS optimized; removed ${removedSelectorCount} unreferenced selector groups; output ${minified.code.length} bytes.`);
