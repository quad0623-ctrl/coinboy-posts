<?php
// 클로드 프로 추천 글 게시 (한 번만). [apply]
require_once '/opt/cb/repo/server/photo.php';
$t = '클로드 프로 무료 체험 1주일 받는 법, 자동결제 해지까지 정리'; $slug = 'claude-pro-free-trial'; $u = 'https://claude.ai/referral/Za-mvlq_ig?s=android';
$d = '클로드 프로를 7일 동안 무료로 써 볼 수 있는 초대 링크와 받는 방법, 대상 조건, 자동결제 해지 주의점을 정리했습니다.';
$p = fn($x) => "<!-- wp:paragraph -->\n<p>$x</p>\n<!-- /wp:paragraph -->\n"; $h = fn($x) => "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">$x</h2>\n<!-- /wp:heading -->\n";
$l = fn($o, ...$x) => '<!-- wp:list ' . ($o ? '{"ordered":true} ' : '') . "-->\n<" . ($o ? 'ol' : 'ul') . ' class="wp-block-list">' . implode('', array_map(fn($i) => "<li>$i</li>", $x)) . '</' . ($o ? 'ol' : 'ul') . ">\n<!-- /wp:list -->\n";
$c = $p('※ 이 글에는 추천 링크가 있습니다. 링크로 가입한 분이 유료로 전환하면 저는 보상을 받을 수 있습니다.')
 . $p('클로드 프로를 결제하기 전에 7일 동안 무료로 써 볼 수 있는 초대 링크를 공유합니다.')
 . $p('👉 <a href="' . $u . '" target="_blank" rel="sponsored nofollow noopener">' . $u . '</a>')
 . $h('누가 받을 수 있나요?') . $p('클로드 유료 요금제나 무료 체험을 한 번도 쓴 적이 없는 분만 받을 수 있습니다. 수량이 정해진 선착순이라 링크가 마감됐을 수도 있습니다.')
 . $h('받는 방법') . $l(1, '위 링크를 엽니다.', '클로드 계정으로 로그인하거나 새로 가입합니다.', '화면에 7일 무료와 이후 요금이 나오는지 확인하고 시작합니다.')
 . $h('자동결제는 꼭 확인하세요') . $p('7일이 지나면 정상 요금으로 자동 결제됩니다. 계속 쓸 생각이 없다면 시작한 날 바로 달력에 해지 알림을 넣어 두세요.')
 . $h('제가 써 본 일') . $p('저는 블로그를 정리하는 데 썼습니다. 오래된 글 제목 고치기, 겹치는 글 합치기, 방문자 기록 분석을 맡겼습니다. 다만 숫자를 잘못 해석한 적도 있어서, 중요한 내용은 직접 확인하는 것이 좋습니다.')
 . $h('7일 동안 해 볼 것') . $l(0, '1~2일: 긴 문서 요약, 메일 초안 쓰기', '3~5일: 미뤄 둔 일 하나를 끝까지 맡겨 보기', '6일: 돈을 낼 만큼 썼는지 보고 유지나 해지 정하기');
$old = get_page_by_path($slug, OBJECT, 'post'); echo 'exists ' . ($old ? $old->ID : 0) . ' cat ' . get_cat_name(60) . ' len ' . mb_strlen(strip_tags($c)) . "\n";
if (!in_array('apply', $args) || $old) return;
$id = wp_insert_post(wp_slash(['post_title' => $t, 'post_name' => $slug, 'post_content' => $c, 'post_excerpt' => $d, 'post_status' => 'publish', 'post_author' => 1, 'post_category' => [60], 'tags_input' => ['클로드프로', '클로드무료체험', '클로드AI', 'ClaudePro', '클로드사용법', 'AI추천', '생성형AI']]), true);
if (is_wp_error($id)) exit($id->get_error_message() . "\n");
update_post_meta($id, 'rank_math_description', $d); update_post_meta($id, 'rank_math_focus_keyword', '클로드 프로 무료 체험');
if ($a = cb_photo_pick('robot')) set_post_thumbnail($id, $a);
echo "PUBLISHED $id " . get_permalink($id) . " thumb $a\n";
