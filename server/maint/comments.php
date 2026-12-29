<?php
// 스팸함과 휴지통 글의 댓글에서 사람이 쓴 것 같은 댓글을 찾는다(읽기 전용)
global $wpdb; $r = $wpdb->get_results("select * from $wpdb->comments where comment_approved in ('spam','post-trashed','0','trash') order by comment_ID");
$dup = array_count_values(array_map(fn($x) => md5(mb_substr($x->comment_content, 0, 60)), $r)); $ip = array_count_values(array_column($r, 'comment_author_IP')); $k = ['link' => 0, 'url' => 0, 'dup' => 0, 'rest' => 0, 'ko' => 0]; $out = [];
foreach ($r as $x) {
  $c = trim(preg_replace('/\s+/u', ' ', strip_tags($x->comment_content))); $ko = preg_match_all('/[가-힣]/u', $c); $k['ko'] += $ko > 3;
  $l = preg_match('#https?:|www\.|\[url|<a |\.(com|ru|net|org|xyz|top)\b#i', $x->comment_content);
  if ($ko <= 3) { if ($l) { $k['link']++; continue; } if ($x->comment_author_url) { $k['url']++; continue; } if ($dup[md5(mb_substr($x->comment_content, 0, 60))] > 1) { $k['dup']++; continue; } }
  $k['rest']++; $out[] = "$x->comment_ID " . ($ko > 3 ? 'K' : '-') . ($l ? 'L' : '-') . ($x->comment_author_url ? 'U' : '-') . " ip{$ip[$x->comment_author_IP]} p$x->comment_post_ID " . mb_substr($x->comment_author, 0, 12) . ': ' . mb_substr($c, 0, 95);
}
echo count($r) . ' ' . json_encode($k) . "\n" . implode("\n", $out) . "\n";
