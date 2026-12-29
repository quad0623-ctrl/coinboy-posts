<?php
// 날짜가 있는 시황 글의 첫 소제목 앞에 그날까지의 비트코인 가격 그래프를 넣는다 [apply]
require_once ABSPATH . 'wp-admin/includes/image.php'; global $wpdb; $apply = in_array('apply', $args); $dir = dirname(__DIR__, 2) . '/img/chart'; $n = 0; $miss = [];
foreach (json_decode(file_get_contents("$dir/alt.json"), true) as $id => $alt) {
  $p = get_post($id); if (!$p || strpos($p->post_content, 'cb-chart') !== false) continue;
  if (!preg_match('/<!-- wp:heading[^>]*-->\s*<h2|<h2/', $p->post_content, $m, PREG_OFFSET_CAPTURE)) { $miss[] = $id; continue; }
  $n++; if (!$apply) continue;
  $b = wp_upload_bits("btc-chart-$id.png", null, file_get_contents("$dir/$id.png")); if ($b['error']) { $miss[] = $id; continue; }
  $a = wp_insert_attachment(['post_mime_type' => 'image/png', 'post_title' => $alt, 'post_status' => 'inherit'], $b['file'], $id); update_post_meta($a, '_wp_attachment_image_alt', $alt);
  [$w, $h] = getimagesize($b['file']);
  $f = '<figure class="wp-block-image cb-chart"><img src="' . esc_url($b['url']) . '" alt="' . esc_attr($alt) . "\" width=\"$w\" height=\"$h\" loading=\"lazy\"><figcaption>비트코인 일간 종가(달러, UTC 기준). 자료: Bitstamp, bitcoinyears.com</figcaption></figure>\n";
  $k = $m[0][1]; $wpdb->update($wpdb->posts, ['post_content' => substr($p->post_content, 0, $k) . $f . substr($p->post_content, $k)], ['ID' => $id]); clean_post_cache($id);
}
echo ($apply ? 'APPLIED ' : 'DRY ') . "$n miss " . implode(',', $miss) . "\n";
