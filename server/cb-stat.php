<?php
// 어디서 들어왔는지 세는 방문 집계. 날짜, 출처, 주소별 횟수만 남기고 개인 정보나 쿠키는 쓰지 않는다. 70일 보관. (wp-content/mu-plugins)
// 읽기: /wp-json/cb/v1/stats?k=열쇠 (열쇠는 option cb_stat_key)
const CB_SRC = ['x', 'threads', 'instagram', 'google', 'naver', 'other', 'direct'];
function cb_stat_js() { return '<script>' . file_get_contents(__DIR__ . '/cb-stat.js.txt') . "</script>\n"; }
add_action('wp_footer', function () { if (!is_user_logged_in() && !is_404() && !is_preview()) echo cb_stat_js(); }, 40);
add_action('rest_api_init', function () {
  register_rest_route('cb/v1', '/hit', ['methods' => 'POST', 'permission_callback' => '__return_true', 'callback' => function ($r) {
    $s = (string) $r['s']; $p = rawurldecode((string) $r['p']);
    if (!in_array($s, CB_SRC, true) || !preg_match('#^/[\p{L}\p{N}/_.\-]{0,150}$#u', $p) || preg_match('/bot|crawl|spider|preview|headless|lighthouse|facebookexternalhit/i', $_SERVER['HTTP_USER_AGENT'] ?? 'bot')) return new WP_REST_Response(null, 204);
    $d = wp_date('Y-m-d'); $o = get_option('cb_stats', []); $n = &$o[$d][$s];
    $n['n'] = ($n['n'] ?? 0) + 1; if (isset($n['p'][$p]) || count($n['p'] ?? []) < 60) $n['p'][$p] = ($n['p'][$p] ?? 0) + 1; unset($n);
    if (count($o) > 70) { ksort($o); $o = array_slice($o, -70, null, true); }
    update_option('cb_stats', $o, false);
    return new WP_REST_Response(null, 204);
  }]);
  register_rest_route('cb/v1', '/stats', ['methods' => 'GET', 'permission_callback' => fn($r) => ($k = get_option('cb_stat_key')) && hash_equals($k, (string) $r['k']), 'callback' => function () {
    nocache_headers(); $o = get_option('cb_stats', []); krsort($o); return ['설명' => '날짜 > 출처 > n: 방문 수, p: 처음 들어온 주소별 수', '지금' => wp_date('Y-m-d H:i'), '집계' => $o ?: new stdClass];
  }]);
});
