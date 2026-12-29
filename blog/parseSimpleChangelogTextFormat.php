<?php use function Helpers\parseHeaders;

require_once "{$_SERVER['DOCUMENT_ROOT']}/require/SimpleChangelogTextFormat.php";
$result = array();
header('content-type: application/json');
$data = file_get_contents('php://input');
$data = parseSimpleChangelogTextFormat($data);
foreach ($data as $item) {
    ['headers' => $headers, 'body' => $body] = parseHeaders($item['body'], true);
    $result[] = [
        'user' => $item['user'],
        'datetime' => $item['datetime'],
        'headers' => $headers,
        'body' => $body,
    ];
}

echo json_encode($result);
