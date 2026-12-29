<?php
// 글 화면: 대표 사진 표시, 목록 들여쓰기와 그림 간격 정리
$css = preg_replace('~\n?/\* cb-post \*/.*?/\* /cb-post \*/~s', '', wp_get_custom_css());
$css .= <<<'C'

/* cb-post */
body.single .page-header-image-single,body.single .featured-image.page-header-image-single{display:block!important;max-width:820px;margin:20px auto 0;padding:0}
body.single .page-header-image-single img{display:block;width:100%;aspect-ratio:16/9;object-fit:cover;border-radius:10px}
body.postid-259 .page-header-image-single,body.postid-264 .page-header-image-single,body.postid-1063 .page-header-image-single{display:none!important}
body.single .entry-content ul,body.single .entry-content ol{margin-left:1.3em;padding-left:0}
body.single .entry-content #toc_container ul{margin-left:0}
body.single .entry-content .cb-chart{margin:1.6em 0 2em}
body.single .entry-content .cb-chart figcaption{font-size:.8rem;color:#64748b;text-align:center}
/* /cb-post */
C;
wp_update_custom_css_post($css); echo 'css ' . strlen($css) . "\n";
