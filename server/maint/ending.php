<?php
// ≠ 를 문장으로 바꾼 뒤 남은 "아닙니다입니다" 같은 끝맺음을 바로잡는다 [apply]
function cb_ending($c) {
  $T = '((?:</[^>]+>|[”’"\'])*)'; $E = '(않습니다|아닙니다|없습니다|다릅니다|있습니다|마세요|중요합니다)';
  $s = ['아닙니다' => '아니라는', '않습니다' => '않는다는', '없습니다' => '없다는', '다릅니다' => '다르다는', '있습니다' => '있다는'];
  $g = '((?:</?[^>]+>)*)';
  $c = preg_replace(["#않습니다{$g}는 등식은 성립하지 않습니다#u", "#뜻은 아닙니다{$g}는 뜻은 아닙니다#u", "#핵심 프레임은 {$g}주간 유입이#u",
    "#CPI·FOMC 직전에는 {$g}환매가 이어지고 미결제약정이 줄었다고 자금이 완전히 떠난 것은 아닙니다{$g}으로 숫자를 기간·교차지표와 같이 보는 습관이 필요하다#u",
    "#당장 살 코인이 없는 것은 아닙니다{$g}, {$g}ETF 비중이 늘었다고 다음 주에 오르는 것은 아닙니다{$g}이라는 두 문장을 먼저 외워 두세요#u"],
    ['않습니다$1', '뜻은 아닙니다$1', '$1주간 유입이', 'CPI·FOMC 직전에는 $1며칠 치 숫자만 보지 말고 더 긴 기간과 다른 지표를 함께 보는 습관$2이 필요하다', '당장 살 코인이 없는 것은 아닙니다$1. $2다음 주에 오른다는 뜻도 아닙니다$3'], $c);
  $c = preg_replace("#$E$T, #u", '$1$2. ', $c);
  $c = preg_replace("#$E$T(?:으로|로)\s?(?:보는 편이 (?:안전|맞)습니다|보는 편이 안전합니다|보는 편이 맞습니다|구분하는 편이 안전합니다|(?:나눠 )?(?:생각하세요|보세요|읽자|읽으세요)|먼저 구분하자|정리합니다)\.#u", '$1$2.', $c);
  $c = preg_replace("#(니다){$T}입니다(?=[.,\s<])#u", '$1$2', $c);
  $c = preg_replace_callback("#(아닙니다|않습니다|없습니다|다릅니다|있습니다)$T(?:이)?라는 #u", fn($m) => $s[$m[1]] . $m[2] . ' ', $c);
  return preg_replace('#뜻은 아닙니다((?:</[^>]+>)*) 관점으로#u', '뜻은 아니라는$1 관점에서', $c);
}
if (!defined('ABSPATH')) return;
global $wpdb; $apply = in_array('apply', $args); $n = 0; $left = [];
foreach ($wpdb->get_results("select ID,post_content from $wpdb->posts where post_type='post' and post_status='publish'") as $p) {
  $c = cb_ending($p->post_content);
  if (preg_match_all('#.{0,30}(?:아닙니다|않습니다|없습니다|마세요)(?:</[^>]+>|[”’"\'])*(?:입니다|이라|라는|으로|로 |는 |, ).{0,30}#u', $c, $m)) foreach ($m[0] as $x) $left[] = "$p->ID $x";
  if ($c === null || $c === $p->post_content) continue; $n++;
  if ($apply) { $wpdb->update($wpdb->posts, ['post_content' => $c], ['ID' => $p->ID]); clean_post_cache($p->ID); }
}
echo ($apply ? 'APPLIED ' : 'DRY ') . "$n\n" . implode("\n", $left) . "\n";
