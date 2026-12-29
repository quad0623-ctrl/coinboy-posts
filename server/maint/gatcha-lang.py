# 운빨테스트 기본 화면에 언어별 주소 표시(hreflang)를 넣는다. 사용: python3 gatcha-lang.py index.html ...
import sys
B = 'https://coinboy.blog/gatchatest/'
for p in sys.argv[1:]:
    s = open(p, encoding='utf-8', newline='').read(); a = f'<link rel="canonical" href="{B}">'
    if 'hreflang' in s: print('already', p); continue
    assert s.count(a) == 1, p
    nl = '\r\n    ' if '\r\n' in s else '\n    '
    L = [a] + [f'<link rel="alternate" hreflang="{h}" href="{B}{x}">' for h, x in (('ko', 'ko/'), ('en', 'en/'), ('ja', 'ja/'), ('zh-TW', 'zh-tw/'), ('x-default', ''))]
    open(p, 'w', encoding='utf-8', newline='').write(s.replace(a, nl.join(L))); print('ok', p)
