<?php use function ANTHeader\create_head3;
use function Helpers\htmlspecialchars12;

$BLOGURL = "{$_SERVER['HTTP_XFILENAME']}";
require_once "{$_SERVER['DOCUMENT_ROOT']}/require/header3/head3.php";
create_head3($title = "{$_SERVER['HTTP_XTITLE']}", [
    'siteOverride' => "https://dnscond.github.io", 'stylelinks' => ['style.css'],
    'base' => ("{$_GET['isntLocalhost']}") ? '/' : '/dnscond.github.io/', 'bread' => [
        ['text' => 'DNSCond.GitHub.io', 'href' => 'https://dnscond.github.io/'],
        ['text' => 'Blog', 'href' => 'https://dnscond.github.io/blog/'],
        ['text' => "{$_SERVER['HTTP_XTITLE']}", 'href' => "https://dnscond.github.io/blog/$BLOGURL"],
    ], 'localhostIconOverride' => '/dnscond.github.io/favicon.ico', 'noVent' => true,
    'canonical' => "https://dnscond.github.io/blog/$BLOGURL",
    'metatags' => [['referrer', 'no-referrer']],
]);
$author = $_SERVER['HTTP_FAUTHOR'];
$title = htmlspecialchars12($title);
header_remove('content-security-policy');
//echo '<script type=application/json is=output-script>' . json_encode($_SERVER, JSON_PRETTY_PRINT) . '</script>';
echo "<DiV class=divs><Main id=main><ARTicle><header><H1>$title</H1>\nWritten by <span>$author"
    . "</span> at " . mktimeTag(+$_SERVER['HTTP_FDATETIME']) . "</header>\n";
readfile('php://input');
echo "\n</ARTicle></Main></DiV>";
function mktimeTag(int $unixSeconds): string
{
    $whatwg = 'Y-m-d\\TH:i:s\\Z';
    $displayfromat = 'M d Y H:i \\U\\T\\C';
    $htmltime = gmdate($whatwg, $unixSeconds);
    $displaytime = gmdate($displayfromat, $unixSeconds);
    return "<Time DateTime=$htmltime>$displaytime</Time>";
}

