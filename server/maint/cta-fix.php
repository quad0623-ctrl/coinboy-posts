<?php
// 고쳐 쓴 글의 JBit 안내를 새 제목에 맞춘다
require_once dirname(__DIR__) . '/cta.php'; global $wpdb; $n = 0;
foreach (array_keys(json_decode(file_get_contents(__DIR__ . '/rewrite.json'), true)) as $id) {
  $p = get_post($id); [$h, $html, $k] = cb_cta($p->post_title);
  $c = preg_replace('#(?:(?:<!-- wp:heading[^>]*-->\s*)?<h2[^>]*>JBit[^<]*</h2>\s*(?:<!-- /wp:heading -->\s*)?)?((?:<!-- wp:paragraph[^>]*-->\s*)?)<p class="cb-cta">.*?</p>#su', ($h ? "<h2>$h</h2>\n" : '') . '$1' . str_replace('$', '\$', $html), $p->post_content, 1);
  if ($c && $c !== $p->post_content) { $wpdb->update($wpdb->posts, ['post_content' => $c], ['ID' => $id]); clean_post_cache($id); $n++; }
}
echo "cta $n\n";
