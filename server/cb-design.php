<?php
// 코인보이 화면 디자인. 끄려면: wp option update cb_design_on 0 (예전 화면으로 돌아간다). 미리 보기: 주소 뒤에 ?cbd=1 (wp-content/mu-plugins)
add_shortcode('cb_home', 'cb_d_home'); add_shortcode('cb_calcs', 'cb_d_calcs');
function cb_d_on() { return !is_admin() && (get_option('cb_design_on') || isset($_GET['cbd'])); }
function cb_d_l() { return function_exists('cb_lang') ? cb_lang() : 'ko'; }
function cb_d_ico($n) {
  $p = ['home' => '<path d="M3 11l9-8 9 8v9a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/>', 'chart' => '<path d="M4 20V4M4 20h16M8 15l4-5 3 3 5-7"/>', 'book' => '<path d="M4 5a2 2 0 0 1 2-2h13v16H6a2 2 0 0 0-2 2zM4 19a2 2 0 0 0 2 2h13"/>', 'calc' => '<rect x="5" y="3" width="14" height="18" rx="2"/><path d="M8.5 7.5h7M8.5 12h.01M12 12h.01M15.5 12h.01M8.5 16h.01M12 16h.01M15.5 16h.01"/>', 'search' => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/>', 'moon' => '<path d="M20 14.5A8 8 0 0 1 9.5 4 8 8 0 1 0 20 14.5z"/>', 'share' => '<path d="M12 15V4M8 7.5L12 3.5l4 4M5 12v7a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-7"/>'][$n];
  return "<svg viewBox=\"0 0 24 24\" width=\"22\" height=\"22\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"1.8\" stroke-linecap=\"round\" stroke-linejoin=\"round\" aria-hidden=\"true\">$p</svg>";
}
function cb_d_terms() { return [['펀딩비', 'funding-fee-meaning-calculation'], ['코인 세금', 901], ['공포탐욕지수', 622], ['숏스퀴즈', 756], ['미결제약정', 583], ['격리·교차 마진', 132], ['페드워치', 648], ['FOMC 일정', 404]]; }
function cb_d_chips() { $h = ''; foreach (cb_d_terms() as [$t, $i]) { $u = is_int($i) ? get_permalink($i) : home_url("/$i/"); $h .= '<a href="' . esc_url($u) . "\">$t</a>"; } return "<div class=\"cb-chips\">$h</div>"; }
function cb_d_form($id) { return '<form class="cb-sform" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . cb_d_ico('search') . "<label class=\"screen-reader-text\" for=\"$id\">글 검색</label><input id=\"$id\" type=\"search\" name=\"s\" placeholder=\"궁금한 코인 용어를 찾아보세요\"><button type=\"submit\">검색</button></form>"; }
function cb_d_card($p, $big = false) {
  $c = get_the_category($p->ID)[0] ?? null; $u = esc_url(get_permalink($p));
  return '<article class="cb-card' . ($big ? ' big' : '') . "\"><a class=\"th\" href=\"$u\" tabindex=\"-1\" aria-hidden=\"true\">" . get_the_post_thumbnail($p, 'medium_large', ['loading' => $big ? 'eager' : 'lazy', 'alt' => '']) . '</a><div class="tx"><h3><a href="' . $u . '">' . esc_html(get_the_title($p)) . '</a></h3>' . ($big ? '<p>' . esc_html(wp_trim_words(get_the_excerpt($p), 40, '…')) . '</p>' : '') . '<span class="mt">' . ($c ? esc_html($c->name) . ' · ' : '') . get_the_date('n월 j일', $p) . '</span></div></article>';
}
function cb_d_calcs() {
  $h = ''; foreach ([['average-price-calculator', '물타기', '더 샀을 때 평균 단가와 본전 가격'], ['liquidation-price-calculator', '청산가', '레버리지별 롱과 숏 청산 가격'], ['stop-loss-calculator', '손절', '손절 가격에 맞는 매수 금액']] as [$s, $t, $d]) $h .= '<a class="cb-tool" href="' . home_url("/$s/") . '">' . cb_d_ico('calc') . "<b>$t 계산기</b><span>$d</span></a>";
  return "<div class=\"cb-tools3\">$h</div>";
}
function cb_d_home() {
  $calc = get_posts(['post_name__in' => ['average-price-calculator', 'liquidation-price-calculator', 'stop-loss-calculator', 'claude-pro-free-trial'], 'fields' => 'ids', 'numberposts' => 9]);
  $now = get_posts(['category_name' => 'nowcoin', 'numberposts' => 5]); $tip = get_posts(['category_name' => 'cointip', 'numberposts' => 6, 'exclude' => $calc]);
  $sec = fn($t, $u, $b, $c = '') => "<section class=\"cb-sec $c\"><div class=\"cb-sh\"><h2>$t</h2>" . ($u ? "<a href=\"$u\">모두 보기</a>" : '') . "</div>$b</section>";
  $first = ''; foreach ([430, 132, 141, 247, 622, 901] as $i) if (get_post_status($i) === 'publish') $first .= '<li><a href="' . esc_url(get_permalink($i)) . '">' . esc_html(get_the_title($i)) . '</a></li>';
  return '<div class="cb-home"><section class="cb-hero"><h1>쉬운 코인 시황과 투자 가이드</h1><p>오늘 시장에서 있었던 일과 처음 투자할 때 알아야 할 것을 쉬운 말로 정리합니다.</p>' . cb_d_form('cb-q1') . cb_d_chips() . '</section>'
    . $sec('최신 시황', home_url('/category/nowcoin/'), '<div class="cb-lead">' . implode('', array_map(fn($p, $i) => cb_d_card($p, $i === 0), $now, array_keys($now))) . '</div>')
    . $sec('계산기', '', cb_d_calcs())
    . $sec('투자 가이드', home_url('/category/cointip/'), '<div class="cb-grid">' . implode('', array_map('cb_d_card', $tip)) . '</div>')
    . $sec('처음이라면 먼저 읽을 글', home_url('/all-posts/'), "<ol class=\"cb-first\">$first</ol>")
    . '<section class="cb-app"><div><h2>돈을 넣기 전에 연습부터</h2><p>JBit은 이 블로그 운영자가 만든 모의투자 앱입니다. 주문, 손절, 레버리지와 청산을 가상 자산으로 연습할 수 있습니다. 가격은 실제 시세가 아닌 시뮬레이션입니다.</p></div><div class="ac"><a class="bt" href="https://play.google.com/store/apps/details?id=kr.sianlab.jjabbit&amp;referrer=utm_source%3Dcoinboy%26utm_medium%3Dblog%26utm_campaign%3Dhome" target="_blank" rel="noopener">Google Play에서 받기</a><a class="ln" href="' . esc_url(get_permalink(264)) . '">사용법 보기</a></div></section></div>';
}
function cb_d_related($id) {
  $tok = fn($t) => array_unique(array_filter(preg_split('/[^\p{L}\p{N}]+/u', preg_replace('/(으로|에서|에게|까지|은|는|이|가|을|를|의|에|로|과|와|도)(?=\s|,|$)/u', '', $t)), fn($w) => mb_strlen($w) > 1 && !in_array($w, ['비트코인', '코인', '달러', '이유', '방법', '정리', '보는', '확인', '때', '만에'])));
  $a = $tok(get_the_title($id)); $cat = wp_get_post_categories($id); $r = [];
  foreach (get_posts(['numberposts' => 300, 'exclude' => [$id], 'category__in' => [32, 33], 'suppress_filters' => false]) as $k => $p) { $s = count(array_intersect($a, $tok($p->post_title))) * 10 + (in_array(33, wp_get_post_categories($p->ID)) ? 4 : 0) - $k / 100; $r[] = [$s, $p]; }
  usort($r, fn($x, $y) => $y[0] <=> $x[0]); return array_column(array_slice($r, 0, 3), 1);
}
add_action('wp', function () {
  if (!cb_d_on()) return; $l = cb_d_l();
  add_filter('wp_get_custom_css', '__return_empty_string');
  add_filter('body_class', fn($c) => array_merge($c, ['cb-d', "cb-$l"]));
  add_action('wp_enqueue_scripts', function () { wp_dequeue_style('generate-google-fonts'); wp_dequeue_style('toc-screen'); wp_enqueue_style('cb-design', content_url('mu-plugins/cb-design.css'), ['generate-style'], filemtime(__DIR__ . '/cb-design.css')); }, 99);
  add_action('wp_head', function () { echo "<script>try{var t=localStorage.getItem('cb-theme');if(t)document.documentElement.dataset.theme=t}catch(e){}</script>\n<link rel=\"preconnect\" href=\"https://cdn.jsdelivr.net\" crossorigin><link rel=\"stylesheet\" href=\"https://cdn.jsdelivr.net/gh/orioncactus/pretendard@v1.3.9/dist/web/variable/pretendardvariable-dynamic-subset.min.css\" media=\"print\" onload=\"this.media='all'\">\n"; }, 1);
  // 예전 디자인 코드 제거
  ob_start(fn($h) => preg_replace('#<style id="coinboy-editorial-css">.*?</style>#s', '', $h));
  if (is_front_page()) { add_filter('generate_show_title', '__return_false'); add_filter('the_content', fn($c) => in_the_loop() ? cb_d_home() : $c, 300); }
  add_filter('sidebars_widgets', fn($s) => ['wp_inactive_widgets' => []]);
  add_filter('the_content', fn($c) => str_replace('<strong>[👉 Google Play에서 JBit 다운로드하고 무료로 시작하기]</strong>', '<strong>Google Play에서 JBit 무료로 받기</strong>', $c), 150);
  add_filter('get_search_form', fn($f) => $l === 'ko' ? cb_d_form('cb-q3') . cb_d_chips() : $f);
  if (is_page()) remove_action('generate_after_header', 'generate_featured_page_header', 10);
  // 머리 부분: 검색, 화면 밝기
  add_action('generate_after_header_content', function () use ($l) { echo '<div class="cb-tb">' . ($l === 'ko' ? '<button type="button" data-cb="search" aria-label="검색">' . cb_d_ico('search') . '</button>' : '') . '<button type="button" data-cb="theme" aria-label="' . ['ko' => '밝은 화면과 어두운 화면 바꾸기', 'en' => 'Switch light and dark', 'ja' => '明るさを切り替える'][$l] . '">' . cb_d_ico('moon') . '</button></div>'; }, 20);
  // 글: 제목 먼저, 사진은 그 아래
  if (is_single()) {
    remove_action('generate_before_content', 'generate_featured_page_header_inside_single', 10);
    if (!in_array(get_the_ID(), [259, 264, 1063])) add_action('generate_after_entry_header', function () { if (has_post_thumbnail()) echo '<div class="cb-fig">' . get_the_post_thumbnail(null, 'large', ['fetchpriority' => 'high', 'loading' => 'eager']) . '</div>'; });
    add_action('generate_before_entry_title', function () { if ($c = get_the_category()[0] ?? null) echo '<a class="cb-cat" href="' . esc_url(get_category_link($c)) . '">' . esc_html($c->name) . '</a>'; });
    add_filter('generate_post_date_output', fn($o) => $o . '<span class="cb-rt">읽는 시간 ' . max(1, (int) round(mb_strlen(preg_replace('/\s+/u', '', strip_tags(get_post()->post_content))) / 500)) . '분</span> ', 20);
    add_filter('generate_post_author_output', '__return_empty_string'); add_filter('generate_show_post_navigation', '__return_false'); add_filter('generate_show_categories', '__return_false');
    add_filter('the_content', function ($c) {
      if (!in_the_loop() || !is_main_query()) return $c; $u = esc_url(get_permalink());
      $c .= '<div class="cb-share"><button type="button" data-cb="share" data-url="' . $u . '" data-title="' . esc_attr(get_the_title()) . '">' . cb_d_ico('share') . '<span>이 글 공유하기</span></button></div>';
      if (strpos($c, '관련 글') === false) $c .= '<section class="cb-sec cb-rel"><div class="cb-sh"><h2>함께 읽으면 좋은 글</h2></div><div class="cb-grid">' . implode('', array_map('cb_d_card', cb_d_related(get_the_ID()))) . '</div></section>';
      return $c;
    }, 160);
  }
  add_filter('the_content', function ($c) {
    $c = preg_replace_callback('#<div id="toc_container"[^>]*>\s*<p class="toc_title">(.*?)</p>\s*(<ul.*?</ul>)\s*</div>#su', fn($m) => '<details class="cb-toc"><summary><span>' . trim(strip_tags($m[1])) . '</span></summary>' . $m[2] . '</details>', $c);
    return preg_replace('#<table(?:\s[^>]*)?>.*?</table>#su', '<div class="cb-tw">$0</div>', $c);
  }, 140);
  if (is_page('all-posts')) add_filter('the_content', fn($c) => '<div class="cb-sform cb-filter">' . cb_d_ico('search') . '<label class="screen-reader-text" for="cb-f">제목으로 찾기</label><input id="cb-f" type="search" placeholder="제목으로 찾기"></div>' . $c, 170);
  // 아래 부분
  add_filter('generate_copyright', function ($o) use ($l) {
    if ($l !== 'ko') return "<div class=\"cb-ft\"><p>$o</p><p class=\"lk\"><a href=\"" . home_url('/') . '">한국어</a><a href="' . home_url('/en/') . '">English</a><a href="' . home_url('/ja/') . '">日本語</a></p></div>';
    return '<div class="cb-ft"><p class="lk"><a href="' . home_url('/about/') . '">소개</a><a href="' . home_url('/privacy-policy/') . '">개인정보처리방침</a><a href="' . home_url('/all-posts/') . '">전체 글</a><a href="https://sianlab.kr/" rel="noopener">SianLab 앱</a><a href="' . home_url('/gatchatest/') . '">운빨테스트</a></p><p>이 블로그의 글은 투자 참고용이며, 투자 결정과 책임은 본인에게 있습니다.</p><p class="lk"><a href="' . home_url('/en/') . '" lang="en">English</a><a href="' . home_url('/ja/') . '" lang="ja">日本語</a><span id="cb-gt"></span></p><p>© ' . wp_date('Y') . ' 코인보이</p></div>';
  }, 1000);
  add_action('wp_footer', function () use ($l) {
    $q = strtok($_SERVER['REQUEST_URI'], '?'); $c = is_single() ? (get_the_category()[0]->slug ?? '') : ''; $isc = strpos($q, 'calculator') !== false;
    $n = $l === 'ko' ? [['/', '홈', 'home', $q === '/'], ['/category/nowcoin/', '시황', 'chart', is_category('nowcoin') || $c === 'nowcoin'], ['/category/cointip/', '가이드', 'book', !$isc && (is_category('cointip') || $c === 'cointip')], ['/calculators/', '계산기', 'calc', $isc]]
      : [["/$l/", $l === 'ja' ? 'ホーム' : 'Home', 'home', $q === "/$l/"], ["/$l/average-price-calculator/", $l === 'ja' ? 'ナンピン' : 'Average', 'calc', strpos($q, 'average') > 0], ["/$l/liquidation-price-calculator/", $l === 'ja' ? '清算価格' : 'Liquidation', 'chart', strpos($q, 'liquidation') > 0], ["/$l/stop-loss-calculator/", $l === 'ja' ? '損切り' : 'Stop-loss', 'calc', strpos($q, 'stop-loss') > 0]];
    echo '<nav class="cb-bn" aria-label="' . ($l === 'ko' ? '빠른 메뉴' : 'Quick menu') . '">'; foreach ($n as [$u, $t, $i, $on]) echo '<a href="' . home_url($u) . '"' . ($on ? ' aria-current="page"' : '') . '>' . cb_d_ico($i) . "<span>$t</span></a>";
    if ($l === 'ko') echo '<button type="button" data-cb="search">' . cb_d_ico('search') . '<span>검색</span></button>'; echo '</nav>';
    if ($l === 'ko') echo '<dialog id="cb-sd" aria-label="검색"><div class="hd"><b>검색</b><button type="button" data-cb="close">닫기</button></div>' . cb_d_form('cb-q2') . '<p>많이 찾는 용어</p>' . cb_d_chips() . '</dialog>';
    if (is_single()) echo '<div class="cb-pg" aria-hidden="true"><i></i></div>';
    echo '<script>' . file_get_contents(__DIR__ . '/cb-design.js.txt') . '</script>';
  }, 30);
});
