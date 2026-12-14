# ProxmoxVE API
This **PHP 8+** Proxmox library allows, to interact with your Proxmox PVE server and cluster via API.

[![Latest Stable Version](https://poser.pugx.org/mrkampf/proxmox-ve/v/stable)](https://packagist.org/packages/mrkampf/proxmox-ve)
[![Total Downloads](https://poser.pugx.org/mrkampf/proxmox-ve/downloads)](https://packagist.org/packages/mrkampf/proxmox-ve)
[![Latest Unstable Version](https://poser.pugx.org/mrkampf/proxmox-ve/v/unstable)](https://packagist.org/packages/mrkampf/proxmox-ve)
[![License](https://poser.pugx.org/mrkampf/proxmox-ve/license)](https://packagist.org/packages/mrkampf/proxmox-ve)

> You find any errors, typos or you detect that something is not working as expected please open an [issue](https://github.com/MrKampf/proxmoxVE/issues/new). I'll try to release a fix asap.

## Getting Started

Recommended installation is using **Composer**. If you do not have **Composer**, what are you waiting for?

In the root of your project, execute the following:

```sh
$ composer require mrkampf/proxmox-ve
```

Or add this to your `composer.json` file:

```json
{
    "require": {
        "mrkampf/proxmox-ve": "^0.4.4"
    }
}
```

Then perform the installation:
```sh
$ composer install --no-dev
```

## Example

---
### From version 3.1

```php
<?php
// Require the autoloader
require_once 'vendor/autoload.php';

// Use the library namespace
use Proxmox\PVE;

// Then simply pass your credentials when creating the API client object.
$proxmox = new PVE("hostname", "username", "password", 8006, "pve", false);
// Note: Use "pam" instead of "pve" if you're using Standard Linux PAM authentication.

// Read all nodes
print_r($proxmox->nodes()->get());

// Read all LXC
print_r($proxmox->nodes()->lxc()->get());

// Read all LXC for a node
print_r($proxmox->nodes()->node("node_name")->lxc()->get());

// Read all qemu
print_r($proxmox->nodes()->qemu()->get());

// Read all QEMU for a node
print_r($proxmox->nodes()->node("node_name")->qemu()->get());

```

---
### API Token Support

```php
<?php
// Require the autoloader
require_once 'vendor/autoload.php';

// Use the library namespace
use Proxmox\API;

// Then simply pass your credentials when creating the API client object.
$proxmox = new API("hostname", "USER@REALM!TOKENID", "aaaaaaaaa-bbb-cccc-dddd-ef0123456789", 8006, false);

// Read all nodes
print_r($proxmox->nodes()->get());

// Read all LXC
print_r($proxmox->nodes()->lxc()->get());

// Read all LXC for a node
print_r($proxmox->nodes()->node("node_name")->lxc()->get());

// Read all qemu
print_r($proxmox->nodes()->qemu()->get());

// Read all QEMU for a node
print_r($proxmox->nodes()->node("node_name")->qemu()->get());

```

---
### Example for lazy login

```php
<?php
// Require the autoloader
require_once 'vendor/autoload.php';

// Use the library namespace
use Proxmox\PVE;

//Example for lazy login
$proxmox = new PVE("hostname", "username", "password", 8006, "pve", false, true);

//Login
$proxmox->getApi()->login();

// Read all nodes
print_r($proxmox->nodes()->get());

```

---
### HTTP request options

Both `API` (token authentication) and `PVE` (ticket authentication) accept a
trailing `requestOptions` array. Configure transport behavior without importing
Guzzle or replacing the client's logging middleware:

```php
$requestOptions = [
    'verify' => true,           // System CA trust, or a path to a CA bundle
    'allow_redirects' => false,
    'proxy' => '',             // Disable environment-configured proxies
    'debug' => false,
    'connect_timeout' => 10,   // Seconds
    'timeout' => 30,           // Seconds for the complete request
];

$proxmox = new \Proxmox\API(
    'pve.example.com', 'USER@REALM!TOKENID', 'token-secret',
    throwOnError: true,
    requestOptions: $requestOptions,
);

$proxmox = new \Proxmox\PVE(
    'pve.example.com', 'username', 'password',
    throwOnError: true,
    requestOptions: $requestOptions,
);
```

Options apply to every GET, POST, PUT and DELETE, including PVE's initial login
and later logins. Supply them in the constructor to configure the initial login;
for lazy login, they can also be set before calling `login()`.

```php
$proxmox->setRequestOptions($requestOptions);
// The setter replaces the previous array. To change just one option:
$proxmox->setRequestOptions(array_replace($proxmox->getRequestOptions(), [
    'timeout' => 60,
]));
```

Changes take effect on existing endpoint objects and preserve an injected HTTP
client and its middleware. Explicit options override the library's legacy
transport defaults and the injected client's defaults. Omitting them preserves
the existing behavior, including `verify => false`; enabling verification on
an injected Guzzle client alone still does not override that legacy default.
An explicit `debug => false` overrides the constructor's debug flag for transport
output without disabling PSR-3 logging or changing exception handling.

The array configures transport options. Client configuration (`handler`,
`base_uri`), authentication (`auth`, `headers`, `cookies`) and API parameters
(`query`, `json`, `body`, `form_params`, `multipart`) are rejected with
`InvalidArgumentException`. Pass API parameters to the endpoint method and use
the existing `httpClient` argument for custom handlers.

See [Guzzle's request options](https://docs.guzzlephp.org/en/stable/request-options.html)
for option types and handler support (`connect_timeout` requires cURL).

---
### Example for custom http client

```php
<?php
// Require the autoloader
require_once 'vendor/autoload.php';

// Use the library namespace
use Proxmox\PVE;

$customGuzzleHttpClient = new GuzzleHttp\Client();

//Example for lazy login
$proxmox = new PVE("hostname", "username", "password", 8006, "pve", false, false, $customGuzzleHttpClient);

// Read all nodes
print_r($proxmox->nodes()->get());

```

---
### For version 3.1

| WARNING: The array options is after version 3.0 no longer supported! |
| --- |

```php
<?php
// Require the autoloader
require_once 'vendor/autoload.php';

// Use the library namespace
use Proxmox\PVE;

/**
 * Connect established (For version 3.0) 
 * 
 * authType and port defaults to 'pam' and '8006' but you can specify them like so
 * 
 * !!! WARNING !!!
 * This variant is after version 3.0 no longer supported
 * 
*/
$credentials = [
    'hostname' => '127.0.0.1',
    'username' => 'root',
    'password' => 'example',
    'authType' => 'pam',
    'port' => '8006',
];

// Then simply pass your credentials when creating the API client object.
$proxmox = new PVE($credentials);

//Read all nodes
print_r($proxmox->nodes()->get());

//Read all lxc
print_r($proxmox->nodes()->lxc()->get());

//Read all qemu
print_r($proxmox->nodes()->qemu()->get());
```

[LICENSE]:./LICENSE
[PVE2 API Documentation]:http://pve.proxmox.com/pve-docs/api-viewer/index.html
[ProxmoxVE API]:http://pve.proxmox.com/wiki/Proxmox_VE_API
[Proxmox wiki]:http://pve.proxmox.com/wiki
[Composer]:https://getcomposer.org/

## PVE 9.3 API

Methods added for Proxmox VE 9.3 are documented in [docs/api/index.md](docs/api/index.md). Each entry has the purpose, HTTP verb, path, parameters, permissions, and return data from the `pve-docs` 9.3.1 API definition. The same text is on the PHP method.

## Tests

Run `composer install` followed by `composer test`. The regression suite uses
mock HTTP handlers and temporary loopback TLS servers; it needs PHP's cURL and
OpenSSL extensions and `proc_open`, but no Proxmox server or credentials.
