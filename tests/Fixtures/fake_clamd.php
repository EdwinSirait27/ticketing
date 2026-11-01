<?php

// Tiruan clamd untuk test: mengikuti framing INSTREAM dan menandai file yang berisi FAKE-VIRUS.
// Argumen opsional: balasan tetap, untuk menguji balasan yang tidak dikenal.

$fixedReply = $argv[1] ?? null;

$server = stream_socket_server('tcp://127.0.0.1:0');
echo parse_url('tcp://' . stream_socket_get_name($server, false), PHP_URL_PORT) . "\n";

$client = stream_socket_accept($server, 10);

$readExactly = function (int $length) use ($client): string {
    $data = '';

    while (strlen($data) < $length && !feof($client)) {
        $data .= fread($client, $length - strlen($data));
    }

    return $data;
};

if ($readExactly(10) !== "zINSTREAM\0") {
    fwrite($client, "UNKNOWN COMMAND\0");
    exit;
}

$content = '';

while (($length = unpack('N', $readExactly(4))[1]) > 0) {
    $content .= $readExactly($length);
}

$reply = str_contains($content, 'FAKE-VIRUS') ? 'stream: Fake-Signature FOUND' : 'stream: OK';

fwrite($client, ($fixedReply ?? $reply) . "\0");
