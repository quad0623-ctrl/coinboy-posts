<?php
global $wpdb;
$g = '';
foreach ([132, 141, 247, 430, 901, 648] as $id) $g .= '<li><a href="' . esc_url(get_permalink($id)) . '">' . esc_html(get_the_title($id)) . '</a></li>';
$list = fn($cat, $n) => '<!-- wp:latest-posts {"categories":[{"id":' . $cat . '}],"postsToShow":' . $n . ',"displayPostDate":true,"postLayout":"grid","columns":3,"displayFeaturedImage":true,"featuredImageSizeSlug":"medium_large","addLinkToFeaturedImage":true,"className":"cbh-grid"} /-->';
$head = fn($t, $u) => "<!-- wp:html -->\n<div class=\"cbh-head\"><h2>$t</h2><a href=\"$u\">전체 보기</a></div>\n<!-- /wp:html -->";
$css = <<<'C'
<style>
.cbh-hero p{font-size:1.05rem;line-height:1.7;color:#475569;margin:0 0 8px;max-width:44em}
.cbh-head{display:flex;justify-content:space-between;align-items:baseline;gap:16px;margin:40px 0 16px}
.cbh-head h2{font-size:1.35rem;font-weight:700;margin:0;color:#0f172a}
.cbh-head a{font-size:.9rem;color:#0f766e;white-space:nowrap}
ul.cbh-grid.wp-block-latest-posts{display:grid!important;grid-template-columns:repeat(3,minmax(0,1fr));gap:20px;margin:0!important;padding:0;list-style:none}
ul.cbh-grid.wp-block-latest-posts li{width:auto!important;margin:0!important;display:flex;flex-direction:column}
.cbh-grid .wp-block-latest-posts__featured-image{margin:0 0 10px!important;aspect-ratio:16/9;overflow:hidden;border-radius:8px;background:#0f172a}
.cbh-grid .wp-block-latest-posts__featured-image img{width:100%;height:100%;object-fit:cover;display:block}
.cbh-grid .wp-block-latest-posts__post-title{font-size:1rem;font-weight:600;line-height:1.5;color:#0f172a;text-decoration:none;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;word-break:keep-all;overflow-wrap:anywhere}
.cbh-grid .wp-block-latest-posts__post-title:hover{color:#0f766e;text-decoration:underline}
.cbh-grid .wp-block-latest-posts__post-date{font-size:.85rem;color:#64748b;margin-top:6px}
.cbh-guides{list-style:none;margin:0!important;padding:0;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));column-gap:32px}
.cbh-guides li{margin:0;border-top:1px solid #e2e8f0}
.cbh-guides a{display:block;padding:14px 0;line-height:1.5;color:#0f172a;text-decoration:none;word-break:keep-all;overflow-wrap:anywhere}
.cbh-guides a:hover{color:#0f766e;text-decoration:underline}
.cbh-app{margin:48px 0 0;padding:28px;border-radius:12px;background:#0f172a;color:#e2e8f0}
.cbh-app h2{color:#fff;font-size:1.35rem;margin:0 0 8px}
.cbh-app p{margin:0 0 18px;line-height:1.7}
.cbh-app .cbh-btn{display:inline-block;background:#2dd4bf;color:#0f172a;font-weight:700;padding:12px 20px;border-radius:8px;text-decoration:none;margin-right:16px}
.cbh-app .cbh-more{display:inline-block;padding:12px 0;color:#e2e8f0;text-decoration:underline}
@media(max-width:900px){ul.cbh-grid.wp-block-latest-posts{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:600px){ul.cbh-grid.wp-block-latest-posts,.cbh-guides{grid-template-columns:1fr}.cbh-head{margin-top:32px}.cbh-app{padding:22px}}
</style>
C;
$html = "<!-- wp:html -->\n$css\n<div class=\"cbh-hero\"><p>매일의 시장 이슈를 쉬운 말로 정리하고, 처음 투자하는 분이 실수를 줄이는 방법을 기록합니다.</p></div>\n<!-- /wp:html -->\n\n"
 . $head('코인 시황', '/category/nowcoin/') . "\n\n" . $list(32, 6) . "\n\n"
 . "<!-- wp:html -->\n<div class=\"cbh-head\"><h2>처음이라면 먼저 읽을 글</h2></div>\n<ul class=\"cbh-guides\">$g</ul>\n<!-- /wp:html -->\n\n"
 . $head('투자 가이드', '/category/cointip/') . "\n\n" . $list(33, 6) . "\n\n"
 . '<!-- wp:html -->' . "\n" . '<div class="cbh-app"><h2>돈을 넣기 전에 연습부터</h2><p>JBit은 이 블로그 운영자가 만든 모의투자 앱입니다. 현물과 선물 주문, 손절, 레버리지와 청산을 가상 자산으로 연습할 수 있습니다. 가격은 실제 시세가 아닌 시뮬레이션입니다.</p><a class="cbh-btn" href="https://play.google.com/store/apps/details?id=kr.sianlab.jjabbit" target="_blank" rel="noopener">Google Play에서 받기</a><a class="cbh-more" href="/coin-simulator-app/">사용법 보기</a></div>' . "\n<!-- /wp:html -->";
wp_save_post_revision(82);
$wpdb->update($wpdb->posts, ['post_title' => '쉬운 코인 시황과 투자 가이드', 'post_content' => $html, 'post_modified' => current_time('mysql'), 'post_modified_gmt' => current_time('mysql', 1)], ['ID' => 82]);
clean_post_cache(82);
echo 'home ' . strlen($html) . "\n";
