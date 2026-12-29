<?php
// 1회용: 새 제목으로 썸네일을 다시 만든다. 이전 썸네일은 보관(_cb_old_thumb)
require_once ABSPATH . 'wp-admin/includes/image.php';
preg_match('/\$thumb = function.*?\n};\n/s', file_get_contents('/opt/cb/pub.php'), $m); eval(str_replace("wp_date('Y.m.d')", "\$p['date']", $m[0]));
$lim = (int) ($args[0] ?? 999); $n = 0;
foreach (get_posts(['numberposts' => -1, 'post_status' => 'publish', 'orderby' => 'ID', 'order' => 'DESC']) as $p) {
  if ($p->ID < 287 || $p->ID == 1072 || metadata_exists('post', $p->ID, '_cb_old_thumb')) continue;
  if ($n >= $lim) break;
  $b = $thumb(['title' => $p->post_title, 'date' => mysql2date('Y.m.d', $p->post_date)], 'cb-' . $p->ID);
  if (!empty($b['error'])) { echo "$p->ID {$b['error']}\n"; continue; }
  $a = wp_insert_attachment(['post_mime_type' => 'image/png', 'post_title' => $p->post_title, 'post_status' => 'inherit'], $b['file'], $p->ID);
  wp_update_attachment_metadata($a, wp_generate_attachment_metadata($a, $b['file']));
  update_post_meta($a, '_wp_attachment_image_alt', wp_slash($p->post_title));
  update_post_meta($p->ID, '_cb_old_thumb', (int) get_post_thumbnail_id($p->ID)); set_post_thumbnail($p->ID, $a); $n++;
}
echo "thumbs $n\n";
