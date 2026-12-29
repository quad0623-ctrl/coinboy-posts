<?php
// 목록 항목의 블로그 내부 링크 글자를 연결된 글의 현재 제목으로 맞춘다. [apply]
global $wpdb; $apply = in_array('apply', $args); $n = 0; $seen = []; $bad = [];
$by = [];
foreach ($wpdb->get_results("select ID,post_name,post_title from $wpdb->posts where post_type='post' and post_status='publish'") as $r) $by[strtolower(urldecode($r->post_name))] = $r->post_title;
foreach ($wpdb->get_results("select ID,post_content from $wpdb->posts where post_type='post' and post_status='publish'") as $p) {
  $c = preg_replace_callback('#(<li>\s*<a [^>]*href="https://coinboy\.blog/([^"/]+)/?"[^>]*>)(.*?)(</a>)#su', function ($m) use ($by, &$n, &$bad, $p) {
    $k = strtolower(urldecode($m[2])); if (!isset($by[$k])) { $bad[] = "$p->ID:" . mb_substr($k, 0, 30); return $m[0]; }
    $t = esc_html($by[$k]); if (trim(strip_tags($m[3])) === $t) return $m[0];
    if (html_entity_decode(strip_tags($m[3]), ENT_QUOTES, 'UTF-8') === html_entity_decode($t, ENT_QUOTES, 'UTF-8')) return $m[0];
    $n++; return $m[1] . $t . $m[4];
  }, $p->post_content);
  if ($apply && $c !== null && $c !== $p->post_content) { $wpdb->update($wpdb->posts, ['post_content' => $c], ['ID' => $p->ID]); clean_post_cache($p->ID); }
}
echo ($apply ? 'APPLIED ' : 'DRY ') . "$n unresolved: " . implode(' ', $bad) . "\n";
echo 'anchors with ≠: ' . count(preg_grep('#<a [^>]*>[^<]*≠[^<]*</a>#u', $wpdb->get_col("select post_content from $wpdb->posts where post_type='post' and post_status='publish'"))) . " posts\n";
