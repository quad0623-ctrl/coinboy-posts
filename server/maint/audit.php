<?php
// 구글이 색인하지 않은 글(unindexed.txt 해시)과 글끼리의 유사도, 내부 링크 수를 표로 만든다
global $wpdb; $skip = array_flip(preg_split('/\s+/', trim(file_get_contents(__DIR__ . '/unindexed.txt'))));
$h = function ($s) { $h = 7; foreach (unpack('C*', $s) as $c) $h = ($h * 31 + $c) % 1048573; return str_pad(base_convert($h, 10, 36), 4, '0', STR_PAD_LEFT); };
$ps = get_posts(['numberposts' => -1, 'post_status' => 'publish', 'orderby' => 'ID', 'order' => 'ASC']); $in = []; $slug = []; $v = []; $df = []; $len = []; $hit = 0;
foreach ($ps as $p) $slug[strtolower(urldecode($p->post_name))] = $p->ID;
foreach ($ps as $p) {
  $c = $p->post_content; $k = strpos($c, 'class="cb-cta"'); $b = $k ? substr($c, 0, $k) : $c;
  preg_match_all('#href="https://coinboy\.blog/([^"/]+)/?"#', $c, $m);
  foreach (array_unique($m[1]) as $s) { $t = $slug[strtolower(urldecode($s))] ?? 0; if ($t && $t != $p->ID) $in[$t] = ($in[$t] ?? 0) + 1; }
  $t = preg_replace('/\s+/u', ' ', strip_tags($b)); $len[$p->ID] = mb_strlen($t); $w = [];
  preg_match_all('/[가-힣]{2,}|[A-Za-z]{2,}/u', $t, $x); foreach ($x[0] as $a) { $a = mb_substr($a, 0, 3); $w[$a] = ($w[$a] ?? 0) + 1; }
  foreach ($w as $a => $_) $df[$a] = ($df[$a] ?? 0) + 1; $v[$p->ID] = $w;
}
$N = count($ps);
foreach ($v as $i => $w) { $s = 0; foreach ($w as $a => $n) { $w[$a] = (1 + log($n)) * log($N / $df[$a]); $s += $w[$a] ** 2; } foreach ($w as $a => $_) $w[$a] /= sqrt($s); $v[$i] = $w; }
$rows = []; $pairs = []; $ids = array_keys($v);
foreach ($ids as $x => $i) for ($y = $x + 1; $y < count($ids); $y++) { $j = $ids[$y]; $d = 0; foreach ($v[$i] as $a => $n) if (isset($v[$j][$a])) $d += $n * $v[$j][$a]; if ($d > 0.12) $pairs["$i-$j"] = round($d, 2); }
arsort($pairs);
foreach ($ps as $p) { $u = isset($skip[$h(urldecode($p->post_name))]); $hit += $u; $rows[] = $p->ID . (has_category('cointip', $p) ? 'g' : 'n') . ($u ? '-' : '+') . $len[$p->ID] . '/' . ($in[$p->ID] ?? 0); }
echo "posts $N unindexed-matched $hit of " . count($skip) . "\n" . implode(' ', $rows) . "\nPAIRS " . count($pairs) . "\n"; foreach (array_slice($pairs, 0, 110, true) as $k => $d) echo "$k:$d ";
echo "\nTAGS " . wp_count_terms(['taxonomy' => 'post_tag']) . "\n";
