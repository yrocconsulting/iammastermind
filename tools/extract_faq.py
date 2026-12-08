#!/usr/bin/env python3
"""Extract FAQ question/answer pairs from snapshot pages into
snapshots/<lang>/<key>.faq.json, used by inc/seo.php for FAQPage structured data.
Run after editing an FAQ section: python3 tools/extract_faq.py
"""
import html, json, os, re

THEME = os.path.join(os.path.dirname(__file__), "..", "wp-content", "themes", "iammastermind")


def text(s):
    s = re.sub(r"<(script|style|svg)[^>]*>.*?</\1>", " ", s, flags=re.S)
    return re.sub(r"\s+", " ", html.unescape(re.sub(r"<[^>]+>", " ", s))).strip()


def answer_after(h, start):
    """Text of the accordion panel that follows a question."""
    m = re.compile(r'<div class="(?:accordion-content|faq-answer)[^"]*"[^>]*>').search(h, start)
    if not m:
        return ""
    depth, i = 0, m.start()
    for t in re.finditer(r"<(/?)div\b", h[i:]):
        depth += -1 if t.group(1) else 1
        if depth == 0:
            return text(h[m.end(): i + t.start()])
    return ""


PATTERNS = {
    # Retreat FAQ page: question in <h2> inside the accordion button.
    "retreats/frequently-asked-questions": re.compile(r"<button[^>]*>.*?<h2[^>]*>(.*?)</h2>", re.S),
    # About page: question in <span> inside .faq-button.
    "about": re.compile(r'<button class="faq-button[^"]*"[^>]*>\s*<span[^>]*>(.*?)</span>', re.S),
}

for lang in ("en", "es"):
    for key, rx in PATTERNS.items():
        path = os.path.join(THEME, "snapshots", lang, key + ".main.html")
        h = open(path, encoding="utf-8").read()
        pairs = []
        for m in rx.finditer(h):
            q, a = text(m.group(1)), answer_after(h, m.end())
            if q and a:
                pairs.append({"q": q, "a": a})
        out = os.path.join(THEME, "snapshots", lang, key + ".faq.json")
        json.dump(pairs, open(out, "w", encoding="utf-8"), ensure_ascii=False, indent=1)
        print(f"{lang} {key}: {len(pairs)} Q&A")
