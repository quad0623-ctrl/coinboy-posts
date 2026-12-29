<?php
$css = wp_get_custom_css();
$css = preg_replace('#\n/\* cb-list \*/.*?/\* /cb-list \*/#s', '', $css);
$css .= '
/* cb-list */
body.archive .site-main,body.search .site-main{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:28px 24px;padding:32px 40px;margin:0}
body.archive .page-header,body.archive .paging-navigation,body.search .page-header,body.search .paging-navigation{grid-column:1/-1;padding:0;margin:0;border:0}
body.archive .page-header h1,body.search .page-header h1{font-size:1.55rem;font-weight:700;margin:0 0 6px}
body.archive .site-main article,body.search .site-main article{margin:0;border:0;padding:0;background:none}
body.archive .site-main .inside-article,body.search .site-main .inside-article{display:flex;flex-direction:column;padding:0;border:0;box-shadow:none;background:none}
body.archive .post-image,body.search .post-image{order:-1;margin:0 0 10px}
body.archive .post-image img,body.search .post-image img{display:block;width:100%;aspect-ratio:16/9;object-fit:cover;border-radius:8px}
body.archive .site-main .entry-title,body.search .site-main .entry-title{font-size:1rem;font-weight:600;line-height:1.5;word-break:keep-all;overflow-wrap:anywhere;margin:0 0 6px}
body.archive .entry-meta .byline,body.search .entry-meta .byline,body.archive .entry-summary,body.search .entry-summary,body.archive footer.entry-meta,body.search footer.entry-meta{display:none}
@media(max-width:900px){body.archive .site-main,body.search .site-main{grid-template-columns:repeat(2,minmax(0,1fr));padding:28px 24px}}
@media(max-width:600px){body.archive .site-main,body.search .site-main{grid-template-columns:1fr;padding:24px 18px}}
/* /cb-list */';
wp_update_custom_css_post($css); update_option('posts_per_page', 12); echo "ok\n";
