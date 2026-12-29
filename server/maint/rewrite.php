<?php
// 6월 글 본문을 rewrite.json 내용으로 교체. JBit 안내부터 끝(관련 글, 면책)까지는 유지 [apply]
global $wpdb; $apply = in_array('apply', $args); $n = 0;
foreach (json_decode(file_get_contents(__DIR__ . '/rewrite.json'), true) as $id => $r) {
  $p = get_post($id); $c = $p->post_content; $k = strpos($c, 'class="cb-cta"'); if (!$p || $k === false) { echo "SKIP $id\n"; continue; }
  $s = strrpos(substr($c, 0, $k), '<p'); $b = strrpos(substr($c, 0, $s), '<!-- wp:paragraph'); if ($b !== false && $s - $b < 60) $s = $b;
  if (preg_match('#(?:<!-- wp:heading[^>]*-->\s*)?<h[23][^>]*>[^<]*</h[23]>\s*(?:<!-- /wp:heading -->\s*)?$#u', substr($c, 0, $s), $m)) $s -= strlen($m[0]);
  $tail = substr($c, $s); echo "$id tail " . strlen($tail) . ' ' . mb_substr(preg_replace('/\s+/u', ' ', strip_tags($tail)), 0, 45) . ' … ' . substr_count($tail, '<li>') . "\n"; $n++;
  if (!$apply) continue;
  $wpdb->update($wpdb->posts, ['post_content' => $r['h'] . "\n" . $tail, 'post_title' => $r['t'], 'post_excerpt' => $r['d'], 'post_modified' => current_time('mysql'), 'post_modified_gmt' => current_time('mysql', 1)], ['ID' => $id]);
  update_post_meta($id, 'rank_math_description', wp_slash($r['d'])); if (get_post_meta($id, 'rank_math_title', true)) delete_post_meta($id, 'rank_math_title');
  clean_post_cache($id);
}
echo ($apply ? 'APPLIED ' : 'DRY ') . "$n\n";
