#!/usr/bin/env python3
"""JavaScriptCore can exit zero on a rejected async IIFE: require its success marker."""
from pathlib import Path
import subprocess,sys
root=Path(__file__).resolve().parents[1]
source=sys.argv[1] if len(sys.argv)>1 else str(root/'views/js/front.js')
r=subprocess.run(['/System/Library/Frameworks/JavaScriptCore.framework/Versions/A/Helpers/jsc',str(root/'tests/cart-events.js'),'--',source],cwd=str(root),stdout=subprocess.PIPE,stderr=subprocess.STDOUT,universal_newlines=True)
print(r.stdout,end='')
sys.exit(0 if r.returncode==0 and 'PASS ' in r.stdout and 'FAIL ' not in r.stdout else 1)
