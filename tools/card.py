# 인스타그램용 글자 이미지(1080x1350)를 만든다. 프로필에서 양옆이 잘려도 글자가 남도록 130px 이상 띄운다.
# 쓰는 법: python3 tools/card.py img/sns-2027-01-03.png "작은 제목" "첫 줄|둘째 줄|*강조할 줄" "아래 설명 한 줄"
import sys, os
from PIL import Image, ImageDraw, ImageFont
out, label, head, sub = sys.argv[1:5]
D = os.path.dirname(os.path.abspath(__file__))
F = lambda w, s: ImageFont.truetype(f'{D}/fonts/Pretendard-{w}.otf', s)
W, H, X, MAX = 1080, 1350, 140, 800
im = Image.new('RGB', (W, H), '#0f172a'); d = ImageDraw.Draw(im)
lines = head.split('|')
if len(lines) > 4: sys.exit('큰 글자는 4줄까지')
s = 132
while max(d.textlength(l.lstrip('*'), font=F('ExtraBold', s)) for l in lines) > MAX: s -= 2
if s < 72: sys.exit('한 줄이 너무 깁니다. 줄을 나누거나 줄이세요')
if d.textlength(sub, font=F('Medium', 42)) > MAX: sys.exit('아래 설명이 너무 깁니다')
d.ellipse((X, 170, X + 60, 230), outline='#2dd4bf', width=8); d.ellipse((X + 17, 187, X + 43, 213), outline='#2dd4bf', width=8)
d.text((X + 80, 200), label, font=F('Bold', 46), fill='#cbd5e1', anchor='lm')
gap = int(s * 1.24); y = 620 - gap * len(lines) // 2
for l in lines:
    d.text((X - 4, y), l.lstrip('*'), font=F('ExtraBold', s), fill='#2dd4bf' if l[0] == '*' else '#ffffff'); y += gap
d.text((X, 985), sub, font=F('Medium', 42), fill='#cbd5e1')
d.rounded_rectangle((X, 1080, X + 350, 1158), 20, fill='#2dd4bf'); d.text((X + 175, 1119), 'coinboy.blog', font=F('Bold', 42), fill='#06201d', anchor='mm')
im.save(out, quality=93); print(out, 'font', s)
