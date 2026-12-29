<?php
$css = wp_get_custom_css();
$css = str_replace(['.page:not(.home)', '.single .'], ['body.page:not(.home)', 'body.single .'], $css);
wp_update_custom_css_post($css);
update_post_meta(82, 'rank_math_title', '코인보이 | 쉬운 코인 시황과 초보 투자 가이드');
update_post_meta(82, 'rank_math_description', '비트코인과 이더리움 시세, ETF 자금, 금리와 규제 소식을 쉬운 말로 정리합니다. 처음 투자하는 분을 위한 지갑 보안, 레버리지, 손절 가이드도 있습니다.');
global $wpdb;
foreach ($wpdb->get_results("select option_name, option_value from $wpdb->options where option_name like '%toc%'") as $o) {
  if (stripos($o->option_name, 'transient') !== false) continue;
  $v = get_option($o->option_name);
  if (is_array($v)) { $c = 0; array_walk_recursive($v, function (&$x) use (&$c) { if ($x === 'Contents') { $x = '목차'; $c++; } }); if ($c) update_option($o->option_name, $v); }
  elseif ($v === 'Contents') update_option($o->option_name, '목차');
  echo $o->option_name . ' ' . substr($o->option_value, 0, 160) . "\n";
}
echo 'rm titles left: ' . $wpdb->get_var("select count(*) from $wpdb->postmeta m join $wpdb->posts p on p.ID=m.post_id where m.meta_key='rank_math_title' and p.post_type='post' and p.post_status='publish'") . "\n";
echo '≠ titles: ' . $wpdb->get_var("select count(*) from $wpdb->posts where post_type='post' and post_status='publish' and post_title like '%≠%'") . "\n";
echo 'nothumb: ' . implode(',', get_posts(['numberposts' => -1, 'fields' => 'ids', 'meta_query' => [['key' => '_thumbnail_id', 'compare' => 'NOT EXISTS']]])) . "\n";
