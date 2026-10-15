#!/usr/bin/env python3
"""Deterministic PrestaShop install archive, runtime allowlist only."""
from pathlib import Path
import hashlib
import re
import zipfile
root = Path(__file__).resolve().parents[1]
version = re.search(r"\$this->version = '([^']+)'", (root/'jooim_ga4_v2.php').read_text()).group(1)
files = [root/p for p in ['jooim_ga4_v2.php','index.php','config.xml','logo.png','LICENSE','README.md']]
for directory in ['classes','controllers','views','translations']:
    files += [p for p in (root/directory).rglob('*') if p.is_file()]
assert all(p.is_file() for p in files)
output = root/'dist'/('jooim_ga4_v2-v'+version+'.zip')
output.parent.mkdir(exist_ok=True)
with zipfile.ZipFile(output,'w',zipfile.ZIP_DEFLATED,compresslevel=9) as archive:
    for path in sorted(files):
        entry = zipfile.ZipInfo('jooim_ga4_v2/'+path.relative_to(root).as_posix(), (2026,1,1,0,0,0))
        entry.compress_type = zipfile.ZIP_DEFLATED
        entry.external_attr = 0o100644 << 16
        archive.writestr(entry,path.read_bytes())
with zipfile.ZipFile(output) as archive:
    assert archive.testzip() is None
    assert all(n.startswith('jooim_ga4_v2/') for n in archive.namelist())
digest = hashlib.sha256(output.read_bytes()).hexdigest()
output.with_suffix('.zip.sha256').write_text(digest+'  '+output.name+'\n')
print(output.name+' '+digest)
