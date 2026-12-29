<?php
// /opt/cb/photos/<번호>.jpg 를 미디어로 등록. 1200x675로 자른다
require_once ABSPATH . 'wp-admin/includes/image.php'; $d = json_decode(file_get_contents(dirname(__DIR__) . '/photos.json'), true); $n = 0; $bad = [];
foreach ($d['groups'] as $g => $x) foreach ($x['ids'] as $id) {
  if (get_posts(['post_type' => 'attachment', 'post_status' => 'inherit', 'fields' => 'ids', 'meta_query' => [['key' => '_cb_photo', 'value' => $g], ['key' => '_cb_photo_id', 'value' => $id]]])) continue;
  $e = wp_get_image_editor("/opt/cb/photos/$id.jpg"); if (is_wp_error($e)) { $bad[] = $id; continue; }
  $s = $e->get_size(); if ($s['width'] < 1200) { $bad[] = "$id {$s['width']}"; continue; }
  $e->resize(1200, 675, true); $e->set_quality(80); $u = wp_upload_dir();
  $f = $e->save($u['path'] . '/' . wp_unique_filename($u['path'], "photo-$g-" . (++$n) . '.jpg'), 'image/jpeg'); if (is_wp_error($f)) { $bad[] = $id; continue; }
  $a = wp_insert_attachment(['post_mime_type' => 'image/jpeg', 'post_title' => $x['alt'], 'post_status' => 'inherit', 'post_content' => "Unsplash https://unsplash.com/photos/$id"], $f['path']);
  wp_update_attachment_metadata($a, wp_generate_attachment_metadata($a, $f['path']));
  foreach (['_wp_attachment_image_alt' => $x['alt'], '_cb_photo' => $g, '_cb_photo_id' => $id, '_cb_used' => 0, '_cb_seq' => 0] as $k => $v) update_post_meta($a, $k, $v);
}
echo "imported $n bad " . implode(' ', $bad) . "\n";
