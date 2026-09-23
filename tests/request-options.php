<?php

require dirname(__DIR__) . '/vendor/autoload.php';

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use Proxmox\API;
use Proxmox\Exception\ProxmoxApiException;
use Proxmox\PVE;
use Psr\Log\AbstractLogger;

$tests = 0;
$assertions = 0;

function same($expected, $actual): void
{
    global $assertions;
    ++$assertions;
    if ($actual !== $expected) {
        throw new RuntimeException('Expected ' . var_export($expected, true) . ', got ' . var_export($actual, true));
    }
}

function test(string $name, callable $callback): void
{
    global $tests;
    $callback();
    ++$tests;
    echo "PASS $name\n";
}

function response(array $data = []): Response
{
    return new Response(200, ['Content-Type' => 'application/json'], json_encode(['data' => $data]));
}

function loginResponse(): Response
{
    return response(['ticket' => 'test-ticket', 'CSRFPreventionToken' => 'test-csrf']);
}

function client(array &$history, array $responses, array $defaults = []): Client
{
    $stack = HandlerStack::create(new MockHandler($responses));
    $stack->push(Middleware::history($history));
    return new Client(['handler' => $stack] + $defaults);
}

function api(string $type, Client $client, array $options = [], bool $debug = false, bool $lazy = false): API|PVE
{
    return $type === API::class
        ? new API('pve.example.test', 'user@pve!token', 'test-secret', 8006, $debug, $client, null, true, $options)
        : new PVE('pve.example.test', 'user', 'test-password', 8006, 'pam', $debug, $lazy, $client, null, true, $options);
}

$strict = ['verify' => true, 'allow_redirects' => false, 'proxy' => '', 'debug' => false, 'connect_timeout' => 10, 'timeout' => 30];

foreach ([API::class, PVE::class] as $type) {
    test("$type legacy constructors and injected defaults", function () use ($type) {
        $history = [];
        $http = client($history, [loginResponse(), response()], ['verify' => true, 'timeout' => 91]);
        $api = $type === API::class
            ? new API('pve.example.test', 'user@pve!token', 'test-secret', 8006, false, $http)
            : new PVE('pve.example.test', 'user', 'test-password', 8006, 'pam', false, false, $http);
        $api->version()->get();
        same($http, $api->getHttpClient());
        same([], $api->getRequestOptions());
        foreach ($history as $transaction) {
            same(false, $transaction['options']['verify']);
            same(false, isset($transaction['options']['debug']));
            same(91, $transaction['options']['timeout']);
        }
    });

    test("$type strict options on every verb and authentication", function () use ($type, $strict) {
        $history = [];
        $http = client($history, [loginResponse(), response(), response(), response(), response()], ['verify' => false]);
        $api = api($type, $http, $strict, true);
        $params = ['verify' => false, 'command' => ['/bin/cat', '/example']];
        foreach (['get', 'post', 'put', 'delete'] as $method) {
            $api->getApi()->$method('nodes/node/qemu/100/agent/exec', $params);
        }
        same($http, $api->getHttpClient());
        same($type === PVE::class ? 5 : 4, count($history));
        foreach ($history as $transaction) {
            foreach ($strict as $key => $value) {
                same($value, $transaction['options'][$key]);
            }
            $request = $transaction['request'];
            same('https', $request->getUri()->getScheme());
            same('pve.example.test', $request->getUri()->getHost());
            if ($request->getUri()->getPath() === '/api2/json/access/ticket') {
                same(['username' => 'user', 'password' => 'test-password', 'realm' => 'pam'], json_decode((string) $request->getBody(), true));
                same('', $request->getHeaderLine('Cookie'));
                continue;
            }
            if ($type === API::class) {
                same('PVEAPIToken=user@pve!token=test-secret', $request->getHeaderLine('Authorization'));
            } else {
                same('test-csrf', $request->getHeaderLine('CSRFPreventionToken'));
                same('PVEAuthCookie=test-ticket', $request->getHeaderLine('Cookie'));
            }
            if (in_array($request->getMethod(), ['GET', 'DELETE'], true)) {
                same(http_build_query($params, '', '&', PHP_QUERY_RFC3986), $request->getUri()->getQuery());
                same('', (string) $request->getBody());
            } else {
                same($params, json_decode((string) $request->getBody(), true));
            }
        }
    });

    test("$type setter updates existing endpoints and preserves false/empty/zero values", function () use ($type, $strict) {
        $history = [];
        $http = client($history, [loginResponse(), response(), response(), response()]);
        $api = api($type, $http);
        $endpoint = $api->version();
        $api->setRequestOptions(['verify' => '/example/ca.pem'] + $strict);
        $endpoint->get();
        same('/example/ca.pem', end($history)['options']['verify']);
        $options = ['verify' => false, 'timeout' => 0, 'connect_timeout' => 0, 'debug' => false, 'proxy' => '', 'allow_redirects' => false];
        $api->setRequestOptions($options);
        $endpoint->get();
        foreach ($options as $key => $value) {
            same($value, end($history)['options'][$key]);
        }
        same($options, $api->getRequestOptions());
        $api->setRequestOptions([]);
        $endpoint->get();
        same(false, end($history)['options']['verify']);
        same(false, isset(end($history)['options']['timeout']));
        same($http, $api->getHttpClient());
        $api->setRequestOptions($strict);
        $other = api($type, client($history, [loginResponse()]));
        same([], $other->getRequestOptions());
        same($strict, $api->getRequestOptions());
    });

    test("$type rejects endpoint overrides without changing existing options", function () use ($type, $strict) {
        $history = [];
        $api = api($type, client($history, [loginResponse()]), $strict);
        foreach (['handler', 'base_uri', 'auth', 'headers', 'cookies', 'query', 'json', 'body', 'form_params', 'multipart'] as $key) {
            try {
                $api->setRequestOptions([$key => null]);
                throw new RuntimeException("Accepted reserved option: $key");
            } catch (InvalidArgumentException $exception) {
                same(true, str_contains($exception->getMessage(), $key));
                same($strict, $api->getRequestOptions());
            }
        }
    });

    test("$type empty request payloads retain their encoding", function () use ($type, $strict) {
        $history = [];
        $api = api($type, client($history, [loginResponse(), response(), response(), response()]), $strict);
        foreach (['post', 'put', 'delete'] as $method) {
            $api->getApi()->$method('example');
            $request = end($history)['request'];
            same('', (string) $request->getBody());
            same('', $request->getUri()->getQuery());
            same('', $request->getHeaderLine('Content-Type'));
        }
    });

    test("$type logger middleware and error handling", function () use ($type, $strict) {
        foreach ([false, true] as $throwOnError) {
            $logger = new class extends AbstractLogger {
                public array $records = [];
                public function log($level, $message, array $context = []): void
                {
                    $this->records[] = [$level, (string) $message, $context];
                }
            };
            $api = $type === API::class
                ? new API('pve.example.test', 'user@pve!token', 'test-secret', logger: $logger, throwOnError: $throwOnError, requestOptions: $strict)
                : new PVE('pve.example.test', 'user', 'test-password', lazyLogin: true, logger: $logger, throwOnError: $throwOnError, requestOptions: $strict);
            $responses = $type === PVE::class ? [loginResponse()] : [];
            $responses[] = new Response(503, [], '{"errors":"unavailable"}');
            $api->getHttpClient()->getConfig('handler')->setHandler(new MockHandler($responses));
            if ($type === PVE::class) {
                $api->getApi()->login();
            }
            try {
                same(null, $api->version()->get());
                same(false, $throwOnError);
            } catch (ProxmoxApiException $exception) {
                same(true, $throwOnError);
                same(503, $exception->getStatusCode());
                same('GET', $exception->getMethod());
                same('version/', $exception->getPath());
                same('{"errors":"unavailable"}', $exception->getResponseBody());
            }
            same(true, in_array('debug', array_column($logger->records, 0), true));
            same('error', end($logger->records)[0]);
        }
    });
}

test('PVE lazy login and relogin use current request options', function () use ($strict) {
    $history = [];
    $api = api(PVE::class, client($history, [loginResponse(), loginResponse()]), [], false, true);
    same([], $history);
    $api->setRequestOptions($strict);
    $api->getApi()->login();
    $api->setRequestOptions(['verify' => '/example/ca.pem']);
    $api->getApi()->login();
    same(true, $history[0]['options']['verify']);
    same('/example/ca.pem', $history[1]['options']['verify']);
});

test('Redirects remain disabled', function () use ($strict) {
    $history = [];
    $http = client($history, [new Response(302, ['Location' => 'https://redirect.example.test/'], '{"data":[]}'), response()]);
    $api = api(API::class, $http, $strict);
    same(['data' => []], $api->version()->get());
    same(1, count($history));
});

// Real TLS checks ensure strict options reject peers before sending credentials.
$directory = sys_get_temp_dir() . '/proxmoxve-tls-' . bin2hex(random_bytes(8));
mkdir($directory, 0700);
try {
    $config = $directory . '/openssl.cnf';
    file_put_contents($config, "[req]\ndistinguished_name=dn\n[dn]\n[v3]\nsubjectAltName=DNS:localhost\nbasicConstraints=critical,CA:TRUE\n");
    $key = openssl_pkey_new(['private_key_bits' => 2048]);
    $csr = openssl_csr_new(['commonName' => 'localhost'], $key, ['config' => $config, 'digest_alg' => 'sha256']);
    $certificate = openssl_csr_sign($csr, null, $key, 1, ['config' => $config, 'x509_extensions' => 'v3', 'digest_alg' => 'sha256']);
    openssl_x509_export($certificate, $pem);
    openssl_pkey_export($key, $private);
    file_put_contents($directory . '/ca.pem', $pem);
    file_put_contents($directory . '/peer.pem', $pem . $private);
    chmod($directory . '/peer.pem', 0600);

    foreach ([API::class, PVE::class] as $type) {
        foreach (['untrusted', 'trusted', 'wrong-host'] as $scenario) {
            test("$type real TLS $scenario", function () use ($type, $scenario, $strict, $directory) {
                $capture = $directory . '/capture';
                if (is_file($capture)) {
                    unlink($capture);
                }
                $process = proc_open([PHP_BINARY, __DIR__ . '/fixtures/tls-server.php', $directory . '/peer.pem', $capture],
                    [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes);
                try {
                    $port = trim(fgets($pipes[1]));
                    same(true, ctype_digit($port));
                    $host = $scenario === 'wrong-host' ? '127.0.0.1' : 'localhost';
                    $options = ['verify' => $scenario === 'untrusted' ? true : $directory . '/ca.pem'] + $strict;
                    try {
                        if ($type === API::class) {
                            $api = new API($host, 'user@pve!token', 'test-secret', (int) $port, throwOnError: true, requestOptions: $options);
                            $api->version()->get();
                        } else {
                            $api = new PVE($host, 'user', 'test-password', (int) $port, throwOnError: true, requestOptions: $options);
                            same('test-ticket', $api->getTicket());
                        }
                        same('trusted', $scenario);
                    } catch (ProxmoxApiException $exception) {
                        same(false, $scenario === 'trusted');
                        same(null, $exception->getStatusCode());
                        same(60, $exception->getPrevious()->getHandlerContext()['errno']);
                    }
                } finally {
                    $serverOutput = stream_get_contents($pipes[1]) . stream_get_contents($pipes[2]);
                    foreach ($pipes as $pipe) {
                        fclose($pipe);
                    }
                    $exitCode = proc_close($process);
                    if ($exitCode !== 0) {
                        throw new RuntimeException("TLS server exited with $exitCode: $serverOutput");
                    }
                    same('', $serverOutput);
                }
                same(true, is_file($capture));
                $bytes = file_get_contents($capture);
                if ($scenario === 'trusted') {
                    same(true, str_contains($bytes, $type === API::class ? 'PVEAPIToken=user@pve!token=test-secret' : 'test-password'));
                } else {
                    same('', $bytes);
                }
            });
        }
    }
} finally {
    foreach (glob($directory . '/*') as $path) {
        unlink($path);
    }
    rmdir($directory);
}

echo "$tests tests, $assertions assertions\n";
