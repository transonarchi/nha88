#!/usr/bin/env python3
"""Sinh docs/ai/code-map.md: mỗi file PHP tự viết một dòng (class, hook, shortcode, REST, ajax).

Chạy từ thư mục gốc theme:  python3 tools/code-map.py
Bỏ qua thư viện bên thứ ba (libs/, unyson/, inc/simplehtmldom/).
"""
import os, re, sys

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
SKIP = ('libs/', 'unyson/', 'inc/simplehtmldom/', '.git/', 'tools/')
SC_DIR = 'framework-customizations/extensions/shortcodes/shortcodes/'

re_class = re.compile(r'^\s*(?:final\s+|abstract\s+)?class\s+(\w+)', re.M)
re_hook = re.compile(r"add_(action|filter)\(\s*['\"]([\w\-]+)['\"]")
re_sc = re.compile(r"add_shortcode\(\s*['\"]([\w\-]+)['\"]")
re_rest = re.compile(r"register_rest_route\(\s*['\"]([^'\"]+)['\"]\s*,\s*['\"]([^'\"]+)['\"]")
re_title = re.compile(r"'title'\s*=>\s*(?:__\(\s*)?'([^']+)'")


def rel(p):
    return os.path.relpath(p, ROOT).replace(os.sep, '/')


def summarize(path):
    try:
        src = open(path, encoding='utf-8', errors='ignore').read()
    except OSError:
        return None
    lines = src.count('\n') + 1
    classes = re_class.findall(src)
    hooks = re_hook.findall(src)
    ajax = sorted({h[1][len('wp_ajax_'):] for h in hooks if h[1].startswith('wp_ajax_') and not h[1].startswith('wp_ajax_nopriv_')})
    other = []
    for kind, name in hooks:
        if name.startswith('wp_ajax_'):
            continue
        if name not in other:
            other.append(name)
    parts = []
    if classes:
        parts.append('class ' + ', '.join(classes))
    if ajax:
        parts.append('ajax: ' + ', '.join(ajax))
    sc = sorted(set(re_sc.findall(src)))
    if sc:
        parts.append('shortcode: ' + ', '.join(sc))
    rest = ['/' + a.strip('/') + '/' + b.strip('/') for a, b in re_rest.findall(src)]
    if rest:
        parts.append('REST: ' + ', '.join(rest))
    if other:
        shown = other[:8]
        parts.append('hook: ' + ', '.join(shown) + (' …' if len(other) > 8 else ''))
    return lines, ' · '.join(parts)


def main():
    out = ['# Code map (tự sinh bởi tools/code-map.py — đừng sửa tay)', '',
           'Mỗi dòng: `file` (số dòng) — class · ajax · shortcode · REST · hook.',
           'File > 300 dòng: tìm bằng grep -n rồi đọc đúng đoạn.', '']
    groups = {}
    for d, dirs, files in os.walk(ROOT):
        r = rel(d) + '/'
        if r.startswith(SKIP) or r.startswith(SC_DIR):
            dirs[:] = []
            continue
        dirs.sort()
        for f in sorted(files):
            if not f.endswith('.php'):
                continue
            p = os.path.join(d, f)
            rp = rel(p)
            if rp.startswith(SKIP):
                continue
            s = summarize(p)
            if not s:
                continue
            top = rp.split('/')[0] if '/' in rp else '(gốc theme)'
            if rp.startswith('inc/admin/'):
                top = 'inc/admin'
            groups.setdefault(top, []).append(f"- `{rp}` ({s[0]}){' — ' + s[1] if s[1] else ''}")
    order = ['inc', 'inc/admin', 'framework-customizations', 'template-parts', '(gốc theme)']
    for g in order + sorted(k for k in groups if k not in order):
        if g in groups:
            out += ['## ' + g, ''] + groups[g] + ['']
    # Shortcode Unyson
    scroot = os.path.join(ROOT, SC_DIR)
    if os.path.isdir(scroot):
        out += ['## Shortcode Unyson (' + SC_DIR + ')', '',
                'Tag = tên thư mục, đổi `-` thành `_` (vd hv-faq → [hv_faq]).', '']
        for name in sorted(os.listdir(scroot)):
            d = os.path.join(scroot, name)
            if not os.path.isdir(d):
                continue
            title = ''
            cfg = os.path.join(d, 'config.php')
            if os.path.exists(cfg):
                m = re_title.search(open(cfg, encoding='utf-8', errors='ignore').read())
                title = m.group(1) if m else ''
            extra = []
            if any(f.startswith('class-fw-shortcode') for f in os.listdir(d)):
                extra.append('có class PHP')
            if os.path.exists(os.path.join(d, 'static.php')):
                extra.append('static.php')
            out.append(f"- `{name}` — {title}" + (f" ({', '.join(extra)})" if extra else ''))
        out.append('')
    dst = os.path.join(ROOT, 'docs', 'ai', 'code-map.md')
    os.makedirs(os.path.dirname(dst), exist_ok=True)
    open(dst, 'w', encoding='utf-8', newline='\n').write('\n'.join(out))
    print('Đã ghi', rel(dst), len(out), 'dòng')


if __name__ == '__main__':
    sys.exit(main())
