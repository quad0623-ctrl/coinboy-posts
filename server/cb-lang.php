<?php
// 영어·일본어 페이지(/en/, /ja/): 화면 언어, 메뉴, 언어 전환, 검색엔진용 다른 언어판 표시(hreflang). (wp-content/mu-plugins)
// 연결표는 옵션 cb_lang_map = [한국어 글 번호 => ['en' => 페이지 번호, 'ja' => 페이지 번호]]
function cb_lang() { static $l = null; return $l ??= (!is_admin() && preg_match('#^/(en|ja)(/|$|\?)#', $_SERVER['REQUEST_URI'] ?? '', $m)) ? $m[1] : 'ko'; }
function cb_lang_set($id) {
  foreach (get_option('cb_lang_map', []) as $ko => $t) if ($id == $ko || in_array($id, $t)) {
    $r = ['ko' => get_permalink($ko)]; foreach ($t as $l => $p) if (get_post_status($p) === 'publish') $r[$l] = get_permalink($p);
    return count($r) > 1 ? $r : [];
  }
  return [];
}
if (cb_lang() !== 'ko') {
  add_filter('locale', fn() => cb_lang() === 'ja' ? 'ja' : 'en_US');
  add_filter('option_blogname', fn() => 'Coinboy');
  add_filter('rank_math/opengraph/facebook/og_site_name', fn() => 'Coinboy');
  add_filter('option_blogdescription', fn() => cb_lang() === 'ja' ? '無料の仮想通貨計算機' : 'Free crypto calculators');
  add_filter('wp_nav_menu_items', function ($h, $a) {
    if (($a->theme_location ?? '') !== 'primary') return $h;
    $l = cb_lang(); $n = $l === 'ja' ? ['ホーム', 'ナンピン', '清算価格', '損切り', '運試しテスト'] : ['Home', 'Average price', 'Liquidation', 'Stop-loss', 'Luck Test'];
    $u = ["/$l/", "/$l/average-price-calculator/", "/$l/liquidation-price-calculator/", "/$l/stop-loss-calculator/", "/gatchatest/$l/"]; $o = '';
    foreach ($u as $i => $x) $o .= '<li class="menu-item"><a href="' . home_url($x) . "\">$n[$i]</a></li>";
    return $o;
  }, 10, 2);
  // 한국어 하단 문구와 앱 소개, 큰 대표 사진은 빼고 짧은 안내만 보여 준다
  add_filter('sidebars_widgets', fn() => ['wp_inactive_widgets' => []]);
  add_filter('generate_copyright', fn() => '© ' . wp_date('Y') . ' Coinboy. ' . (cb_lang() === 'ja' ? '掲載内容は参考情報であり、投資を勧めるものではありません。' : 'For reference only, not investment advice.'), 999);
  add_action('wp', function () { remove_action('generate_after_header', 'generate_featured_page_header', 10); });
  add_filter('the_content', fn($c) => str_replace('>목차<', cb_lang() === 'ja' ? '>目次<' : '>Contents<', $c), 150);
  add_action('wp_head', function () { echo '<style>.gtranslate_wrapper,.gt_float_switcher{display:none!important}</style>'; });
}
add_action('wp_head', function () {
  if (!is_singular()) return; $s = cb_lang_set(get_queried_object_id()); if (!$s) return;
  foreach ($s as $l => $u) echo "<link rel=\"alternate\" hreflang=\"$l\" href=\"" . esc_url($u) . "\">\n";
  echo '<link rel="alternate" hreflang="x-default" href="' . esc_url($s['en'] ?? $s['ko']) . "\">\n";
}, 2);
add_filter('the_content', function ($c) {
  if (!is_singular() || !in_the_loop() || !is_main_query()) return $c; $s = cb_lang_set(get_the_ID()); if (!$s) return $c;
  $n = ['ko' => '한국어', 'en' => 'English', 'ja' => '日本語']; $o = [];
  foreach ($s as $l => $u) $o[] = $l === cb_lang() ? "<strong>$n[$l]</strong>" : '<a href="' . esc_url($u) . "\" hreflang=\"$l\" lang=\"$l\">$n[$l]</a>";
  return '<p class="cb-langs"><small>' . implode(' · ', $o) . "</small></p>\n" . $c;
}, 200);
