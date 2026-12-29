<?php
// 본문에서 처음 나오는 용어를 그 용어를 설명하는 가이드로 연결한다(글마다 최대 $max개). 요약 상자, 소제목, 표, JBit 안내부터 끝까지는 건드리지 않는다.
function cb_autolink($html, $self = 0, $max = 3, &$hit = []) {
  static $map = [[423, '휩소'], [777, '맥스페인'], [756, '숏\s?스퀴즈'], [648, '페드워치|FedWatch'], [132, '교차 마진|격리 마진|마진 비율'], [588, '디베이스먼트'], [416, '디커플링'], [577, '알트\s?시즌'], [193, 'RWA'], [672, '200주 (?:이동평균선|이동평균|EMA)'], [622, '공포[·\s]?탐욕\s?지수|탐욕 지수'], [901, '코인 세금|가상자산 과세'], [583, '미결제약정'], [559, '국채 바이백|바이백'], [430, '시드 문구|하드웨어 지갑'], [898, '롱 청산|숏 청산|강제 청산|대량 청산'], [689, 'CPI|소비자물가'], [404, 'FOMC'], [167, '온체인'], [700, '순유출'], [374, '순유입'], [247, '포지션 크기'], [141, '손절'], [941, '거래량']];
  $end = strpos($html, 'class="cb-cta"'); $end = $end === false ? strlen($html) : (int) strrpos(substr($html, 0, $end), '<p');
  if (($s = strpos($html, '<h2>출처</h2>')) !== false && $s < $end) $end = $s;
  $k = strpos($html, 'cb-keybox'); $beg = $k === false ? 0 : (int) strpos($html, '</div>', $k); if (!$beg) $beg = $k === false ? 0 : (int) strpos($html, '</ul>', $k);
  if ($end <= $beg) return $html;
  $all = strtolower(urldecode($html)); $n = 0; $body = substr($html, $beg, $end - $beg); $tok = preg_split('/(<!--.*?-->|<[^>]+>)/su', $body, -1, PREG_SPLIT_DELIM_CAPTURE);
  $n = max(0, preg_match_all('#<a [^>]*href="https://coinboy\.blog/#', $body));
  foreach ($map as [$id, $re]) {
    if ($n >= $max) break; if ($id == $self || get_post_status($id) !== 'publish') continue;
    $u = 'https://coinboy.blog/' . get_post($id)->post_name . '/'; if (strpos($all, strtolower(urldecode($u))) !== false) continue;
    $no = $in = 0;
    foreach ($tok as $i => $x) {
      if ($i % 2) { if (preg_match('#^<(/?)(a|h[1-6]|table|figure|strong|script|style)\b#i', $x, $m)) $no += $m[1] ? -1 : 1; elseif (preg_match('#^<(/?)(p|li)\b#i', $x, $m)) $in = $m[1] ? 0 : 1; continue; }
      if ($no > 0 || !$in || !preg_match("/$re/u", $x, $m, PREG_OFFSET_CAPTURE)) continue;
      $w = $m[0][0]; $o = $m[0][1]; array_splice($tok, $i, 1, [substr($x, 0, $o), "<a href=\"$u\">", $w, '</a>', substr($x, $o + strlen($w))]); $n++; $hit[] = $id; break;
    }
  }
  return substr($html, 0, $beg) . implode('', $tok) . substr($html, $end);
}
