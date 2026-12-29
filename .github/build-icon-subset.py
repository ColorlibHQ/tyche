#!/usr/bin/env python3
"""Regenerate both Tyche icon builds from the official Font Awesome Free release.

    npm pack --ignore-scripts @fortawesome/fontawesome-free@7.3.1
    python3 .github/build-icon-subset.py fortawesome-fontawesome-free-7.3.1.tgz

Built with fonttools 4.69.1 and brotli 1.2.1. No network access is needed once
the archive is available. The archive is checked against npm's dist.integrity.
"""
import argparse
import base64
import hashlib
from pathlib import Path
import re
import tarfile

from fontTools import subset
from fontTools.ttLib import TTFont


ROOT = Path(__file__).resolve().parents[1]
ASSETS = ROOT / 'assets'
FA = ASSETS / 'vendors/fontawesome7'
FONTS = FA.parent / 'webfonts'
OUT = FA / 'subset'
INTEGRITY = 'wmglKKPDIkgV3aWlZzWECCPoGIkYCulzBwxG9+w7rc5BGapZ6cPMpoPOT8k36J0Ni7PPX6c/rsoMWfS4d1MUMg=='
FACES = {
    'solid': ('Tyche Icons', 900),
    'regular': ('Tyche Icons', 400),
    'brands': ('Tyche Brands', 400),
}


def import_upstream(path):
    if hashlib.sha512(path.read_bytes()).digest() != base64.b64decode(INTEGRITY):
        raise ValueError('Expected the original @fortawesome/fontawesome-free@7.3.1 archive')
    with tarfile.open(path) as archive:
        def read(name):
            return archive.extractfile('package/' + name).read()

        (FA / 'LICENSE.txt').write_bytes(read('LICENSE.txt'))
        for font in ['fa-solid-900', 'fa-regular-400', 'fa-brands-400', 'fa-v4compatibility']:
            name = font + '.woff2'
            (FONTS / name).write_bytes(read('webfonts/' + name))

        # In full mode the theme enqueues the three face styles separately.
        # Keep older icon classes and font names used by saved content.
        for ext in ('.css', '.min.css'):
            for face in FACES:
                (FA / (face + ext)).write_bytes(read('css/' + face + ext))
            sections = ['fontawesome', 'v4-font-face', 'v5-font-face', 'v4-shims']
            css = b'\n'.join(read('css/' + name + ext).strip() for name in sections)
            (FA / ('fontawesome' + ext)).write_bytes(css + b'\n')


def theme_glyphs():
    # Upstream readable CSS has one rule per slug, including aliases.
    lookup = {}
    for filename in ('fontawesome.css', 'brands.css'):
        css = (FA / filename).read_text()
        lookup.update(re.findall(r'\.fa-([a-z0-9-]+)\s*\{\s*--fa:\s*"\\([0-9a-f]+)"', css))

    # Include the arrow classes assembled or changed at runtime in carousel.js and functions.js.
    used = {name: set() for name in FACES}
    for direction in ('left', 'right', 'up', 'down'):
        used['solid'].add(lookup['angle-' + direction])
    for path in [*ROOT.rglob('*.php'), *(ASSETS / 'js').glob('*.js')]:
        if 'node_modules' in path.parts:
            continue
        for face, slug in re.findall(r'fa-(solid|regular|brands)\s+fa-([a-z0-9-]+)', path.read_text()):
            if not slug.endswith('-'):
                used[face].add(lookup[slug])

    # The seven color schemes use codepoints directly for navigation and social links.
    for path in (ASSETS / 'css').glob('style*.css'):
        for selector, body in re.findall(r'([^{}]+)\{([^{}]*)\}', path.read_text()):
            for cp in re.findall(r"""content:\s*['"]\\([0-9a-fA-F]{4})['"]""", body):
                face = 'brands' if '#menu-social' in selector and 'href' in selector else 'solid'
                used[face].add(cp.lower())
    return used


def build_font(face, codes):
    family, weight = FACES[face]
    filename = f'fa-{face}-{weight}.woff2'
    font = TTFont(FONTS / filename, recalcTimestamp=False)
    points = {int(cp, 16) for cp in codes}
    missing = points.difference(font.getBestCmap())
    if missing:
        raise ValueError(f'{face} has no glyphs for {missing}')
    builder = subset.Subsetter()
    builder.populate(unicodes=points)
    builder.subset(font)

    # The OFL reserves "Font Awesome". Give modified fonts distinct internal
    # names, preserving original copyright and adding the license metadata.
    style = 'Solid' if weight == 900 else 'Regular'
    full = family + ' ' + style
    names = font['name']
    for key, value in {
        1: full if weight == 900 else family, 2: 'Regular', 3: full + '-7.3.1',
        4: full, 5: 'Version 7.3.1', 6: family.replace(' ', '') + '-' + style,
        13: 'SIL Open Font License 1.1', 14: 'https://openfontlicense.org/',
        16: family, 17: style,
    }.items():
        names.setName(value, key, 3, 1, 0x409)
    font.save(OUT / filename)
    print(filename, len(points), 'glyphs,', (OUT / filename).stat().st_size, 'bytes')


def subset_css(used, ext):
    # Keep upstream class definitions for saved menu icons and user content.
    # A missing glyph falls back to the untouched upstream webfonts on demand.
    css = '\n'.join((FA / (name + ext)).read_text().strip() for name in ('fontawesome', *FACES))
    css = css.replace('../webfonts/', '../../webfonts/')
    # Keep upstream names available to custom CSS. Give Tyche's font stacks
    # the complete fonts as a lower-priority source in the same family. A
    # separate fallback family downloads eagerly in Chromium during page load.
    original_faces = [face for face in re.findall(r'@font-face\s*\{[^}]*\}', css)
                      if 'Font Awesome 7' in face]
    css = css.replace('Font Awesome 7 Free', 'Tyche Icons').replace('Font Awesome 7 Brands', 'Tyche Brands')
    variables = ':root { --tyche-icon-family: "Tyche Icons"; --tyche-brand-family: "Tyche Brands"; }'
    faces = []
    for key, (family, weight) in FACES.items():
        ranges = ','.join('U+' + cp.upper() for cp in sorted(used[key]))
        face = f'''@font-face {{
  font-family: "{family}";
  font-style: normal;
  font-weight: {weight};
  font-display: block;
  src: url("fa-{key}-{weight}.woff2") format("woff2");
  unicode-range: {ranges};
}}'''
        if ext == '.min.css':
            face = re.sub(r'\n *|(?<=:) | (?=\{)', '', face)
        faces.append(face)
    banner = '/*! Tyche icon subsets from Font Awesome Free 7.3.1. See LICENSE.txt and .github/build-icon-subset.py. */'
    (OUT / ('fontawesome-subset' + ext)).write_text('\n'.join([banner, variables, *original_faces, css, *faces, '']))


if __name__ == '__main__':
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('archive', type=Path, help='fortawesome-fontawesome-free-7.3.1.tgz')
    args = parser.parse_args()
    for folder in (FA, FONTS, OUT):
        folder.mkdir(parents=True, exist_ok=True)
    import_upstream(args.archive)
    used = theme_glyphs()
    for key, codes in used.items():
        build_font(key, codes)
    for ext in ('.css', '.min.css'):
        subset_css(used, ext)
