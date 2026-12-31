<?php use function ANTHeader\create_head3;

require_once "{$_SERVER['DOCUMENT_ROOT']}/require/header3/head3.php";
create_head3($title = 'DNSCond\'s Github pages', [
        'siteOverride' => "https://dnscond.github.io", 'stylelinks' => ['style.css'],
        'base' => ("{$_GET['isntLocalhost']}") ? '/' : '/dnscond.github.io/', 'bread' => [
                ['text' => 'DNSCond.GitHub.io', 'href' => 'https://dnscond.github.io/'],
        ], 'localhostIconOverride' => '/dnscond.github.io/favicon.ico', 'noVent' => true,
        'canonical' => 'https://dnscond.github.io/', 'class' => ['sans-serif'],
        'metatags' => [['referrer', 'no-referrer']],
]);
header_remove('content-security-policy') ?>
<div class=divs>
    <h1><?= '<a href=https://github.com/DNSCond/>DNSCond</a>' . substr($title, 7) ?></h1>
    <p>Im <a href=https://github.com/DNSCond/>DNSCond</a> and i make Websites and ANTRequest's code.
        i know a lot of js, php, and html, less of py and css, and am wanting to learn rust and wasm.
    <h2>Things i made</h2>
    <h3>On my own site</h3>
    <ul>
        <li><p><a href=https://antrequest.nl/>Character gallery</a>.
                <a href=https://github.com/DNSCond/gallery/>GitHub Repository</a>.
        <li><p><a href=https://antrequest.nl/dollmaker3/>Dollmaker</a>.
                <a href=https://github.com/DNSCond/dollmaker3/>GitHub Repository</a>.
        <li><p><a href=https://antrequest.nl/gallery/comics>Comics</a>.
        <li><p><a href=https://github.com/DNSCond/dnscond.github.io/>DNSCond.GitHub.io</a>.
        </li><!--<li><p><a href=https://antrequest.nl/hstspreloadhistory/>HSTS Preload List History Viewer</a>.
            Manually updated. <a href=https://github.com/DNSCond/hstspreloadhistory>GitHub Repository</a>.-->
        <li><a href=https://dnscond.github.io/rust-time-js/rust_time_js/>rust_time_js</a> (rust create).
            <a href=https://github.com/DNSCond/rust-time-js/>GitHub Repository</a>.
    </ul>
</div>
<div class=divs>
    <h2>Resources</h2>
    <UL>
        <LI><p><A href=https://developer.mozilla.org/>MDN (developer.mozilla.org)</A>
        <li><P><A href=https://developers.reddit.com/>Devvit (developers.reddit.com)</A>
        <LI><P><a href=https://github.com/>Github (github.com)</a>
    </UL>
</div>
<div class=divs><?= '<h2>DNSCond\'s Blog</h2>';
    $data = json_decode(file_get_contents('php://input'), true);
    foreach ($data as $item) echo "\n<ARTicle><H2><a href=/blog/{$item['url']}>{$item['headers']['xtitle']}</a></H2>"
            . "Written by <span>{$item['user']}</span> at " . mktimeTag(+$item['datetime']) . "</ARTicle>";
    function mktimeTag(int $unixSeconds): string
    {
        $whatwg = 'Y-m-d\\TH:i:s\\Z';
        $displayfromat = 'M d Y H:i \\U\\T\\C';
        $htmltime = gmdate($whatwg, $unixSeconds);
        $displaytime = gmdate($displayfromat, $unixSeconds);
        return "<Time DateTime=$htmltime>$displaytime</Time>";
    } ?></div>
<div class=divs>
    <h2>Convert Any Image File To Image/PNG</h2>
    <label>File to convert to png: <input type=file accept=image/*></label>
    <button type=submit>convert in browser</button>
    <noscript>please enable javascript</noscript>
    <a class=a hidden>Download</a>
    <ol class=errors></ol>
    <script type=module>
        const input = document.querySelector('input[type=file]'),
            a = document.querySelector('a.a'), ol = document.querySelector('ol.errors');
        document.querySelector('button[type=submit]').addEventListener('click',
            () => createImageBitmap(input.files[0]).then(imageBitmap => {
                const offscreenCanvas = new OffscreenCanvas(imageBitmap.width, imageBitmap.height),
                    ctx = offscreenCanvas.getContext("2d");
                ctx.drawImage(imageBitmap, 0, 0, imageBitmap.width, imageBitmap.height);
                return offscreenCanvas.convertToBlob();
            }).then(blob => {
                a.download = Date();
                const blobHref = URL.createObjectURL(blob);
                a.href = blobHref;
                a.click();
                return new Promise(resolve => setTimeout(resolve, 5000)).then(() => blobHref);
            }).then(URL.revokeObjectURL).catch(error => ol.append(Object.assign(document.createElement('li'), {textContent: String(error),})),));
    </script>
    <p>* must be supported (renderable) by your browser.
</div>
