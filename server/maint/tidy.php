<?php
// 추천 코드용 태그 삭제, 목차 번호 중복 제거
foreach (get_terms(['taxonomy' => 'post_tag', 'hide_empty' => false]) as $t) if (preg_match('/binance (code|sign|link|ref)|바이낸스 (가입|혜택|추천|수수료|할인|코드|링크)|레퍼럴|추천\s?코드/iu', $t->name)) { echo "del $t->name\n"; wp_delete_term($t->term_id, 'post_tag'); }
$o = get_option('toc-options'); if (is_array($o)) { $o['ordered_list'] = false; update_option('toc-options', $o); echo "toc ok\n"; }
