<?php
// 본문의 ≠ 표기를 문장으로 바꾼다. 링크 글자는 건드리지 않는다 [apply]
require __DIR__ . '/ne.php'; $man = require __DIR__ . '/ne-map.php'; uksort($man, fn($a, $b) => strlen($b) - strlen($a));
global $wpdb; $apply = in_array('apply', $args); $n = 0; $left = [];
foreach ($wpdb->get_results("select ID,post_content from $wpdb->posts where post_type='post' and post_status='publish' and post_content like '%≠%'") as $p) {
  $c = implode('', array_map(fn($t) => $t === '' || $t[0] === '<' || strpos($t, '≠') === false ? $t : ne_text($t, $man), preg_split('/(<[^>]+>)/u', $p->post_content, -1, PREG_SPLIT_DELIM_CAPTURE)));
  if (preg_match_all('/.{0,40}≠.{0,40}/u', $c, $m)) foreach ($m[0] as $x) $left[] = "$p->ID $x"; $n++;
  if ($apply && $c !== $p->post_content) { $wpdb->update($wpdb->posts, ['post_content' => $c], ['ID' => $p->ID]); clean_post_cache($p->ID); }
}
echo ($apply ? 'APPLIED ' : 'DRY ') . "$n posts, left " . count($left) . "\n" . implode("\n", array_slice($left, 0, 30)) . "\n";
