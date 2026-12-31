<?php
// 운빨테스트를 언어별 주소(/gatchatest/ko|en|ja|zh-tw/)로 보여 준다. 화면은 항상 최신 index.html을 그대로 쓰고, 언어와 검색 정보만 바꾼다.
if (empty($L)) { http_response_code(404); exit; }
$B = 'https://coinboy.blog/gatchatest/';
$X = [
  'ko' => ['운빨테스트', '운빨테스트 - 뽑기 확률, 룰렛, 사다리타기, 동전 던지기', '설치 없이 바로 쓰는 무료 확률 테스트입니다. 가챠 뽑기 확률과 천장을 체험하고 룰렛, 사다리타기, 팀 나누기, 동전 던지기, 주사위로 바로 정해 보세요.',
    '운빨테스트로 할 수 있는 일', ['<b>뽑기:</b> 항목마다 확률을 정하고 1번, 여러 번, 나올 때까지 뽑아 봅니다.', '<b>룰렛과 사다리타기:</b> 메뉴, 벌칙, 당번을 정할 때 씁니다.', '<b>팀·순서:</b> 이름을 넣으면 팀이나 순서를 무작위로 나눕니다.', '<b>천장:</b> 확률이 낮은 뽑기에서 몇 번을 뽑아야 하는지 체감합니다.'], '당첨 확률이 1%여도 100번 안에 한 번 이상 나올 확률은 약 63%입니다. 직접 뽑아 보면 이 차이를 쉽게 느낄 수 있습니다.'],
  'en' => ['Luck Test', 'Luck Test: Gacha Simulator, Spin the Wheel, Coin Flip', 'Free online luck test. Simulate gacha rates and pity, spin a custom wheel, draw a ladder, split teams, flip a coin or roll dice. Nothing to install.',
    'What you can do with Luck Test', ['<b>Draw:</b> set your own odds, then draw once, in bulk, or until you hit the item you want.', '<b>Roulette and ladder:</b> decide what to eat, who goes first or who pays.', '<b>Teams and order:</b> type in names and shuffle them at random.', '<b>Pity:</b> see how many pulls a low-rate gacha can really take.'], 'With a 1% rate, the chance of getting at least one hit in 100 pulls is only about 63%. A few simulated runs make that easy to feel.'],
  'ja' => ['運試しテスト', '運試しテスト：ガチャ確率シミュレーター・ルーレット・あみだくじ', '無料で使える運試しツールです。ガチャの確率と天井を体験し、ルーレット、あみだくじ、チーム分け、コイントス、サイコロもすぐに使えます。インストールは不要です。',
    '運試しテストでできること', ['<b>ガチャ：</b>確率を自分で決めて、1回、まとめて、または当たるまで引けます。', '<b>ルーレットとあみだくじ：</b>食事や順番、罰ゲームを決めるときに使えます。', '<b>チーム分け・順番：</b>名前を入れると、ランダムに分けられます。', '<b>天井：</b>低確率のガチャに何回かかるのかを体感できます。'], '確率1%のガチャを100回引いても、1回以上当たる確率は約63%です。実際に試すと、この感覚がよくわかります。'],
  'zh-tw' => ['運氣測試', '運氣測試：抽卡機率模擬、轉盤、爬梯子、擲硬幣', '免費線上運氣測試。模擬抽卡機率與保底，也能使用自訂轉盤、爬梯子、隨機分組、擲硬幣和擲骰子，不必安裝。',
    '運氣測試可以做什麼', ['<b>抽卡：</b>自己設定機率，可以抽一次、連抽，或抽到目標為止。', '<b>轉盤和爬梯子：</b>決定吃什麼、誰先開始或誰受罰。', '<b>分組和順序：</b>輸入名字，隨機分組或排序。', '<b>保底：</b>體驗低機率抽卡實際需要抽幾次。'], '即使機率是 1%，抽 100 次至少中一次的機率也只有約 63%。實際模擬幾次就能體會。'],
];
[$name, $t, $d, $h2, $li, $p] = $X[$L]; $e = fn($s) => htmlspecialchars($s, ENT_QUOTES); $tag = ['zh-tw' => 'zh-TW'][$L] ?? $L; $u = "$B$L/";
$s = file_get_contents(__DIR__ . '/index.html');
$s = preg_replace('/<title>.*?<\/title>|<meta (?:name="description"|property="og:[^"]*")[^>]*>|<link rel="(?:canonical|alternate)"[^>]*>/us', '', $s);
$s = preg_replace('/<html lang="[^"]*"/', "<html lang=\"$tag\"", $s, 1);
$head = "<base href=\"/gatchatest/\">\n    <title>{$e($t)}</title>\n    <meta name=\"description\" content=\"{$e($d)}\">\n    <link rel=\"canonical\" href=\"$u\">\n";
foreach (['ko' => 'ko', 'en' => 'en', 'ja' => 'ja', 'zh-TW' => 'zh-tw'] as $h => $x) $head .= "    <link rel=\"alternate\" hreflang=\"$h\" href=\"$B$x/\">\n";
$head .= "    <link rel=\"alternate\" hreflang=\"x-default\" href=\"$B\">\n    <meta property=\"og:type\" content=\"website\">\n    <meta property=\"og:title\" content=\"{$e($t)}\">\n    <meta property=\"og:description\" content=\"{$e($d)}\">\n    <meta property=\"og:url\" content=\"$u\">\n    <meta property=\"og:image\" content=\"{$B}icon-512x512.png\">\n"
  . "    <script>try{Object.defineProperty(navigator,'languages',{get:function(){return ['$tag']},configurable:true})}catch(e){}</script>\n    <style>.lt-about{max-width:488px;margin:24px auto 40px;padding:0 16px;font-size:15px;line-height:1.7;color:#475569}.lt-about h2{font-size:18px;margin:0 0 8px;color:#334155}.lt-about ul{padding-left:20px;margin:0 0 12px}</style>";
$s = preg_replace_callback('/<meta charset="UTF-8">/i', fn($m) => $m[0] . "\n    " . $head, $s, 1);
$s = preg_replace('/(<h1 id="mainAppTitle"[^>]*>)[^<]*/u', '${1}' . $name, $s, 1);
$i = strrpos($s, '<script src="./play.js'); $about = "<section class=\"lt-about\"><h2>$h2</h2><ul><li>" . implode('</li><li>', $li) . "</li></ul><p>$p</p></section>\n    ";
$s = $i === false ? $s : substr($s, 0, $i) . $about . substr($s, $i);
$j = __DIR__ . '/../wp-content/mu-plugins/cb-stat.js.txt'; if (is_file($j) && ($i = strrpos($s, '</body>')) !== false) $s = substr($s, 0, $i) . '<script>' . file_get_contents($j) . '</script>' . substr($s, $i);
header('Content-Type: text/html; charset=UTF-8'); header('Cache-Control: no-cache');
echo $s;
