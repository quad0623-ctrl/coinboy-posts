#!/bin/bash
# 최근 접속 기록에서 화면 파일까지 받은 접속만 골라 글별 방문을 센다 -> /tmp/cb-hits.txt
zcat -f /var/log/nginx/access.log* | grep -viE 'bot|crawl|spider|curl|python|wget|headless|121\.182\.94\.150' > /tmp/cb-l.txt
grep -E '/wp-content/.*\.(css|js)' /tmp/cb-l.txt | awk '{print $1}' | sort -u > /tmp/cb-ip.txt
awk 'NR==FNR{a[$1];next} ($1 in a) && $6=="\"GET" && $9==200 {split($7,q,"?"); print $1, q[1]}' /tmp/cb-ip.txt /tmp/cb-l.txt | sort -u | awk '{print $2}' | grep -vE '^/(wp-|feed|category|tag|page|gatchatest|robots|favicon)|\.(xml|png|jpg|ico|txt|php)' | sort | uniq -c | sort -rn > /tmp/cb-hits.txt
chmod 644 /tmp/cb-hits.txt; wc -l < /tmp/cb-hits.txt; rm -f /tmp/cb-l.txt /tmp/cb-ip.txt
