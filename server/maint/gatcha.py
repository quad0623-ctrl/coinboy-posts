# 운빨테스트 웹앱 첫 화면에 검색용 제목, 설명, 대표 주소를 넣는다. 화면과 기능은 그대로. 사용: python3 gatcha.py index.html
import sys
p = sys.argv[1]; s = open(p, encoding='utf-8', newline='').read()
T = '운빨테스트 - 뽑기 확률, 룰렛, 사다리타기, 동전 던지기'
D = '설치 없이 바로 쓰는 무료 확률 테스트입니다. 가챠 뽑기 확률과 천장을 체험하고 룰렛, 사다리타기, 팀 나누기, 동전 던지기, 주사위로 바로 정해 보세요.'
U = 'https://coinboy.blog/gatchatest/'
if 'rel="canonical"' in s: sys.exit('already')
a = '<title>운빨테스트</title>'; h = '<h1 id="mainAppTitle" data-i18n="APP_TITLE" title=""></h1>'
assert s.count(a) == 1, 'title'
s = s.replace(a, f'''<title>{T}</title>
    <meta name="description" content="{D}">
    <link rel="canonical" href="{U}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{T}">
    <meta property="og:description" content="{D}">
    <meta property="og:url" content="{U}">
    <meta property="og:image" content="{U}icon-512x512.png">''')
n = s.count(h)
if n == 1: s = s.replace(h, h.replace('></h1>', '>운빨테스트</h1>'))
open(p, 'w', encoding='utf-8', newline='').write(s); print('ok h1', n)
