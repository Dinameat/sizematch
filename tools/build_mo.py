"""Compile languages/*.po to .mo and check every source string is translated.
Usage: python tools/build_mo.py"""
import pathlib, re, struct, sys

ROOT = pathlib.Path(__file__).resolve().parent.parent / "sizematch"
LANG = ROOT / "languages"


def source_strings():
    src = "".join(p.read_text(encoding="utf-8") for p in sorted(ROOT.rglob("*.php")))
    out = []
    for m in re.finditer(r"(?:__|esc_html__|esc_html_e|esc_attr__|esc_attr_e|_e)\(\s*'((?:[^'\\]|\\.)*)'\s*,\s*'sizematch'", src):
        s = m.group(1).replace("\\'", "'")
        if s not in out:
            out.append(s)
    return out


def parse_po(text):
    entries, cur, key = {}, {}, None
    def unq(s):
        return bytes(s[1:-1], "utf-8").decode("unicode_escape").encode("latin-1").decode("utf-8")
    for line in text.splitlines() + [""]:
        line = line.strip()
        if line.startswith("msgid "):
            if "msgid" in cur: entries[cur["msgid"]] = cur.get("msgstr", "")
            cur, key = {"msgid": unq(line[6:])}, "msgid"
        elif line.startswith("msgstr "):
            cur["msgstr"], key = unq(line[7:]), "msgstr"
        elif line.startswith('"') and key:
            cur[key] += unq(line)
    if "msgid" in cur: entries[cur["msgid"]] = cur.get("msgstr", "")
    return entries


def write_mo(entries, path):
    keys = sorted(entries)
    kb = [k.encode() for k in keys]; vb = [entries[k].encode() for k in keys]
    n = len(keys); ko = 28; vo = ko + 8 * n; start = vo + 8 * n
    data = b""; table = b""; vtable = b""
    for b in kb:
        table += struct.pack("<2I", len(b), start + len(data)); data += b + b"\0"
    for b in vb:
        vtable += struct.pack("<2I", len(b), start + len(data)); data += b + b"\0"
    path.write_bytes(struct.pack("<7I", 0x950412DE, 0, n, ko, vo, 0, start) + table + vtable + data)


def write_pot(strings):
    esc = lambda s: s.replace("\\", "\\\\").replace('"', '\\"')
    lines = ['msgid ""', 'msgstr ""', '"Content-Type: text/plain; charset=UTF-8\\n"', ""]
    for s in strings:
        lines += [f'msgid "{esc(s)}"', 'msgstr ""', ""]
    (LANG / "sizematch.pot").write_text("\n".join(lines), encoding="utf-8")


if __name__ == "__main__":
    strings = source_strings(); write_pot(strings); bad = 0
    for po in sorted(LANG.glob("*.po")):
        e = parse_po(po.read_text(encoding="utf-8"))
        missing = [s for s in strings if not e.get(s)]
        for s in missing: print(f"{po.name}: missing: {s}"); bad += 1
        write_mo(e, po.with_suffix(".mo")); print(f"{po.name}: {len(strings) - len(missing)}/{len(strings)} translated")
    sys.exit(1 if bad else 0)
