# 접속 기록 집계: 봇, 관리자 접속 제외. IP는 출력하지 않는다
import sys,re,gzip,glob,collections as C,datetime as D,urllib.parse as U
R=re.compile(r'(\S+) \S+ \S+ \[([^\]]+)\] "(\S+) (\S+)[^"]*" (\d+) (\d+) "([^"]*)" "([^"]*)"')
BOT=re.compile(r'bot|crawl|spider|slurp|curl|wget|python|java/|go-http|okhttp|wordpress|headless|scan|monitor|preview|facebookexternal|yeti|daum|gptbot|claude|perplexity|bytes|semrush|ahrefs|http|axios|node|^-?$',re.I)
KIND=C.defaultdict(set);rows=[];adm=set();asset=set();botc=C.Counter();st=C.Counter();nf=C.Counter()
for f in glob.glob('/var/log/nginx/*access.log*'):
    for l in (gzip.open(f,'rt',errors='replace') if f.endswith('.gz') else open(f,errors='replace')):
        m=R.match(l)
        if not m: continue
        ip,t,me,u,s,b,ref,ua=m.groups(); t=D.datetime.strptime(t,'%d/%b/%Y:%H:%M:%S %z').astimezone(D.timezone(D.timedelta(hours=9)))
        p=U.unquote(u.split('?')[0]); q=u.split('?')[1] if '?' in u else ''
        if (p.startswith('/wp-admin') and 'admin-ajax' not in p and s=='200') or ('wp-login' in p and s=='302'): adm.add(ip)
        a=bool(re.search(r'\.(css|js|png|jpe?g|webp|woff2?|svg|ico|gif)$',p)); st[s[0]]+=1
        if a and s in('200','304'): asset.add((ip,ua)); KIND[ip,ua].add('css' if p.endswith('css') else 'js' if p.endswith('js') else 'img')
        x=re.search(r'googlebot|bingbot|yeti|daum|gptbot|claudebot|perplexity|oai-searchbot|chatgpt-user|ahrefs|semrush|bytespider|applebot|petalbot|mj12|amazonbot|meta-external',ua,re.I)
        if x and not a: botc[x[0].lower()]+=1
        if a or me!='GET' : continue
        if s=='404' and not re.search(r'\.php|wp-|\.env|\.git',p) and not BOT.search(ua): nf[p[:60]]+=1
        if s in('200','304') and not re.search(r'^/(wp-|feed|xmlrpc|robots|.*sitemap|\.)|\.(php|txt|xml|json)$|/feed/?$',p) and 'rest_route' not in q: rows.append((t,ip,ua,p,ref,q))
import json
allv={(r[1],r[2]) for r in rows}
H=[r for r in rows if r[1] not in adm and not BOT.search(r[2]) and (r[1],r[2]) in asset]
full={k for k,v in KIND.items() if len(v)==3}
if '--strict' in sys.argv: H=[r for r in H if (r[1],r[2]) in full and '188.166' not in r[4]]
print('기간',min(r[0] for r in rows).strftime('%m/%d %H:%M'),max(r[0] for r in rows).strftime('%m/%d %H:%M'),'관리자IP수',len(adm),'전체 페이지요청',len(rows),'사람추정',len(H))
d=C.defaultdict(set);pv=C.Counter()
for t,ip,ua,p,ref,q in H: k=t.strftime('%m/%d');d[k].add((ip,ua));pv[k]+=1
print('일별 방문자/조회',' '.join(f'{k}:{len(d[k])}/{pv[k]}' for k in sorted(d)));print('고유 방문자',len({(r[1],r[2]) for r in H}))
def src(r,q):
    h=U.urlparse(r).netloc.lower().replace('www.','')
    if 'coinboy.blog' in h: return None
    for k in('google','naver','daum','bing','yahoo','duckduckgo','kakao','facebook','instagram','twitter','t.co','x.com','telegram','youtube','chatgpt','perplexity','claude','tistory','threads'):
        if k in h: return k
    return '직접/알수없음' if h in('','-') else h[:30]
S=C.Counter();dev=C.Counter();P=C.defaultdict(set);hr=C.Counter();land=C.Counter();seen={};lang=C.Counter();n=C.Counter();last={}
for t,ip,ua,p,ref,q in sorted(H,key=lambda r:r[0]):
    v=(ip,ua);P[p].add((v,t.date()));hr[t.hour]+=1
    if v not in last or (t-last[v]).seconds>1800 or (t-last[v]).days: S[src(ref,q) or '사이트 내부']+=1;land[(src(ref,q),p)]+=1;n[v,t]=0;cur=(v,t);dev['모바일' if re.search('Mobi|Android|iPhone',ua) else 'PC']+=1;seen[v]=cur
    n[seen[v]]+=1;last[v]=t
print('방문수',len(n),'한페이지만',sum(x==1 for x in n.values()),'방문당',round(sum(n.values())/max(len(n),1),2))
print('유입',dict(S.most_common(16)));print('기기',dict(dev));print('시간',' '.join(f'{h}:{hr[h]}' for h in range(24)))
print('인기'); [print(len(v),k[:70]) for k,v in sorted(P.items(),key=lambda x:-len(x[1]))[:16]]
print('검색봇',dict(botc.most_common(12)));print('상태',dict(st));print('404',nf.most_common(6))
for e in('google','naver','bing','daum'): print(e,[(k[1][:40],c) for k,c in land.most_common(400) if k[0]==e][:6])

g=C.defaultdict(C.Counter)
for k,(v,t) in enumerate(sorted(((v,t) for (v,t) in n),key=lambda x:x[1])): pass
print('재방문자',sum(len({r[0].date() for r in H if (r[1],r[2])==v})>1 for v in {(r[1],r[2]) for r in H}))
hv=C.Counter((r[1],r[2]) for r in H);print('조회 많은 접속 상위(익명)',[c for _,c in hv.most_common(8)])
