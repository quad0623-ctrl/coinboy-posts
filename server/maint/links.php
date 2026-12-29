<?php
global $wpdb; $n = 0;
$rules = ['급락-후-반등-진짜' => 341, '바이낸스-63' => 929, '청산10억·etf4' => 976];
foreach ($wpdb->get_results("select ID,post_content from $wpdb->posts where post_status='publish' and post_type='post'") as $p) {
  $c = preg_replace_callback('#href="([^"]*coinboy\.blog/[^"]*)"#', function ($m) use ($rules, &$n, $p) {
    $u = urldecode($m[1]);
    foreach ($rules as $k => $id) if (strpos($u, $k) !== false && untrailingslashit($u) !== untrailingslashit(urldecode(get_permalink($id)))) { $n++; echo "$p->ID -> $id\n"; return 'href="' . esc_url(get_permalink($id)) . '"'; }
    return $m[0];
  }, $p->post_content);
  if ($c !== $p->post_content) { $wpdb->update($wpdb->posts, ['post_content' => $c], ['ID' => $p->ID]); clean_post_cache($p->ID); }
}
echo "fixed $n\n";
