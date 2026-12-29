<?php
// 글을 휴지통으로 옮기고 옛 주소는 남길 글로 연결한다(워드프레스 기본 옛 주소 이동). [hits|apply]
$map = [817 => 374, 772 => 766, 935 => 700, 1012 => 700, 859 => 354, 904 => 404, 997 => 689, 830 => 501, 976 => 898, 957 => 941, 970 => 622];
global $wpdb; $apply = in_array('apply', $args);
if (in_array('hits', $args)) {
  $c = array_fill_keys(array_merge(array_keys($map), array_values(array_filter($map))), 0); $first = $last = '';
  while (($l = fgets(STDIN)) !== false) {
    if (!preg_match('/\[([^\]]+)\] "GET (\S+)[^"]*" 200 .*"([^"]*)"$/', trim($l), $m) || preg_match('/bot|crawl|spider|curl|python|wp|slurp|facebook|preview|headless|Claude/i', $m[3])) continue;
    $u = strtolower($m[2]); foreach ($c as $id => $_) { static $s = []; $s[$id] = $s[$id] ?? get_post($id)->post_name; if ($s[$id] && strpos($u, '/' . $s[$id]) === 0) $c[$id]++; }
  }
  foreach ($c as $id => $n) echo "$id $n " . get_post_status($id) . ' ' . get_the_title($id) . "\n"; return;
}
$url = fn($id) => 'https://coinboy.blog/' . get_post($id)->post_name . '/'; $go = []; $slug = [];
foreach ($map as $a => $b) { if (get_post_status($a) === 'publish') { $slug[$a] = get_post($a)->post_name; $go[strtolower(urldecode($slug[$a]))] = $b; } if ($b && get_post_status($b) !== 'publish') exit("STOP $b\n"); }
$n = 0;
foreach ($wpdb->get_results("select ID,post_content from $wpdb->posts where post_status='publish' and post_type in ('post','page')") as $p) {
  if (isset($map[$p->ID])) continue; $seen = [];
  $c = preg_replace_callback('#(<li>\s*)?<a [^>]*href="https://coinboy\.blog/([^"/]+)/?"[^>]*>(.*?)</a>(\s*</li>\s*)?#su', function ($m) use ($go, $url, $p, &$seen) {
    $k = strtolower(urldecode($m[2])); $li = $m[1] !== '' && !empty($m[4]); $t = null;
    if (array_key_exists($k, $go)) { $t = $go[$k]; if (!$t || $t == $p->ID) return $li ? '' : $m[1] . $m[3] . ($m[4] ?? ''); $k = strtolower(urldecode(get_post($t)->post_name)); }
    if ($li && isset($seen[$k])) return $t ? '' : $m[0]; if ($li) $seen[$k] = 1;
    return $t ? $m[1] . '<a href="' . $url($t) . '">' . esc_html(get_the_title($t)) . '</a>' . ($m[4] ?? '') : $m[0];
  }, $p->post_content);
  if ($c === null || $c === $p->post_content) continue; $n++;
  if (strpos($c, '<ul class="wp-block-list"></ul>') !== false || preg_match('#<ul[^>]*>\s*</ul>#', $c)) echo "빈 목록 $p->ID\n";
  if ($apply) { $wpdb->update($wpdb->posts, ['post_content' => $c], ['ID' => $p->ID]); clean_post_cache($p->ID); }
}
if ($apply) foreach ($map as $a => $b) { $ok = wp_trash_post($a); if ($b && isset($slug[$a])) add_post_meta($b, '_wp_old_slug', $slug[$a]); echo "$a " . get_post_status($a) . ($b ? " -> $b" : '') . "\n"; }
echo ($apply ? 'APPLIED ' : 'DRY ') . "links in $n posts\n";
if ($apply) foreach ($slug as $a => $s) { $r = wp_remote_get("https://coinboy.blog/$s/", ['redirection' => 0, 'timeout' => 15]); echo "$a " . wp_remote_retrieve_response_code($r) . ' ' . substr(urldecode((string) wp_remote_retrieve_header($r, 'location')), 0, 70) . "\n"; }
