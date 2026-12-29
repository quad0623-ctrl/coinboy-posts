<?php
// wp eval-file pub.php <dir> [dry]  : validates posts/*.json, publishes passes, saves failures as drafts
require_once '/opt/cb/cta.php'; require_once '/opt/cb/photo.php'; require_once '/opt/cb/autolink.php';
$dir = $args[0]; $dry = in_array('dry', $args);
$now = new DateTime('now', new DateTimeZone('Asia/Seoul'));
$ok_days = [$now->format('Y-m-d'), (clone $now)->modify('-1 day')->format('Y-m-d')];
$done = get_option('cb_done', []);
$host = fn($u) => preg_replace('/^www\./', '', strtolower((string) parse_url($u, PHP_URL_HOST)));

$check = function ($p, $slug) use ($host) {
  $e = []; $t = $p['title'] ?? ''; $h = $p['html'] ?? ''; $txt = trim(strip_tags($h)); $src = $p['sources'] ?? [];
  if (!preg_match('/^[a-z0-9]+(-[a-z0-9]+){1,9}$/', $slug)) $e[] = '주소 형식';
  if (mb_strlen($t) < 12 || mb_strlen($t) > 48) $e[] = '제목 길이 ' . mb_strlen($t);
  if (strpos($t, '≠') !== false || substr_count($t, '·') > 1) $e[] = '제목이 읽기 어려움';
  if (mb_strlen($p['excerpt'] ?? '') < 40 || mb_strlen($p['excerpt'] ?? '') > 160) $e[] = '요약 길이';
  if (mb_strlen($txt) < 900) $e[] = '본문이 짧음 ' . mb_strlen($txt);
  if (substr_count($h, '<h2') < 2) $e[] = '소제목 부족';
  $kw = trim($p['keyword'] ?? ''); $flat = fn($s) => mb_strtolower(preg_replace('/\s+/u', '', html_entity_decode(strip_tags($s))));
  $has = function ($s) use ($kw, $flat) { foreach (preg_split('/\s+/u', $kw) as $w) if (mb_strpos($flat($s), mb_strtolower($w)) === false) return false; return true; };
  preg_match_all('#<h2[^>]*>(.*?)</h2>#su', $h, $hm);
  if ($kw === '') $e[] = '검색어 없음';
  else foreach (['제목 앞부분' => mb_substr($t, 0, 26), '요약' => $p['excerpt'] ?? '', '첫 문단' => mb_substr($txt, 0, 250), '소제목' => implode(' ', $hm[1])] as $where => $s) if (!$has($s)) $e[] = "검색어가 $where 에 없음";
  if (preg_match('/<(script|iframe|style|form|img|object|embed)|\son\w+=|javascript:/i', $h)) $e[] = '허용 안 된 코드';
  if (preg_match('/binance|바이낸스 가입|추천\s?코드|[?&]ref=|레퍼럴/iu', $h . $t)) $e[] = '금지된 추천 문구';
  if (preg_match('/무조건 오|원금 보장|수익 보장|지금 사야|반드시 오/u', $h . $t)) $e[] = '투자 단정 문구';
  $hosts = [];
  foreach ($src as $s) {
    $u = $s['url'] ?? '';
    if (strpos($u, 'https://') !== 0 || empty($s['name'])) { $e[] = '출처 형식'; continue; }
    $r = wp_safe_remote_get($u, ['timeout' => 15, 'limit_response_size' => 20000, 'user-agent' => 'Mozilla/5.0 (compatible; coinboy.blog link check)']);
    $c = is_wp_error($r) ? 0 : wp_remote_retrieve_response_code($r);
    if (!$c || $c == 404 || $c == 410 || $c >= 500) $e[] = "출처 접속 실패 $c $u"; else $hosts[$host($u)] = 1;
  }
  if (count($hosts) < 2) $e[] = '서로 다른 출처가 2곳 미만';
  preg_match_all('/href=["\']([^"\']+)/', $h, $m);
  foreach ($m[1] as $u) if (!isset($hosts[$host($u)]) && !in_array($host($u), ['coinboy.blog', 'play.google.com'])) $e[] = "출처에 없는 링크 $u";
  if (($p['category'] ?? '') === 'nowcoin') {
    $r = wp_safe_remote_get('https://api.coinbase.com/v2/prices/BTC-USD/spot', ['timeout' => 15]);
    $live = is_wp_error($r) ? 0 : (float) (json_decode(wp_remote_retrieve_body($r), true)['data']['amount'] ?? 0);
    $said = (float) ($p['btc_usd'] ?? 0);
    if (!$live) $e[] = '시세 확인 실패'; elseif (abs($said / $live - 1) > 0.05) $e[] = "비트코인 시세 불일치 글 $said / 현재 $live";
  } elseif (($p['category'] ?? '') !== 'cointip') $e[] = '분류';
  if (get_page_by_path($slug, OBJECT, 'post')) $e[] = '같은 주소의 글이 있음';
  foreach (get_posts(['numberposts' => 80, 'post_status' => ['publish', 'draft']]) as $o) {
    similar_text($o->post_title, $t, $pc);
    if ($pc > 72) { $e[] = "비슷한 제목: $o->post_title"; break; }
  }
  return $e;
};

$thumb = function ($p, $slug) {
  $f = '/usr/share/fonts/truetype/nanum/NanumGothicBold.ttf';
  $im = imagecreatetruecolor(1200, 675);
  $c = fn($r, $g, $b) => imagecolorallocate($im, $r, $g, $b);
  imagefill($im, 0, 0, $c(15, 23, 42)); imagefilledrectangle($im, 0, 0, 18, 675, $c(45, 212, 191));
  $w = fn($s, $x) => abs(imagettfbbox($s, 0, $f, $x)[2]);
  $size = 58; $lines = [];
  while (true) {
    $lines = []; $l = '';
    foreach (preg_split('/\s+/u', trim($p['title'])) as $word) {
      if ($l !== '' && $w($size, "$l $word") > 1020) { $lines[] = $l; $l = $word; } else $l = trim("$l $word");
    }
    $lines[] = $l;
    if ((count($lines) <= 3 && max(array_map(fn($x) => $w($size, $x), $lines)) <= 1040) || $size < 34) break;
    $size -= 4;
  }
  $y = 340 - (count($lines) - 1) * $size * 0.8;
  foreach ($lines as $x) { imagettftext($im, $size, 0, 90, (int) $y, $c(241, 245, 249), $f, $x); $y += $size * 1.6; }
  imagettftext($im, 24, 0, 90, 600, $c(148, 163, 184), $f, 'coinboy.blog  ' . wp_date('Y.m.d'));
  ob_start(); imagepng($im); $b = wp_upload_bits("$slug.png", null, ob_get_clean());
  return $b;
};

$today = count(get_posts(['numberposts' => 5, 'meta_key' => '_cb_auto', 'date_query' => [['after' => 'today', 'inclusive' => true]]]));
foreach (glob("$dir/posts/*.json") as $file) {
  $k = basename($file, '.json');
  if (isset($done[$k]) || !preg_match('/^(\d{4}-\d\d-\d\d)-(.+)$/', $k, $m)) continue;
  if (!in_array($m[1], $ok_days)) continue;
  if ($today >= 2 && !$dry) { echo "$k 하루 한도\n"; break; }
  $p = json_decode(file_get_contents($file), true); $slug = $m[2];
  $err = is_array($p) ? $check($p, $slug) : ['JSON 오류'];
  echo $k . ($err ? ' 보류: ' . implode(' / ', $err) : ' 통과') . "\n";
  if ($dry) continue;
  $done[$k] = $err ?: 'ok'; update_option('cb_done', array_slice($done, -200, null, true), false);
  if (!is_array($p)) continue;
  $src = implode('', array_map(fn($s) => '<li><a href="' . esc_url($s['url'] ?? '') . '" target="_blank" rel="noopener nofollow">' . esc_html($s['name'] ?? '') . '</a></li>', $p['sources'] ?? []));
  $cta = cb_cta($p['title'] ?? '');
  $html = cb_autolink(wp_kses_post($p['html'] ?? ''), 0, 3) . "\n<h2>출처</h2>\n<ul>$src</ul>\n"
    . ($cta[0] ? "<h2>$cta[0]</h2>\n" : '') . $cta[1] . "\n"
    . '<p><small>이 글은 AI가 공개 자료를 모아 작성하고 자동 검사를 거쳐 게시했습니다. 투자 권유가 아니며, 투자 결정과 책임은 본인에게 있습니다.</small></p>';
  $cat = get_category_by_slug(($p['category'] ?? '') === 'cointip' ? 'cointip' : 'nowcoin');
  $id = wp_insert_post(wp_slash(['post_title' => sanitize_text_field($p['title'] ?? $slug), 'post_name' => $slug, 'post_content' => $html, 'post_excerpt' => sanitize_text_field($p['excerpt'] ?? ''), 'post_status' => 'draft', 'post_author' => 1, 'post_category' => $cat ? [$cat->term_id] : [], 'meta_input' => ['_cb_auto' => 1, 'rank_math_description' => sanitize_text_field($p['excerpt'] ?? ''), 'rank_math_focus_keyword' => sanitize_text_field($p['keyword'] ?? '')]]), true);
  if (is_wp_error($id)) { echo $id->get_error_message() . "\n"; continue; }
  if ($err) { update_post_meta($id, '_cb_errors', $err); continue; }
  $ph = cb_photo_pick(cb_photo_group($p['title']));
  if ($ph) set_post_thumbnail($id, $ph);
  elseif (empty(($b = $thumb($p, $slug))['error'])) {
    require_once ABSPATH . 'wp-admin/includes/image.php';
    $a = wp_insert_attachment(['post_mime_type' => 'image/png', 'post_title' => $p['title'], 'post_status' => 'inherit'], $b['file'], $id);
    wp_update_attachment_metadata($a, wp_generate_attachment_metadata($a, $b['file']));
    update_post_meta($a, '_wp_attachment_image_alt', sanitize_text_field($p['title']));
    set_post_thumbnail($id, $a);
  }
  wp_publish_post($id); $today++;
  echo 'PUBLISHED ' . get_permalink($id) . "\n";
}
