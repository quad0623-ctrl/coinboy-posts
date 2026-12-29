<?php
// 글마다 제목에 맞는 대표 사진을 넣는다. 앱 소개 글은 원래 그림을 유지 [apply]
require_once dirname(__DIR__) . '/photo.php'; $apply = in_array('apply', $args); $n = 0; $c = [];
foreach (get_posts(['numberposts' => -1, 'post_status' => 'publish', 'orderby' => 'date', 'order' => 'ASC']) as $p) {
  if (in_array($p->ID, [259, 264, 1063]) || get_post_meta($p->ID, '_cb_photo_set', true)) continue;
  $g = cb_photo_group($p->post_title); $c[$g] = ($c[$g] ?? 0) + 1; $n++; if (!$apply) continue;
  $a = cb_photo_pick($g); if (!$a) { echo "no photo $g\n"; continue; }
  add_post_meta($p->ID, '_cb_text_thumb', (int) get_post_thumbnail_id($p->ID), true); set_post_thumbnail($p->ID, $a); update_post_meta($p->ID, '_cb_photo_set', 1);
}
arsort($c); echo ($apply ? 'APPLIED ' : 'DRY ') . "$n " . json_encode($c) . "\n";
