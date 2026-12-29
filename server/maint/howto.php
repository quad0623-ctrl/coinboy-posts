<?php
// '보는 법'을 약속한 글에 실제 보는 법을 넣고, 사이트맵을 새로 만든다 [apply]
global $wpdb; $apply = in_array('apply', $args);
$tb = function ($rows) { $h = '<table><thead><tr>'; foreach (array_shift($rows) as $c) $h .= "<th>$c</th>"; $h .= '</tr></thead><tbody>'; foreach ($rows as $r) $h .= '<tr><td>' . implode('</td><td>', $r) . '</td></tr>'; return "$h</tbody></table>\n"; };
$add = [
583 => "\n<h2>미결제약정 보는 법: 가격과 함께 읽기</h2>\n<p>미결제약정은 숫자 하나만 보면 뜻이 없습니다. 같은 기간의 가격 방향과 나란히 놓고 봅니다.</p>\n" . $tb([['가격', '미결제약정', '흔한 해석'], ['오름', '늘어남', '새 돈이 들어오며 오르는 중. 레버리지도 쌓이므로 반대로 꺾이면 청산이 커질 수 있음'], ['오름', '줄어듦', '숏을 정리하려고 되사는 매수가 가격을 올렸을 가능성'], ['내림', '늘어남', '새 숏이 들어오거나, 떨어질 때 롱을 새로 여는 사람이 많음'], ['내림', '줄어듦', '롱이 정리되거나 청산되는 중']]) . "<p>코인 가격이 오르면 계약 수가 그대로여도 달러로 표시한 미결제약정은 커집니다. 코인 개수 기준으로 보여 주는 화면도 함께 보세요. 표의 해석은 참고용이며 다음 방향을 알려 주지 않습니다.</p>",
648 => "\n<h2>페드워치 보는 법</h2>\n<ul>\n<li><strong>회의 날짜부터 고르기:</strong> 확률은 회의마다 따로 나옵니다.</li>\n<li><strong>현재 금리와 비교하기:</strong> 금리 구간별 확률이 나옵니다. 지금 구간이면 동결, 더 높은 구간이면 인상, 더 낮은 구간이면 인하입니다.</li>\n<li><strong>어제, 한 주 전과 비교하기:</strong> 숫자 하나보다 얼마나 바뀌었는지가 시장 분위기를 더 잘 보여 줍니다.</li>\n<li><strong>발표 뒤 다시 보기:</strong> 고용이나 물가가 예상과 다르게 나오면 확률도 바로 바뀝니다.</li>\n</ul>\n<p>인상 확률 65%는 35%는 다르게 될 수 있다는 뜻이기도 합니다. 이미 많은 사람이 예상한 결과라면 발표가 나와도 가격이 크게 움직이지 않을 수 있습니다.</p>"];
foreach ($add as $id => $h) { $c = get_post($id)->post_content; if (strpos($c, '보는 법') !== false && preg_match('/<h2>[^<]*보는 법/u', $c)) { echo "$id have\n"; continue; }
  $k = strpos($c, 'cb-def'); $e = strpos($c, '</p>', $k); if ($k === false) { echo "$id skip\n"; continue; } $c = substr($c, 0, $e + 4) . $h . substr($c, $e + 4); echo "$id add\n"; if ($apply) { $wpdb->update($wpdb->posts, ['post_content' => $c], ['ID' => $id]); clean_post_cache($id); } }
if ($apply && class_exists('RankMath\Sitemap\Cache')) { RankMath\Sitemap\Cache::invalidate_storage(); echo "sitemap reset\n"; }
