<?php
// "A ≠ B" 표기를 우리말 문장으로 바꾸는 규칙
function ne_j($w, $a, $b) { // 받침에 맞는 조사
  $w = preg_replace("~(?<=.)\\s*\\([^()]*\\)$~u", "", trim($w)); $w = preg_replace("~[^\\p{L}\\p{N}]+$~u", "", $w); $c = mb_substr($w, -1); if ($c === "") return $b; $o = mb_ord($c);
  if ($o >= 0xAC00 && $o <= 0xD7A3) return ($o - 0xAC00) % 28 ? $a : $b;
  if (preg_match('/[0136789]/', $c)) return $a; if (preg_match('/[LMNRlmnr]/', $c)) return $a; return $b;
}
function ne_sp($s) {
  static $d = null; if (!$d) { $d = [];
    foreach (explode(' ', 'IPO_유동성_흡수 위험자산_매도 코인_본질_붕괴 레버리지_추격 달러_강세 장기_이평_이탈 약세장_확정 패닉_매도 얇은_유동성 집중_청산 항복_바닥 지수_편출 패시브_매도 BTC_강제_매도 매수_중단_확정 단기_손절_구간 유동성_유출 항복_완료 추세_붕괴_확정 연속_유출 청산_급증 레버리지_재진입 소폭_반등 극단_공포 기관_복귀 바닥_확정 거래소_제재 전시장_패닉 고용_서프라이즈 지정학_희망 위험선호_반등 합의_확정 추세_전환 선거_당일 출금_재개 뱅크런_확정 신뢰_복원 기관_경고 보전_약속 위험_소멸 동결_후_위험회피 추세_붕괴 수요_소멸 가격_무반응 완화_확인 유로_점유 규제_적합성 글로벌_지배 트러스트_승인 연방_감독 XRP_급등 즉시_채택 유예_논의 단기_반등 왕복_급락 유가_급등 ETF_유출 추세_종료 주말_윅 기관_백킹 결제_채택 상장_승인 3배_레버리지 즉시_거래 장기_보유 초보_적합 숏_청산 추세_확정 장기보유_벽 레버리지_청산 재무_매수 예측_확정 신규_수요 공급_쇼크 수요_붕괴 전세계 이탈_확정 기관_수요소멸 기관_수요_소멸 법_영구_폐기') as $w) $d[str_replace('_', '', $w)] = str_replace('_', ' ', $w);
    uksort($d, fn($a, $b) => strlen($b) - strlen($a)); }
  $s = strtr($s, $d); return str_replace(['전시장 패닉', '주말 윅', '기관 백킹', '스테이블 '], ['시장 전체의 패닉', '주말 급락', '기관 참여', '스테이블코인 '], $s);
}
function ne_make($A, $B, $plain = false) {
  $A = trim(ne_sp($A)); $B = trim(ne_sp($B)); $end = $plain ? '다르다' : '다릅니다';
  if (preg_match('/^(.*\S)\s*보장$/u', $B, $m)) return $A . ne_j($A, '이', '가') . ' ' . $m[1] . ne_j($m[1], '을', '를') . ' 보장하지는 ' . ($plain ? '않는다' : '않습니다');
  if (preg_match('/(신호|근거|이유|배지|타이밍)$/u', $B)) return $A . ne_j($A, '은', '는') . ' ' . $B . ne_j($B, '이', '가') . ' ' . ($plain ? '아니다' : '아닙니다');
  if (preg_match('/추격|올인|재진입|풀매수|따라사기|초보 적합/u', $B)) return $A . ne_j($A, '은', '는') . ' ' . $B . '의 근거가 ' . ($plain ? '아니다' : '아닙니다');
  if (preg_match('/확정|종료|소멸|붕괴|면제|전환|복원|완성|이탈|수요|강세|약세|하락|반등|돌파|시즌|불장|추세|바닥|항복|폐기|쇼크|매도|회복|촉매|안착|패닉|급등|지지|복귀|투매/u', $B)) {
    $B2 = trim(preg_replace('/\s*확정$/u', '', $B)); return $A . '만으로 ' . $B2 . ne_j($B2, '을', '를') . ' 단정할 수 ' . ($plain ? '없다' : '없습니다');
  }
  return $A . ne_j($A, '과', '와') . ' ' . $B . ne_j($B, '은', '는') . ' ' . $end;
}
function ne_text($t, $man) {
  foreach ($man as $a => $b) $t = str_replace($a, $b, $t);
  if (strpos($t, '≠') === false) return $t;
  // 따옴표 안
  $t = preg_replace_callback('/([‘“\'"])([^‘’“”\'"≠]{1,60}?)\s*≠\s*([^‘’“”\'"≠]{1,60}?)([’”\'"])/u', fn($m) => $m[1] . ne_make($m[2], $m[3], true) . $m[4], $t);
  // 문장 안: 앞은 문장 시작 또는 콜론/대시/쉼표 뒤, 뒤는 문장 끝 기호까지
  $t = preg_replace_callback('/(^|[.!?:…]\s+|—\s+|,\s+|[□☐•]\s*|\d\)\s+)([^.!?:…—,≠□☐•]{1,60}?)\s*≠\s*([^.:—,≠]{1,60}?)(입니다\.|다\.|\s*(?=[.:,—]|$))(\s*)/u', function ($m) {
    $s = $m[1] . ne_make($m[2], $m[3]); $e = $m[4];
    return $s . (str_ends_with($e, '.') ? '.' : '') . $m[5];
  }, $t);
  static $m2 = null; if (!$m2) { $m2 = require __DIR__ . "/ne-map2.php"; uksort($m2, fn($a, $b) => strlen($b) - strlen($a)); }
  foreach ($m2 as $a => $b) $t = str_replace($a, $b, $t);
  return $t;
}
