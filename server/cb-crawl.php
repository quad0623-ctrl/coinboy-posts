<?php
// 검색 로봇이 글을 먼저 읽도록 태그·댓글 피드를 없애고, 방문을 만들지 않는 MJ12 봇을 막는다. (wp-content/mu-plugins)
remove_action('wp_head', 'feed_links_extra', 3);
add_filter('feed_links_show_comments_feed', '__return_false');
add_action('template_redirect', function () {
  if (!is_feed() || !(is_comment_feed() || is_archive() || is_singular() || is_search())) return; // 기본 /feed/는 유지
  wp_safe_redirect(preg_replace('#(comments/)?feed(/[a-z0-9]+)?/?(\?.*)?$#', '', home_url($_SERVER['REQUEST_URI'])), 301); exit;
}, 1);
add_filter('robots_txt', fn($t) => $t . "\nUser-agent: MJ12bot\nDisallow: /\n", 99);
