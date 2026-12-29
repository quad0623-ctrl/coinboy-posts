<?php
// 검색 로봇이 글을 먼저 읽도록 태그·댓글 피드와 쓰지 않는 주소 안내를 없애고, MJ12 봇을 막는다. 다시 쓴 글에는 수정일을 보여 준다. (wp-content/mu-plugins)
remove_action('wp_head', 'feed_links_extra', 3);
add_filter('feed_links_show_comments_feed', '__return_false');
foreach (['rest_output_link_wp_head' => 10, 'wp_oembed_add_discovery_links' => 10, 'rsd_link' => 10, 'wp_shortlink_wp_head' => 10, 'wp_generator' => 10, 'print_emoji_detection_script' => 7] as $f => $p) remove_action('wp_head', $f, $p);
remove_action('template_redirect', 'rest_output_link_header', 11);
remove_action('wp_print_styles', 'print_emoji_styles');
add_action('template_redirect', function () {
  if (!is_feed() || !(is_comment_feed() || is_archive() || is_singular() || is_search())) return; // 기본 /feed/는 유지
  wp_safe_redirect(preg_replace('#(comments/)?feed(/[a-z0-9]+)?/?(\?.*)?$#', '', home_url($_SERVER['REQUEST_URI'])), 301); exit;
}, 1);
add_filter('robots_txt', fn($t) => $t . "\nUser-agent: MJ12bot\nDisallow: /\n", 99);
add_filter('generate_post_date_output', function ($o) {
  $d = is_singular('post') ? get_post_meta(get_the_ID(), '_cb_reviewed', true) : '';
  return $d ? $o . '<span class="cb-updated">수정: ' . esc_html(wp_date('Y년 m월 d일', strtotime("$d 12:00"))) . '</span> ' : $o;
});
// 워드프레스 글이 아닌 운빨테스트 웹앱도 사이트맵에 넣는다
add_filter('rank_math/sitemap/page_content', function ($x) {
  $f = ABSPATH . 'gatchatest/index.html';
  if (is_file($f)) foreach (['', 'ko/', 'en/', 'ja/', 'zh-tw/'] as $l) if ($l === '' || is_file(dirname($f) . "/{$l}index.php")) $x .= "\t<url>\n\t\t<loc>https://coinboy.blog/gatchatest/$l</loc>\n\t\t<lastmod>" . gmdate('c', filemtime($f)) . "</lastmod>\n\t</url>\n";
  return $x;
});
