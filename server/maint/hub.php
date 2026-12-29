<?php
// 전체 글 모음 페이지, 홈과 메뉴 연결, 마진 비율 글 보강 [apply]
global $wpdb; $apply = in_array('apply', $args);
$list = fn($cat, $h, $t) => "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">$h</h2>\n<!-- /wp:heading -->\n<!-- wp:paragraph -->\n<p>$t</p>\n<!-- /wp:paragraph -->\n" . '<!-- wp:latest-posts {"categories":[{"id":' . $cat . '}],"postsToShow":1000,"displayPostDate":true} /-->' . "\n";
$c = $list(33, '투자 가이드', '초보 투자자가 자주 묻는 질문과 실수를 줄이는 방법을 모았습니다.') . $list(32, '코인 시황', '그날의 가격과 뉴스를 정리한 글입니다. 가격은 글을 쓴 날 기준입니다.');
$pg = get_page_by_path('all-posts');
$p = get_post(132); $x = $p->post_content;
$t = '<h3>가격이 떨어질 때 마진 비율은 이렇게 변한다</h3>' . "\n" . '<p>격리 마진 100달러로 10배 롱(포지션 1,000달러)을 열고, 유지 증거금이 포지션 크기의 0.5%라고 가정한 계산입니다. 수수료와 펀딩비는 뺐습니다.</p>' . "\n" . '<table><thead><tr><th>가격 하락</th><th>남은 증거금</th><th>유지 증거금</th><th>마진 비율</th></tr></thead><tbody><tr><td>0%</td><td>100달러</td><td>5.00달러</td><td>5%</td></tr><tr><td>5%</td><td>50달러</td><td>4.75달러</td><td>9.5%</td></tr><tr><td>8%</td><td>20달러</td><td>4.60달러</td><td>23%</td></tr><tr><td>9%</td><td>10달러</td><td>4.55달러</td><td>45.5%</td></tr><tr><td>9.5%</td><td>5달러</td><td>4.53달러</td><td>90.5%</td></tr></tbody></table>' . "\n" . '<p>하락 폭이 8%에서 9.5%로 1.5%포인트 늘어나는 동안 비율은 23%에서 90.5%로 뛰었습니다. 마진 비율이 낮아 보여도 청산까지 남은 가격 차이를 따로 확인해야 하는 이유입니다.</p>' . "\n";
$mark = '초보자를 위한 기준'; $pos = strpos($x, $mark); $pos = $pos ? strrpos(substr($x, 0, $pos), '<h2') : false;
if ($pos !== false && strpos($x, '이렇게 변한다') === false) $x = substr($x, 0, $pos) . $t . substr($x, $pos);
$x = preg_replace('#(<h2[^>]*>)마진 비율 보는 법#u', '$1마진 비율(Margin Ratio) 뜻과 보는 법', $x, 1, $n);
$h = get_post(82)->post_content; $g = '';
foreach ([132, 141, 247, 430, 901, 648, 404, 689, 622, 898] as $id) $g .= '<li><a href="' . esc_url(get_permalink($id)) . '">' . esc_html($id == 132 ? '격리와 교차 마진 차이, 마진 비율(Margin Ratio) 보는 법' : get_the_title($id)) . '</a></li>';
$h2 = preg_replace('#<ul class="cbh-guides">.*?</ul>#s', '<ul class="cbh-guides">' . $g . '</ul>', $h, 1, $a);
$h2 = preg_replace('#(<h2>처음이라면 먼저 읽을 글</h2>)(<a [^>]*>[^<]*</a>)?#u', '$1<a href="/all-posts/">전체 글 모음</a>', $h2, 1, $b);
echo "132 insert " . ($pos !== false ? 1 : 0) . " head $n home $a $b page " . ($pg ? $pg->ID : 'new') . "\n";
foreach (wp_get_nav_menus() as $m) { echo "menu $m->term_id $m->name: "; foreach (wp_get_nav_menu_items($m->term_id) as $i) echo "$i->title | "; echo "\n"; }
if (!$apply) return;
$d = ['post_title' => '전체 글 모음', 'post_name' => 'all-posts', 'post_type' => 'page', 'post_status' => 'publish', 'post_author' => 1, 'post_content' => wp_slash($c), 'comment_status' => 'closed']; if ($pg) $d['ID'] = $pg->ID;
$id = wp_insert_post($d); update_post_meta($id, 'rank_math_description', '코인보이의 투자 가이드와 코인 시황 글을 한 페이지에 모았습니다. 제목을 보고 필요한 글을 바로 찾을 수 있습니다.');
$now = ['post_modified' => current_time('mysql'), 'post_modified_gmt' => current_time('mysql', 1)];
$wpdb->update($wpdb->posts, ['post_content' => $x, 'post_title' => '격리와 교차 마진 차이, 마진 비율(Margin Ratio) 보는 법'] + $now, ['ID' => 132]); clean_post_cache(132);
$wpdb->update($wpdb->posts, ['post_content' => $h2] + $now, ['ID' => 82]); clean_post_cache(82);
$loc = get_nav_menu_locations(); if (!empty($loc['primary']) && !in_array('전체 글', wp_list_pluck(wp_get_nav_menu_items($loc['primary']), 'title'))) wp_update_nav_menu_item($loc['primary'], 0, ['menu-item-title' => '전체 글', 'menu-item-object' => 'page', 'menu-item-object-id' => $id, 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish']);
echo "APPLIED page $id\n";
