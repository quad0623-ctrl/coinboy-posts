<?php
// 1회용 정비. wp eval-file maint.php <dir> [apply]
$dir = $args[0]; $apply = in_array('apply', $args); global $wpdb;
$D = json_decode(file_get_contents("$dir/titles.json"), true); $n = ['title' => 0, 'desc' => 0, 'links' => 0];
$up = fn($id, $a) => $apply ? $wpdb->update($wpdb->posts, $a, ['ID' => $id]) : 0;
$meta = fn($id, $k, $v) => $apply ? update_post_meta($id, $k, wp_slash($v)) : 0;
$map = [];
foreach ($D as $id => $v) {
  $p = get_post($id); if (!$p) { echo "none $id\n"; continue; }
  if ($p->post_title === $v['t']) continue;
  foreach ([$p->post_title, esc_html($p->post_title), wptexturize($p->post_title), html_entity_decode(wptexturize($p->post_title), ENT_QUOTES, 'UTF-8')] as $o) $map[$o] = $v['t'];
  $n['title']++;
  if (!metadata_exists('post', $id, '_cb_old_title')) $meta($id, '_cb_old_title', $p->post_title);
  $rt = get_post_meta($id, 'rank_math_title', true);
  if ($rt && $apply) { update_post_meta($id, '_cb_old_rm_title', wp_slash($rt)); delete_post_meta($id, 'rank_math_title'); }
  $a = ['post_title' => $v['t'], 'post_modified' => current_time('mysql'), 'post_modified_gmt' => current_time('mysql', 1)];
  if ($p->post_excerpt === '') { $a['post_excerpt'] = $v['d']; $n['desc']++; }
  if (!get_post_meta($id, 'rank_math_description', true)) $meta($id, 'rank_math_description', $v['d']);
  $up($id, $a);
}
uksort($map, fn($a, $b) => strlen($b) - strlen($a));
foreach ($wpdb->get_results("select ID,post_content from $wpdb->posts where post_type in('post','page') and post_status='publish'") as $p) {
  $c = preg_replace_callback('#(<a [^>]*>)(.*?)(</a>)#su', function ($m) use ($map, &$n) {
    $t = trim(strip_tags($m[2])); if (!isset($map[$t])) return $m[0];
    $n['links']++; return $m[1] . esc_html($map[$t]) . $m[3];
  }, $p->post_content);
  if ($p->ID == 598) $c = preg_replace('/6\.4조 달러/u', '64억 달러', $c, -1, $k1);
  if ($p->ID == 571) $c = str_replace('약 4조 원대', '약 5조 원대', $c, $k2);
  // drop related-post items that point to the unpublished exchange ad (post 24)
  $c = preg_replace('#<li>\s*<a [^>]*coinboy\.blog/why-use-binance/?"[^>]*>.*?</a>\s*</li>\s*#su', '', $c, -1, $k3);
  if ($k3) echo "unlink24 in $p->ID x$k3\n";
  if ($c !== null && $c !== $p->post_content) $up($p->ID, ['post_content' => $c]);
}
echo json_encode($n) . " fix598=$k1 fix571=$k2\n";
echo '24: ' . get_post(24)->post_name . ' / rest links: ' . $wpdb->get_var("select count(*) from $wpdb->posts where post_status='publish' and post_content like '%why-use-binance%'") . "\n";
if ($apply) {
  wp_update_post(['ID' => 24, 'post_status' => 'draft']);
  wp_set_post_categories(1063, [60]);
  update_post_meta(287, 'rank_math_canonical_url', get_permalink(288));
  // categories and menu
  wp_update_term(32, 'category', ['name' => '코인 시황', 'description' => '비트코인과 이더리움 시세, ETF 자금 흐름, 금리와 규제 소식을 날짜별로 정리합니다.']);
  wp_update_term(33, 'category', ['name' => '투자 가이드', 'description' => '지갑 보안, 레버리지와 청산, 지표 읽는 법처럼 처음 투자할 때 알아야 할 내용을 쉽게 설명합니다.']);
  foreach ([327 => '코인 시황', 328 => '투자 가이드', 329 => 'JBit 앱'] as $i => $t) $wpdb->update($wpdb->posts, ['post_title' => $t], ['ID' => $i]);
  update_option('blogdescription', '쉬운 말로 정리한 코인 시황과 초보 투자 가이드');
  // comments: no Korean comment among them; spam status keeps them restorable
  $wpdb->query("update $wpdb->comments set comment_approved='spam' where comment_type in('comment','pingback','trackback') and comment_approved in('0','1')");
  $wpdb->query("update $wpdb->posts set comment_count=0, ping_status='closed'");
  delete_transient('wc_count_comments'); wp_cache_flush();
  foreach (['default_ping_status' => 'closed', 'default_pingback_flag' => '0', 'close_comments_for_old_posts' => 1, 'close_comments_days_old' => 14, 'comment_moderation' => 1] as $k => $v) update_option($k, $v);
  // pages
  $about = '<p>코인보이는 비트코인과 이더리움 소식을 쉬운 말로 정리하는 블로그입니다. 처음 투자하는 분이 뉴스 제목에 휩쓸리지 않고 사실과 해석을 나눠 볼 수 있게 돕는 것이 목표입니다.</p>
<h2>어떤 글이 올라오나요</h2><ul><li><a href="/category/nowcoin/">코인 시황</a>: 시세, ETF 자금, 금리와 규제 소식</li><li><a href="/category/cointip/">투자 가이드</a>: 지갑 보안, 레버리지, 지표 읽는 법</li></ul>
<h2>글을 만드는 방법</h2><p>2026년 12월 29일부터 올라오는 자동 게시 글은 AI가 공개된 기사와 발표를 읽고 작성합니다. 출처가 두 곳 이상 열리는지, 시황 글의 비트코인 가격이 실제 시세와 크게 다르지 않은지를 프로그램으로 검사한 뒤 게시합니다. 자동 검사로 모든 오류를 걸러낼 수는 없으므로 중요한 내용은 글 끝의 출처에서 다시 확인해 주세요.</p>
<h2>수익과 이해관계</h2><p>JBit 모의투자와 운빨테스트는 이 블로그 운영자(SianLab)가 만든 앱입니다. 글에서 소개할 때 이 사실을 함께 적습니다. 거래소 가입 추천 링크는 넣지 않습니다.</p>
<h2>잘못된 내용을 발견하셨나요</h2><p>글 주소와 함께 <a href="mailto:quad0623@gmail.com">quad0623@gmail.com</a>으로 알려 주세요. 확인한 뒤 고치겠습니다.</p>
<p><small>이 블로그의 글은 정보 제공용이며 투자 권유가 아닙니다. 투자 결정과 책임은 본인에게 있습니다.</small></p>';
  $priv = '<p>코인보이(coinboy.blog)가 어떤 정보를 다루는지 설명합니다.</p>
<h2>1. 수집하는 정보</h2><ul><li>댓글을 남기면 입력한 이름, 이메일, 웹사이트 주소, 댓글 내용과 함께 IP 주소와 브라우저 정보가 저장됩니다. 스팸을 막고 댓글을 관리하는 데 씁니다.</li><li>사이트에 접속하면 서버 기록에 IP 주소, 접속 시각, 요청한 페이지, 브라우저 정보가 남습니다. 보안과 장애 확인에 씁니다.</li></ul>
<h2>2. 쿠키</h2><p>댓글 작성자가 원하면 다음 작성을 위해 이름과 이메일을 쿠키에 저장합니다. 브라우저 설정에서 쿠키를 지우거나 막을 수 있습니다.</p>
<h2>3. 외부 서비스</h2><ul><li>언어 선택 기능은 GTranslate와 Google 번역을 사용하며, 이용할 때 해당 서비스에 접속 정보가 전달될 수 있습니다.</li><li>Google 애드센스 광고가 게재될 수 있습니다. Google을 포함한 광고 사업자는 쿠키를 사용해 이용자의 이전 방문 기록을 바탕으로 광고를 보여 줄 수 있습니다. <a href="https://adssettings.google.com/" rel="noopener">Google 광고 설정</a>에서 맞춤 광고를 끌 수 있습니다.</li></ul>
<h2>4. 보관과 삭제</h2><p>댓글은 삭제할 때까지 보관합니다. 본인이 남긴 댓글이나 정보를 확인하거나 지우고 싶다면 아래 이메일로 요청해 주세요. 개인정보를 판매하지 않습니다.</p>
<h2>5. 문의</h2><p>운영자: SianLab / 이메일: <a href="mailto:quad0623@gmail.com">quad0623@gmail.com</a></p><p>시행일: 2026년 12월 29일</p>';
  $ab = get_page_by_path('about') ?: null;
  $aid = wp_insert_post(wp_slash(['ID' => $ab ? $ab->ID : 0, 'post_type' => 'page', 'post_status' => 'publish', 'post_name' => 'about', 'post_title' => '코인보이 소개', 'post_content' => $about, 'post_author' => 1, 'comment_status' => 'closed']));
  wp_save_post_revision(3);
  wp_update_post(wp_slash(['ID' => 3, 'post_status' => 'publish', 'post_name' => 'privacy-policy', 'post_title' => '개인정보처리방침', 'post_content' => $priv, 'comment_status' => 'closed']));
  update_option('wp_page_for_privacy_policy', 3);
  $has = array_filter(wp_get_nav_menu_items(103), fn($i) => $i->object_id == $aid);
  if (!$has) wp_update_nav_menu_item(103, 0, ['menu-item-title' => '소개', 'menu-item-object' => 'page', 'menu-item-object-id' => $aid, 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish']);
  // footer
  $w = get_option('widget_block'); $f = 0;
  foreach ($w as &$b) if (is_array($b) && isset($b['content'])) { $b['content'] = preg_replace('#일부 게시물에는 제휴 마케팅 수수료\s*\(Referral\)가 포함되어 있을 수 있습니다\.?#u', '<a href="/about/">소개</a> | <a href="/privacy-policy/">개인정보처리방침</a>', $b['content'], -1, $k); $f += $k; }
  unset($b); if ($f) update_option('widget_block', $w); echo "footer=$f\n";
  // table of contents label
  foreach ($wpdb->get_col("select option_name from $wpdb->options where option_value like '%Contents%' and length(option_value)<20000 and option_name not like '\_%'") as $o) { $v = get_option($o); if (is_array($v)) { array_walk_recursive($v, function (&$x) { if ($x === 'Contents') $x = '목차'; }); update_option($o, $v); echo "toc $o\n"; } }
  $css = wp_get_custom_css();
  if (strpos($css, '/* cb-read */') === false) wp_update_custom_css_post($css . "\n/* cb-read */\n.single .inside-article,.page:not(.home) .inside-article{max-width:820px;margin-left:auto;margin-right:auto}\n.single .entry-content,.page:not(.home) .entry-content{line-height:1.8;word-break:keep-all;overflow-wrap:anywhere}\n.single .entry-content h2,.page:not(.home) .entry-content h2{font-weight:700;font-size:1.4rem;line-height:1.4;margin:2.2em 0 .7em}\n.single .entry-content h3{font-weight:700;font-size:1.15rem;margin:1.8em 0 .5em}\n");
}
