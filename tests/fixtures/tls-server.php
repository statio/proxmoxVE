<?php

// One loopback connection; capture HTTP bytes only after a successful handshake.
$context = stream_context_create(['ssl' => ['local_cert' => $argv[1], 'verify_peer' => false]]);
$listener = stream_socket_server('tcp://127.0.0.1:0', $errno, $error, STREAM_SERVER_BIND | STREAM_SERVER_LISTEN, $context);
if ($listener === false) {
    throw new RuntimeException($error, $errno);
}
fwrite(STDOUT, substr(strrchr(stream_socket_get_name($listener, false), ':'), 1) . "\n");
fflush(STDOUT);
$connection = stream_socket_accept($listener, 5);
$request = '';
if ($connection !== false) {
    stream_set_timeout($connection, 3);
    if (@stream_socket_enable_crypto($connection, true, STREAM_CRYPTO_METHOD_TLS_SERVER)) {
        while (!str_contains($request, "\r\n\r\n") && ($line = @fgets($connection)) !== false) {
            $request .= $line;
        }
        preg_match('/Content-Length: (\d+)/i', $request, $matches);
        $remaining = (int) ($matches[1] ?? 0);
        while ($remaining > 0 && ($chunk = fread($connection, $remaining)) !== false && $chunk !== '') {
            $request .= $chunk;
            $remaining -= strlen($chunk);
        }
        if ($request !== '') {
            $body = '{"data":{"ticket":"test-ticket","CSRFPreventionToken":"test-csrf"}}';
            fwrite($connection, "HTTP/1.1 200 OK\r\nContent-Type: application/json\r\nContent-Length: " . strlen($body) . "\r\nConnection: close\r\n\r\n" . $body);
        }
    }
    fclose($connection);
}
file_put_contents($argv[2], $request);
fclose($listener);
