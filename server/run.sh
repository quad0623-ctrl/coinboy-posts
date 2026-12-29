#!/bin/sh
# cron: pull drafts, then validate and publish as www-data
export HOME=/tmp GIT_TERMINAL_PROMPT=0
R=/opt/cb/repo
[ -d $R/.git ] || git clone -q --depth 1 https://github.com/quad0623-ctrl/coinboy-posts $R 2>/dev/null || exit 0
git -C $R fetch -q --depth 1 origin HEAD && git -C $R reset -q --hard FETCH_HEAD
exec wp --path=/var/www/html/wordpress --skip-themes eval-file /opt/cb/pub.php $R
