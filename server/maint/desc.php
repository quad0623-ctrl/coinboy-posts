<?php
// 뜻 풀이 글의 검색 설명 교체 [apply]
foreach (json_decode(file_get_contents(__DIR__ . '/desc.json'), true) as $id => $d) { if (!in_array('apply', $args)) continue; global $wpdb; $wpdb->update($wpdb->posts, ['post_excerpt' => $d], ['ID' => $id]); update_post_meta($id, 'rank_math_description', wp_slash($d)); clean_post_cache($id); }
foreach ([901, 132, 423, 756] as $id) echo get_permalink($id) . ' | ' . get_the_title($id) . ' | ' . mb_substr(get_post_meta($id, 'rank_math_description', true), 0, 40) . "\n";
