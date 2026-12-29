#!/bin/bash
# 구글 자동완성으로 실제 검색어를 확인한다(읽기 전용, 천천히)
while read -r q; do [ -z "$q" ] && continue
  r=$(curl -s -G --data-urlencode "q=$q" "https://suggestqueries.google.com/complete/search?client=firefox&hl=ko&gl=kr" | python3 -c "import sys,json;b=sys.stdin.buffer.read();
try: t=b.decode('utf-8')
except: t=b.decode('euc-kr','ignore')
try: print(' / '.join(json.loads(t)[1][:9]))
except Exception as e: print('ERR',t[:60])")
  echo "[$q] $r"; sleep 1.2
done
