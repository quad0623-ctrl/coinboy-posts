<?php
// 전체 글 점검: 대표 사진과 본문 그림 파일, 외부 그림, 어색한 끝맺음
$bad = []; $n = $im = 0; $up = wp_upload_dir();
foreach (get_posts(['numberposts' => -1, 'post_status' => 'publish']) as $p) { $n++;
  $f = get_attached_file(get_post_thumbnail_id($p->ID)); if (!$f || !is_file($f)) $bad[] = "$p->ID 대표사진 없음";
  preg_match_all('/<img[^>]+src="([^"]+)"/', $p->post_content, $m);
  foreach ($m[1] as $u) { $im++; if (strpos($u, $up['baseurl']) !== 0) $bad[] = "$p->ID 외부 " . substr($u, 0, 60); elseif (!is_file(str_replace($up['baseurl'], $up['basedir'], $u))) $bad[] = "$p->ID 파일 없음 " . basename($u); }
  if (preg_match('/(니다|세요)(<[^>]+>)*(입니다|이라는|으로|라는)|≠|바이낸스 가입|accounts\.binance|\?ref=/u', $p->post_content, $x)) $bad[] = "$p->ID 문장 $x[0]";
  if (substr_count($p->post_content, '<ul') !== substr_count($p->post_content, '</ul>') || substr_count($p->post_content, '<p') < 3) $bad[] = "$p->ID 태그";
}
echo "posts $n images $im bad " . count($bad) . "\n" . implode("\n", $bad) . "\n";
