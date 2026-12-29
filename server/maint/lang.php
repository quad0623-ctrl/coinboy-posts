<?php
// maint/lang/{en,ja}.json 으로 영어·일본어 페이지를 만들거나 고친다. ko: 짝이 되는 한국어 글 주소 또는 'home' [apply]
$apply = in_array('apply', $args); $map = get_option('cb_lang_map', []); $n = 0;
foreach (['en', 'ja'] as $l) {
  $J = json_decode(file_get_contents(__DIR__ . "/lang/$l.json"), true); $hub = 0;
  foreach ($J as $slug => $r) {
    $path = $slug === '' ? $l : "$l/$slug"; $o = get_page_by_path($path); $ko = $r['ko'] === 'home' ? 82 : (get_page_by_path($r['ko'], OBJECT, 'post')->ID ?? 0);
    if (!$ko) { echo "NO KO $path\n"; continue; }
    echo "$path " . ($o ? $o->ID : 'new') . " ko $ko t " . mb_strlen($r['t']) . ' d ' . mb_strlen($r['d']) . ' len ' . mb_strlen(strip_tags($r['h'])) . "\n"; $n++; if (!$apply) continue;
    $d = ['post_title' => $r['t'], 'post_name' => $slug ?: $l, 'post_type' => 'page', 'post_status' => 'publish', 'post_author' => 1, 'post_content' => $r['h'], 'post_excerpt' => $r['d'], 'comment_status' => 'closed', 'post_parent' => $slug === '' ? 0 : $hub]; if ($o) $d['ID'] = $o->ID;
    $id = wp_insert_post(wp_slash($d), true); if (is_wp_error($id)) exit($id->get_error_message()); if ($slug === '') $hub = $id;
    update_post_meta($id, 'rank_math_description', $r['d']); update_post_meta($id, 'rank_math_title', $r['t'] . ' | Coinboy'); if (!empty($r['k'])) update_post_meta($id, 'rank_math_focus_keyword', $r['k']);
    $map[$ko][$l] = $id; $th = get_post_thumbnail_id($ko); if ($th && $slug !== '') set_post_thumbnail($id, $th);
  }
}
if ($apply) { update_option('cb_lang_map', $map); RankMath\Sitemap\Cache::invalidate_storage(); }
echo ($apply ? 'APPLIED ' : 'DRY ') . "$n " . json_encode($map) . "\n";
