<?php
// 글 제목으로 주제를 골라 JBit 안내 문단을 만든다. 반환: [소제목 또는 '', 문단 HTML]
function cb_cta($title) {
  $soft = '해킹|지갑|유출 사고|콜드카드|트레저|BTCPay|무단 발행|BIP-110|법안|클래리티|클로처|SEC|CFTC|규제|규칙|세금|스테이블|USDC|신탁|계정 폐쇄|출금|금융망|MiCA|러시아|업계 회동|운빨|P2E|상장 신청|첫 현물|토큰화|공존|ETF 첫 청산|Luxor|20배 선물';
  $topics = [
    'liquidation' => ['청산|레버리지|숏|롱|마진|휩소|스퀴즈|선물|미결제약정|켈리', 'JBit에서 청산 가격 직접 확인해 보기', '레버리지를 올리면 청산 가격이 얼마나 가까워지는지는 직접 해 보면 금방 이해됩니다. JBit에서 가상 자산으로 롱과 숏을 열고, 레버리지와 격리·교차 마진을 바꿔 보세요.'],
    'strategy' => ['백테스팅|매매|봇|포지션 사이징', 'JBit에서 매매 방법 시험해 보기', '글로 읽은 매매 방법은 돈을 넣기 전에 먼저 시험해 보세요. JBit에서 가상 자산으로 같은 규칙을 여러 번 반복하면, 규칙을 끝까지 지킬 수 있는지도 확인할 수 있습니다.'],
    'risk' => ['손절|추격|바로 사|바로 들어|사도 될|살 때|매수 신호|팔아야|대응|점검|초보|할 일|주의|확인할|포지션', 'JBit에서 손절 주문부터 연습하기', '급할 때는 손절 주문을 넣는 순서부터 헷갈립니다. JBit에서 가상 자산으로 매수하고 익절과 손절 가격을 미리 정하는 연습을 해 보세요.'],
    'chart' => ['이동평균|데드크로스|저항|지지|돌파|붕괴|매물|추세|바닥|최저|저점|안착|옵션', 'JBit 차트에 지지선과 저항선 그려 보기', '지지선과 저항선은 직접 그어 봐야 감이 옵니다. JBit 차트에서 추세선과 수평선을 긋고, 그 가격에 지정가 주문을 넣는 연습을 해 보세요.'],
  ];
  $url = fn($c) => 'https://play.google.com/store/apps/details?id=kr.sianlab.jjabbit&amp;referrer=utm_source%3Dcoinboy%26utm_medium%3Dblog%26utm_campaign%3D' . $c;
  $a = fn($c, $t) => '<a href="' . $url($c) . '" target="_blank" rel="noopener">' . $t . '</a>';
  $note = '<br><small>JBit은 이 블로그 운영자가 만든 앱입니다. 가격은 실제 시세가 아닌 시뮬레이션입니다.</small>';
  if (preg_match("/$soft/u", $title)) return ['', '<p class="cb-cta">코인 매매가 처음이라면 ' . $a('general', 'JBit 모의투자 앱') . '에서 돈 없이 연습할 수 있습니다.' . $note . '</p>', 'general'];
  foreach ($topics as $k => [$re, $h, $t]) if (preg_match("/$re/u", $title)) return [$h, "<p class=\"cb-cta\">$t " . $a($k, 'JBit 무료로 받기 →') . $note . '</p>', $k];
  return ['JBit에서 급등락 상황 연습하기', '<p class="cb-cta">뉴스를 보고 바로 주문하기 전에, 가격이 크게 흔들릴 때 어떻게 할지 먼저 연습해 보세요. JBit에서는 변동성과 상승장·하락장을 직접 조절하며 가상 자산으로 주문해 볼 수 있습니다. ' . $a('volatility', 'JBit 무료로 받기 →') . $note . '</p>', 'volatility'];
}
