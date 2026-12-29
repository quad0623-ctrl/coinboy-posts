<?php
// 계산기 3개: [cb_calc type="avg|liq|stop"]. 입력값은 브라우저 안에서만 계산하고 어디에도 보내지 않는다. (wp-content/mu-plugins)
add_shortcode('cb_calc', function ($a) {
  $f = [
    'avg' => ['물타기 계산기', [['p1', '지금 평균 단가', '100000'], ['q1', '갖고 있는 수량', '10'], ['p2', '추가로 살 가격', '80000'], ['m2', '추가로 살 금액', '800000']]],
    'liq' => ['청산가 계산기 (격리 마진)', [['e', '진입 가격', '50000'], ['l', '레버리지 (배)', '10'], ['m', '유지 증거금률 (%)', '0.5']]],
    'stop' => ['손절 계산기', [['c', '전체 투자금', '10000000'], ['r', '한 번에 잃어도 되는 비율 (%)', '2'], ['b', '매수 가격', '100000'], ['s', '손절 가격', '90000']]],
  ][$a['type'] ?? ''] ?? null;
  if (!$f) return '';
  $h = '';
  foreach ($f[1] as [$k, $n, $v]) $h .= "<label><span>$n</span><input name=\"$k\" type=\"text\" inputmode=\"decimal\" autocomplete=\"off\" value=\"" . (strlen($v) > 3 && ctype_digit($v) ? number_format((int) $v) : $v) . '"></label>';
  add_action('wp_footer', 'cb_calc_js');
  return '<style>.cb-calc{border:1px solid #cbd5e1;border-radius:12px;padding:20px;margin:0 0 1.5em;background:#f8fafc}.cb-calc strong.t{display:block;font-size:1.15em;margin-bottom:14px}.cb-calc .f{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px}.cb-calc label span{display:block;font-size:.9em;margin-bottom:4px}.cb-calc input{width:100%;box-sizing:border-box;font-size:17px;padding:10px 12px;border:1px solid #94a3b8;border-radius:8px;background:#fff;color:#0f172a}.cb-calc dl{margin:18px 0 0;border-top:1px solid #cbd5e1}.cb-calc dl div{display:flex;justify-content:space-between;gap:12px;padding:10px 0;border-bottom:1px solid #e2e8f0}.cb-calc dt{font-weight:400}.cb-calc dd{margin:0;white-space:nowrap;font-weight:700;text-align:right;font-variant-numeric:tabular-nums}.cb-calc p{margin:12px 0 0;color:#b91c1c}</style>'
    . '<form class="cb-calc" data-type="' . esc_attr($a['type']) . "\" onsubmit=\"return false\"><strong class=\"t\">$f[0]</strong><div class=\"f\">$h</div><div aria-live=\"polite\" class=\"o\"></div></form>";
});
function cb_calc_js() { static $d = 0; if (!$d++) echo '<script>' . file_get_contents(__DIR__ . '/cb-calc.js.txt') . '</script>'; }
