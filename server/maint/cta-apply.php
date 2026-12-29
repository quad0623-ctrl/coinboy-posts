<?php
// 예전 글의 JBit 안내를 주제별 안내로 교체. wp eval-file cta-apply.php [apply]
require_once dirname(__DIR__) . '/cta.php'; global $wpdb; $apply = in_array('apply', $args);
$re = '#(?:(<h([2-4])[^>]*>)모의투자로 먼저 연습하기(</h\2>))?((?:\s|<!-- /?wp:(?:heading|paragraph)[^>]*-->)*)<p>(?:(?!</p>).)*kr\.sianlab\.jjabbit(?:(?!</p>).)*이 블로그 운영자가 만든 앱입니다(?:(?!</p>).)*</p>#su';
$n = []; $miss = [];
foreach ($wpdb->get_results("select ID,post_title,post_content from $wpdb->posts where post_type='post' and post_status='publish' and post_content like '%운영자가 만든 앱입니다%'") as $p) {
  [$h, $html, $k] = cb_cta($p->post_title); $self = $p->ID == 264;
  $c = preg_replace_callback($re, function ($m) use ($h, $html, $self) {
    if ($self) return '';
    $head = $m[1] !== '' && $h !== '' ? $m[1] . $h . $m[3] : '';
    $gap = $m[1] !== '' && $h === '' ? str_replace(['<!-- /wp:heading -->'], '', $m[4]) : $m[4];
    return $head . $gap . $html;
  }, $p->post_content, -1, $r);
  if (!$r || $c === null) { $miss[] = $p->ID; continue; }
  $n[$k] = ($n[$k] ?? 0) + 1; if ($r > 1) echo "x$r $p->ID\n";
  if ($apply) { $wpdb->update($wpdb->posts, ['post_content' => $c], ['ID' => $p->ID]); clean_post_cache($p->ID); }
}
arsort($n); echo ($apply ? 'APPLIED ' : 'DRY ') . json_encode($n) . ' total ' . array_sum($n) . ' miss ' . implode(',', $miss) . "\n";
if ($apply) { $css = wp_get_custom_css(); if (strpos($css, '.cb-cta') === false) wp_update_custom_css_post($css . "\n.cb-cta{padding:16px 18px;border:1px solid #cbd5e1;border-radius:8px;background:#f8fafc}\n.cb-cta small{color:#64748b}\n"); }
