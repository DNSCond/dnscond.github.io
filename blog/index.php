<?php use function ANTHeader\create_head3;

$BLOGURL = "{$_SERVER['HTTP_XFILENAME']}";
require_once "{$_SERVER['DOCUMENT_ROOT']}/require/header3/head3.php";
create_head3($title = 'DNSCond\'s Blog', [
    'siteOverride' => "https://dnscond.github.io", 'stylelinks' => ['style.css'],
    'base' => ("{$_GET['isntLocalhost']}") ? '/' : '/dnscond.github.io/', 'bread' => [
        ['text' => 'DNSCond.GitHub.io', 'href' => 'https://dnscond.github.io/'],
        ['text' => 'Blog', 'href' => 'https://dnscond.github.io/blog/'],
    ], 'localhostIconOverride' => '/dnscond.github.io/favicon.ico',
    'canonical' => 'https://dnscond.github.io/blog/',
    'metatags' => [['referrer', 'no-referrer']],
    'noVent' => true,
]);
$data = json_decode(file_get_contents('php://input'), true);
//echo '<script type=application/json is=output-script>' . json_encode($data, JSON_PRETTY_PRINT) . '</script>';
echo "<h1>$title</h1><OL>";
foreach ($data as $item) {
    echo "\n<LI><ARTicle><H2><a href=/blog/{$item['url']}>{$item['headers']['xtitle']}</a></H2>Written by"
        . " <span>{$item['user']}</span> at " . mktimeTag(+$item['datetime']) . "</ARTicle>";
}
echo "\n</OL>";
function mktimeTag(int $unixSeconds): string
{
    $whatwg = 'Y-m-d\\TH:i:s\\Z';
    $displayfromat = 'M d Y H:i \\U\\T\\C';
    $htmltime = gmdate($whatwg, $unixSeconds);
    $displaytime = gmdate($displayfromat, $unixSeconds);
    return "<Time DateTime=$htmltime>$displaytime</Time>";
}

