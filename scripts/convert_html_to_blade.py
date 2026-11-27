#!/usr/bin/env python3
"""Convert Clean Pathways website HTML pages into Laravel Blade views."""

from __future__ import annotations

import re
from pathlib import Path

SRC = Path("/Users/ubaidrehman/Documents/GitHub/clean-path-ways-website")
DEST = Path("/Users/ubaidrehman/Documents/GitHub/clean-path-ways-backend/resources/views")

PAGES = [
    "index",
    "about",
    "apply",
    "apply38c5",
    "apply6d03",
    "applya02c",
    "contact",
    "donate",
    "donate4f5f",
    "donatebd14",
    "donatee604",
    "events",
    "resources",
    "testimonials",
    "testimonials4dc3",
    "privacy",
    "terms",
    "portal-preview",
]

# Keep hashed filenames as route-friendly blade names
ACTIVE_MAP = {
    "index": "home",
    "about": "about",
    "apply": "apply",
    "apply38c5": "apply",
    "apply6d03": "apply",
    "applya02c": "apply",
    "contact": "contact",
    "donate": "donate",
    "donate4f5f": "donate",
    "donatebd14": "donate",
    "donatee604": "donate",
    "events": "events",
    "resources": "resources",
    "testimonials": "testimonials",
    "testimonials4dc3": "testimonials",
    "privacy": "privacy",
    "terms": "terms",
    "portal-preview": "portal-preview",
}

EXTRA_SCRIPTS = {
    "apply": ["application.js"],
    "apply38c5": ["application.js"],
    "apply6d03": ["application.js"],
    "applya02c": ["application.js"],
    "donate": ["donation.js"],
    "donate4f5f": ["donation.js"],
    "donatebd14": ["donation.js"],
    "donatee604": ["donation.js"],
    "resources": ["resources.js"],
    "portal-preview": ["dashboard.js"],
}


def rewrite_links(html: str) -> str:
    replacements = [
        (r'href="index\.html"', 'href="{{ route(\'home\') }}"'),
        (r'href="about\.html"', 'href="{{ route(\'about\') }}"'),
        (r'href="apply\.html"', 'href="{{ route(\'apply\') }}"'),
        (r'href="apply38c5\.html(\?[^"]*)?"', r'href="{{ route(\'apply38c5\') }}\1"'),
        (r'href="apply6d03\.html(\?[^"]*)?"', r'href="{{ route(\'apply6d03\') }}\1"'),
        (r'href="applya02c\.html(\?[^"]*)?"', r'href="{{ route(\'applya02c\') }}\1"'),
        (r'href="contact\.html"', 'href="{{ route(\'contact\') }}"'),
        (r'href="donate\.html"', 'href="{{ route(\'donate\') }}"'),
        (r'href="donate4f5f\.html(\?[^"]*)?"', r'href="{{ route(\'donate4f5f\') }}\1"'),
        (r'href="donatebd14\.html(\?[^"]*)?"', r'href="{{ route(\'donatebd14\') }}\1"'),
        (r'href="donatee604\.html(\?[^"]*)?"', r'href="{{ route(\'donatee604\') }}\1"'),
        (r'href="events\.html"', 'href="{{ route(\'events\') }}"'),
        (r'href="resources\.html"', 'href="{{ route(\'resources\') }}"'),
        (r'href="testimonials\.html"', 'href="{{ route(\'testimonials\') }}"'),
        (r'href="testimonials4dc3\.html(\?[^"]*)?"', r'href="{{ route(\'testimonials4dc3\') }}\1"'),
        (r'href="privacy\.html"', 'href="{{ route(\'privacy\') }}"'),
        (r'href="terms\.html"', 'href="{{ route(\'terms\') }}"'),
        (r'href="portal-preview\.html"', 'href="{{ route(\'portal-preview\') }}"'),
        (r'src="assets/images/([^"]+)"', r'src="{{ asset(\'assets/images/\1\') }}"'),
        (r'src="assets/js/([^"]+)"', r'src="{{ asset(\'assets/js/\1\') }}"'),
        (r'href="assets/([^"]+)"', r'href="{{ asset(\'assets/\1\') }}"'),
        (r"url\('assets/", "url('{{ asset('assets/"),
    ]
    out = html
    for pattern, repl in replacements:
        out = re.sub(pattern, repl, out)

    # Fix query strings that got stuck inside blade route helpers like }}\?intent=
    out = out.replace("}}\\?intent=", "}}?intent=")
    out = out.replace("}}?intent=", "}}?intent=")
    # Cases where capture group left ?intent inside quotes oddly
    out = re.sub(
        r"href=\"\{\{ route\('apply38c5'\) \}\}(\?intent=[^\"]+)\"",
        r'href="{{ route(\'apply38c5\') }}\1"',
        out,
    )
    out = re.sub(
        r"href=\"\{\{ route\('applya02c'\) \}\}(\?intent=[^\"]+)\"",
        r'href="{{ route(\'applya02c\') }}\1"',
        out,
    )
    out = re.sub(
        r"href=\"\{\{ route\('apply6d03'\) \}\}(\?intent=[^\"]+)\"",
        r'href="{{ route(\'apply6d03\') }}\1"',
        out,
    )
    return out


def extract_title(html: str) -> str:
    m = re.search(r"<title>(.*?)</title>", html, re.I | re.S)
    return m.group(1).strip() if m else "Clean Pathways"


def extract_description(html: str) -> str:
    m = re.search(
        r'<meta\s+name="description"\s+content="([^"]*)"',
        html,
        re.I,
    )
    return m.group(1).strip() if m else ""


def extract_body_content(html: str) -> str:
    """Content after header, before site footer (or before trailing scripts)."""
    header_end = re.search(r"</header>", html, re.I)
    if not header_end:
        raise ValueError("No </header> found")

    start = header_end.end()

    footer = re.search(r'<footer\s+class="site-footer"', html[start:], re.I)
    if footer:
        chunk = html[start : start + footer.start()]
    else:
        # portal-preview: keep through </main>, drop trailing scripts
        scripts = re.search(r'<script\s+src="assets/js/', html[start:], re.I)
        if scripts:
            chunk = html[start : start + scripts.start()]
        else:
            chunk = html[start:]

    # Drop shared emergency modal + quick escape (moved into layout)
    chunk = re.sub(
        r"\s*<!--\s*Emergency Decision Modal.*?<!--\s*Site Footer",
        "\n",
        chunk,
        flags=re.I | re.S,
    )
    chunk = re.sub(
        r'\s*<div class="modal-overlay" id="emergencyCrisisModal">.*?</div>\s*'
        r'(?:<!--[^-]*-->\s*)?'
        r'<button class="quick-escape-badge"[^>]*>.*?</button>\s*',
        "\n",
        chunk,
        flags=re.I | re.S,
    )
    chunk = re.sub(
        r'\s*<button class="quick-escape-badge"[^>]*>.*?</button>\s*',
        "\n",
        chunk,
        flags=re.I | re.S,
    )
    return chunk.strip()


def blade_for_page(name: str, html: str) -> str:
    title = extract_title(html).replace("'", "\\'")
    description = extract_description(html).replace("'", "\\'")
    content = rewrite_links(extract_body_content(html))
    active = ACTIVE_MAP.get(name, name)
    scripts = EXTRA_SCRIPTS.get(name, [])

    script_block = ""
    if scripts:
        lines = ["@push('scripts')"]
        for s in scripts:
            lines.append(f'  <script src="{{{{ asset(\'assets/js/{s}\') }}}}"></script>')
        lines.append("@endpush")
        script_block = "\n\n" + "\n".join(lines)

    return f"""@extends('layouts.master')

@section('title', '{title}')
@section('description', '{description}')
@section('active', '{active}')

@section('content')
{content}
@endsection{script_block}
"""


def extract_shared_header(html: str) -> str:
    # Use index.html header section as base; active class handled via Blade
    m = re.search(
        r'(<!-- Top Scroll Reading Progress Bar -->.*?)</header>',
        html,
        re.I | re.S,
    )
    if not m:
        raise ValueError("Could not extract header")
    block = m.group(1) + "</header>"
    block = rewrite_links(block)

    # Replace hard-coded active classes with Blade conditions
    block = re.sub(
        r'class="nav-link active"',
        'class="nav-link"',
        block,
    )
    block = re.sub(
        r'<a href="\{\{ route\(\'home\'\) \}\}" class="nav-link">Home</a>',
        '<a href="{{ route(\'home\') }}" class="nav-link {{ ($active ?? \'\') === \'home\' ? \'active\' : \'\' }}">Home</a>',
        block,
    )
    block = re.sub(
        r'<a href="\{\{ route\(\'about\'\) \}\}" class="nav-link">About</a>',
        '<a href="{{ route(\'about\') }}" class="nav-link {{ ($active ?? \'\') === \'about\' ? \'active\' : \'\' }}">About</a>',
        block,
    )
    block = re.sub(
        r'<a href="\{\{ route\(\'apply\'\) \}\}" class="nav-link">Apply</a>',
        '<a href="{{ route(\'apply\') }}" class="nav-link {{ ($active ?? \'\') === \'apply\' ? \'active\' : \'\' }}">Apply</a>',
        block,
    )
    block = re.sub(
        r'<a href="\{\{ route\(\'resources\'\) \}\}" class="nav-link">Resources</a>',
        '<a href="{{ route(\'resources\') }}" class="nav-link {{ ($active ?? \'\') === \'resources\' ? \'active\' : \'\' }}">Resources</a>',
        block,
    )
    block = re.sub(
        r'<a href="\{\{ route\(\'events\'\) \}\}" class="nav-link">Events</a>',
        '<a href="{{ route(\'events\') }}" class="nav-link {{ ($active ?? \'\') === \'events\' ? \'active\' : \'\' }}">Events</a>',
        block,
    )
    block = re.sub(
        r'<a href="\{\{ route\(\'testimonials\'\) \}\}" class="nav-link">Stories</a>',
        '<a href="{{ route(\'testimonials\') }}" class="nav-link {{ ($active ?? \'\') === \'testimonials\' ? \'active\' : \'\' }}">Stories</a>',
        block,
    )
    block = re.sub(
        r'<a href="\{\{ route\(\'portal-preview\'\) \}\}" class="nav-link"[^>]*>Portal Demo</a>',
        '<a href="{{ route(\'portal-preview\') }}" class="nav-link {{ ($active ?? \'\') === \'portal-preview\' ? \'active\' : \'\' }}" style="color: #6366f1;">Portal Demo</a>',
        block,
    )
    block = re.sub(
        r'<a href="\{\{ route\(\'contact\'\) \}\}" class="nav-link">Contact</a>',
        '<a href="{{ route(\'contact\') }}" class="nav-link {{ ($active ?? \'\') === \'contact\' ? \'active\' : \'\' }}">Contact</a>',
        block,
    )
    return block


def extract_shared_footer(html: str) -> str:
    m = re.search(
        r'(<footer class="site-footer">.*?</footer>)',
        html,
        re.I | re.S,
    )
    if not m:
        raise ValueError("Could not extract footer")
    return rewrite_links(m.group(1))


def extract_emergency_modal(html: str) -> str:
    m = re.search(
        r'(<!-- Emergency Decision Modal.*?)<button class="quick-escape-badge"',
        html,
        re.I | re.S,
    )
    if not m:
        # fallback without comment
        m = re.search(
            r'(<div class="modal-overlay" id="emergencyCrisisModal">.*?</div>\s*)'
            r'(?=<!-- SAFETY FEATURE|<button class="quick-escape-badge")',
            html,
            re.I | re.S,
        )
    if not m:
        raise ValueError("Could not extract emergency modal")
    modal = m.group(1).strip()
    modal = rewrite_links(modal)
    badge = """
<button class="quick-escape-badge" title="Instant Quick Exit (redirects to Google and replaces history)">
  ⚡ Quick Escape
  <span class="quick-escape-tooltip">Leaves site immediately for your safety</span>
</button>
"""
    return modal + "\n" + badge


def main() -> None:
    pages_dir = DEST / "pages"
    partials_dir = DEST / "partials"
    layouts_dir = DEST / "layouts"
    pages_dir.mkdir(parents=True, exist_ok=True)
    partials_dir.mkdir(parents=True, exist_ok=True)
    layouts_dir.mkdir(parents=True, exist_ok=True)

    index_html = (SRC / "index.html").read_text(encoding="utf-8")

    (partials_dir / "header.blade.php").write_text(
        extract_shared_header(index_html), encoding="utf-8"
    )
    (partials_dir / "footer.blade.php").write_text(
        extract_shared_footer(index_html), encoding="utf-8"
    )
    (partials_dir / "emergency-modal.blade.php").write_text(
        extract_emergency_modal(index_html), encoding="utf-8"
    )

    master = """<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Clean Pathways')</title>
  <meta name="description" content="@yield('description', 'Clean Pathways is a 501(c)(3) faith-centered residential recovery and discipleship program for men in Davis County, Utah.')">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
  <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/favicon-32x32.png') }}">
  <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/images/favicon-16x16.png') }}">
  <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/images/apple-touch-icon.png') }}">
  <link rel="manifest" href="{{ asset('site.webmanifest') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/pages.css') }}">
  @stack('styles')
</head>
<body>
  @php($active = trim($__env->yieldContent('active')))
  @include('partials.header', ['active' => $active])

  @yield('content')

  @include('partials.emergency-modal')
  @include('partials.footer')

  <script src="{{ asset('assets/js/main.js') }}"></script>
  @stack('scripts')
</body>
</html>
"""
    (layouts_dir / "master.blade.php").write_text(master, encoding="utf-8")

    for name in PAGES:
        html = (SRC / f"{name}.html").read_text(encoding="utf-8")
        blade = blade_for_page(name, html)
        out = pages_dir / f"{name}.blade.php"
        out.write_text(blade, encoding="utf-8")
        print(f"Wrote {out.relative_to(DEST.parent.parent)}")

    print("Done.")


if __name__ == "__main__":
    main()
