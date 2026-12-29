<?php
// 글 제목에 맞는 사진(Unsplash 무료 사진)을 고른다. 묶음과 사진 번호는 photos.json
function cb_photo_group($title) {
  static $d = null; $d = $d ?: json_decode(file_get_contents(__DIR__ . '/photos.json'), true);
  foreach ($d['rules'] as [$re, $g]) if (preg_match("/$re/u", $title)) return $g;
  return 'btc';
}
// 묶음 안에서 가장 덜 쓰고 오래 전에 쓴 사진의 첨부파일 번호
function cb_photo_pick($group) {
  $a = get_posts(['post_type' => 'attachment', 'post_status' => 'inherit', 'numberposts' => -1, 'fields' => 'ids', 'meta_key' => '_cb_photo', 'meta_value' => $group]);
  if (!$a && $group !== 'btc') return cb_photo_pick('btc');
  if (!$a) return 0;
  usort($a, fn($x, $y) => [(int) get_post_meta($x, '_cb_used', true), (int) get_post_meta($x, '_cb_seq', true)] <=> [(int) get_post_meta($y, '_cb_used', true), (int) get_post_meta($y, '_cb_seq', true)]);
  $seq = (int) get_option('cb_photo_seq') + 1; update_option('cb_photo_seq', $seq, false);
  update_post_meta($a[0], '_cb_used', (int) get_post_meta($a[0], '_cb_used', true) + 1); update_post_meta($a[0], '_cb_seq', $seq);
  return $a[0];
}
