<?php
require dirname(__DIR__) . '/app/bootstrap.php';
require_once APP_PATH . '/data/blog.php';

$fail = 0;
function assert_true(bool $cond, string $msg): void
{
    global $fail;
    if (!$cond) {
        echo "FAIL: {$msg}\n";
        $fail++;
    } else {
        echo "OK: {$msg}\n";
    }
}

assert_true(blog_slugify('Hello World!') === 'hello-world', 'slugify basic');
assert_true(blog_slugify('  ') === 'post', 'slugify empty');
assert_true(in_array('campus-life', blog_category_ids(), true), 'category ids');
assert_true(blog_category_label('news') === 'News', 'category label');

$dirty = '<p onclick="alert(1)">Hi <script>x</script><a href="javascript:alert(1)">x</a><strong>ok</strong></p>';
$clean = blog_sanitize_html($dirty);
assert_true(strpos($clean, '<script') === false, 'strip script');
assert_true(stripos($clean, 'onclick') === false, 'strip onclick');
assert_true(stripos($clean, 'javascript:') === false, 'strip javascript href');
assert_true(strpos($clean, '<strong>ok</strong>') !== false, 'keep strong');

exit($fail > 0 ? 1 : 0);
