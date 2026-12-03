#!/usr/bin/env python3
"""Normalise a private key pasted into a CI secret.

Reads the key text from the SG_SSH_KEY environment variable, writes a clean key
to the path given as argv[1]. Repairs the usual paste damage: Windows line
endings, surrounding spaces, and line breaks flattened into spaces (one-line
keys), including legacy encrypted PEM keys with Proc-Type/DEK-Info headers.
Exits non-zero with a readable message for keys it can't use (PuTTY .ppk,
truncated keys). Never prints the key itself.
"""
import os, re, sys

raw = os.environ.get("SG_SSH_KEY", "").replace("\r", "").strip()
if raw.startswith("PuTTY-User-Key-File"):
    sys.exit("SG_SSH_KEY is a PuTTY .ppk key. Export it in OpenSSH format (PuTTYgen > Conversions > Export OpenSSH key).")
m = re.search(r"-----BEGIN ([A-Z0-9 ]*PRIVATE KEY)-----(.*?)-----END \1-----", raw, re.S)
if not m:
    if "-----BEGIN" in raw:
        sys.exit("SG_SSH_KEY looks cut off: it must end with a line like -----END ... PRIVATE KEY-----.")
    if not raw:
        sys.exit("SG_SSH_KEY is empty.")
    if re.match(r"(ssh-(rsa|ed25519|dss)|ecdsa-sha2-\S+)\s+AAAA", raw):
        sys.exit("SG_SSH_KEY holds the PUBLIC key (it starts with ssh-...). Paste the PRIVATE key instead: the text starting with -----BEGIN ... PRIVATE KEY-----.")
    if "BEGIN" in raw and "PUBLIC KEY" in raw:
        sys.exit("SG_SSH_KEY holds a PUBLIC key block. Paste the PRIVATE key instead.")
    sys.exit("SG_SSH_KEY must be the PRIVATE key, starting with -----BEGIN ... PRIVATE KEY----- (found %d characters of other text)." % len(raw))
label, body = m.group(1), m.group(2).strip()
headers, b64 = [], body
hm = re.match(r"(Proc-Type:\s*\S+)\s+(DEK-Info:\s*\S+)\s+(.*)$", body, re.S)
if hm:  # legacy encrypted PEM (e.g. SiteGround-generated RSA keys)
    headers = [re.sub(r":\s*", ": ", hm.group(1)), re.sub(r":\s*", ": ", hm.group(2))]
    b64 = hm.group(3)
b64 = re.sub(r"\s+", "", b64)
if not re.fullmatch(r"[A-Za-z0-9+/=]+", b64):
    sys.exit("SG_SSH_KEY contains characters that don't belong in a key. Re-copy it from the key file.")
lines = ["-----BEGIN %s-----" % label] + headers + ([""] if headers else [])
lines += [b64[i:i + 64] for i in range(0, len(b64), 64)]
lines += ["-----END %s-----" % label]
with open(sys.argv[1], "w") as f:
    f.write("\n".join(lines) + "\n")
os.chmod(sys.argv[1], 0o600)
print("Key OK: %s, %d body lines%s." % (label.lower(), len(lines) - 2 - len(headers), ", encrypted PEM" if headers else ""))
