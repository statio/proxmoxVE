<?php

namespace Proxmox\Api\Nodes\Node\AccessLog;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Stats
 * @package Proxmox\Api\Nodes\Node\AccessLog
 */
class Stats extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'stats/');
    }

    /**
     * Count the requests of the API access log of pveproxy and spiceproxy, including its rotated copies, in a time range, which defaults to the last day. As the log is not ordered by time, the counting reads through the files like a page of the access log does, as much as one page at most, and tells which parts of the files it covered.
     *
     * HTTP GET `/nodes/{node}/access-log/stats`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/access-log/stats
     * Permissions:
     * Check: `["perm", "/nodes/{node}", ["Sys.Syslog"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `auth-id` (string, optional) typetext `<string>`
     *   Only requests whose user or API token contains this text, ignoring case, so a user
     *   also matches its own API tokens.
     * - `auth-id-exact` (boolean, optional) typetext `<boolean>`
     *   Whether 'auth-id' only matches itself as a whole, so a user does not match its API
     *   tokens, and '-' matches requests without any.
     * - `bucket` (integer, optional) typetext `<integer> (1 - 9223372036854775807)`; minimum 1; maximum 9223372036854775807
     *   The length of a histogram bucket in seconds, chosen for at most 300 buckets if not
     *   set.
     * - `client` (string, optional) format `ip`; typetext `<string>`
     *   Only requests from this client address.
     * - `max-status` (integer, optional) typetext `<integer> (100 - 999)`; minimum 100; maximum 999
     *   Only responses with a known HTTP status code of at most this value.
     * - `method` (string, optional) typetext `<string>`
     *   Only requests with this HTTP method.
     * - `min-status` (integer, optional) typetext `<integer> (100 - 999)`; minimum 100; maximum 999
     *   Only responses with a known HTTP status code of at least this value.
     * - `path` (string, optional) typetext `<string>`
     *   Only requests whose path contains this text.
     * - `path-group` (string, optional) typetext `<string>`
     *   Only requests whose path falls into this group, as the statistics list them.
     * - `search` (string, optional) typetext `<string>`
     *   Only requests whose client address, user or path contains this text, ignoring case.
     * - `since` (integer, optional) typetext `<integer> (0 - 253402300799)`; minimum 0; maximum 253402300799
     *   Only requests logged at or after this UNIX epoch.
     * - `top` (integer, optional) default `10`; typetext `<integer> (1 - 100)`; minimum 1; maximum 100
     *   The number of values with the most requests to list.
     * - `until` (integer, optional) typetext `<integer> (0 - 253402300799)`; minimum 0; maximum 253402300799
     *   Only requests logged at or before this UNIX epoch.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `object`
     * - properties:
     *   - `auth-ids` (object, required)
     *     The users and API tokens with the most requests.
     *     - type: `object`
     *       The users and API tokens with the most requests.
     *     - properties:
     *       - `others` (object, required)
     *         The requests of all other values.
     *         - type: `object`
     *         - properties:
     *           - `client-errors` (integer, required)
     *             The number of requests with a known client-error status, 400 to 499.
     *           - `requests` (integer, required)
     *             The number of requests.
     *           - `server-errors` (integer, required)
     *             The number of requests with a known server-error status, 500 or more.
     *           - `unauthenticated` (integer, required)
     *             The number of requests without an authenticated user.
     *       - `rows` (array, required)
     *         The values with the most requests, most first.
     *         - type: `array`
     *         - items:
     *           - type: `object`
     *           - properties:
     *             - `client-errors` (integer, required)
     *               The number of requests with a known client-error status, 400 to 499.
     *             - `key` (string, optional)
     *               The value, missing for requests without one.
     *             - `last` (integer, required)
     *               When the newest of the requests got logged, as UNIX epoch.
     *             - `requests` (integer, required)
     *               The number of requests.
     *             - `server-errors` (integer, required)
     *               The number of requests with a known server-error status, 500 or more.
     *             - `unauthenticated` (integer, required)
     *               The number of requests without an authenticated user.
     *       - `tracked` (integer, required)
     *         The number of values counted separately.
     *       - `truncated` (boolean, required)
     *         Whether there were more values than get counted separately, so further ones only
     *         count as others, and the rows need not be the values with the most requests of all.
     *   - `clients` (object, required)
     *     The client addresses with the most requests.
     *     - type: `object`
     *       The client addresses with the most requests.
     *     - properties:
     *       - `others` (object, required)
     *         The requests of all other values.
     *         - type: `object`
     *         - properties:
     *           - `client-errors` (integer, required)
     *             The number of requests with a known client-error status, 400 to 499.
     *           - `requests` (integer, required)
     *             The number of requests.
     *           - `server-errors` (integer, required)
     *             The number of requests with a known server-error status, 500 or more.
     *           - `unauthenticated` (integer, required)
     *             The number of requests without an authenticated user.
     *       - `rows` (array, required)
     *         The values with the most requests, most first.
     *         - type: `array`
     *         - items:
     *           - type: `object`
     *           - properties:
     *             - `client-errors` (integer, required)
     *               The number of requests with a known client-error status, 400 to 499.
     *             - `key` (string, optional)
     *               The value, missing for requests without one.
     *             - `last` (integer, required)
     *               When the newest of the requests got logged, as UNIX epoch.
     *             - `requests` (integer, required)
     *               The number of requests.
     *             - `server-errors` (integer, required)
     *               The number of requests with a known server-error status, 500 or more.
     *             - `unauthenticated` (integer, required)
     *               The number of requests without an authenticated user.
     *       - `tracked` (integer, required)
     *         The number of values counted separately.
     *       - `truncated` (boolean, required)
     *         Whether there were more values than get counted separately, so further ones only
     *         count as others, and the rows need not be the values with the most requests of all.
     *   - `complete` (boolean, required)
     *     Whether all lines of all files got counted. Otherwise, the counts are only those of
     *     the covered parts.
     *   - `covered` (array, required)
     *     The parts of the files that got counted, newest first.
     *     - type: `array`
     *       The parts of the files that got counted, newest first.
     *     - items:
     *       - type: `object`
     *       - properties:
     *         - `end` (integer, required)
     *           Where the part ends, as offset in the uncompressed data.
     *         - `file` (string, required)
     *           The name of the file.
     *         - `start` (integer, required)
     *           Where the part starts, as offset in the uncompressed data.
     *   - `dated-copies` (array, optional)
     *     Rotated copies named by date, as logrotate's 'dateext' names them, which are not
     *     counted but can hold requests of the time range.
     *     - type: `array`
     *       Rotated copies named by date, as logrotate's 'dateext' names them, which are not
     *       counted but can hold requests of the time range.
     *     - items:
     *       - type: `string`
     *   - `gaps` (array, required)
     *     The damaged compressed copy the counting stopped at.
     *     - type: `array`
     *       The damaged compressed copy the counting stopped at.
     *     - items:
     *       - type: `object`
     *       - properties:
     *         - `end` (integer, optional)
     *           Where the skipped part ends, missing if at the end of a compressed copy.
     *         - `file` (string, required)
     *           The name of the file.
     *         - `reason` (string, required) enum `too-large`, `damaged`
     *           Why the part was skipped: reaching it needs decompressing more of a compressed copy
     *           than one page reads, or the copy is damaged.
     *         - `start` (integer, required)
     *           Where the skipped part starts, as offset in the uncompressed data.
     *   - `histogram` (object, required)
     *     The matching requests over the time range.
     *     - type: `object`
     *       The matching requests over the time range.
     *     - properties:
     *       - `bucket` (integer, required)
     *         The length of a bucket in seconds.
     *       - `counts` (array, required)
     *         The requests of each bucket.
     *         - type: `array`
     *         - items:
     *           - type: `object`
     *           - properties:
     *             - `client-errors` (integer, required)
     *               The number of requests with a known client-error status, 400 to 499.
     *             - `requests` (integer, required)
     *               The number of requests.
     *             - `server-errors` (integer, required)
     *               The number of requests with a known server-error status, 500 or more.
     *             - `unauthenticated` (integer, required)
     *               The number of requests without an authenticated user.
     *       - `start` (integer, required)
     *         The start of the first bucket, as UNIX epoch.
     *   - `invalid-lines` (integer, required)
     *     The number of lines that failed to parse, of the ones parsed completely. Lines whose
     *     first fields already rule them out do not get parsed further.
     *   - `path-groups` (object, required)
     *     The path groups with the most requests, which replace the parts of API paths naming
     *     objects, like IDs, with placeholders.
     *     - type: `object`
     *       The path groups with the most requests, which replace the parts of API paths
     *       naming objects, like IDs, with placeholders.
     *     - properties:
     *       - `others` (object, required)
     *         The requests of all other values.
     *         - type: `object`
     *         - properties:
     *           - `client-errors` (integer, required)
     *             The number of requests with a known client-error status, 400 to 499.
     *           - `requests` (integer, required)
     *             The number of requests.
     *           - `server-errors` (integer, required)
     *             The number of requests with a known server-error status, 500 or more.
     *           - `unauthenticated` (integer, required)
     *             The number of requests without an authenticated user.
     *       - `rows` (array, required)
     *         The values with the most requests, most first.
     *         - type: `array`
     *         - items:
     *           - type: `object`
     *           - properties:
     *             - `client-errors` (integer, required)
     *               The number of requests with a known client-error status, 400 to 499.
     *             - `key` (string, optional)
     *               The value, missing for requests without one.
     *             - `last` (integer, required)
     *               When the newest of the requests got logged, as UNIX epoch.
     *             - `requests` (integer, required)
     *               The number of requests.
     *             - `server-errors` (integer, required)
     *               The number of requests with a known server-error status, 500 or more.
     *             - `unauthenticated` (integer, required)
     *               The number of requests without an authenticated user.
     *       - `tracked` (integer, required)
     *         The number of values counted separately.
     *       - `truncated` (boolean, required)
     *         Whether there were more values than get counted separately, so further ones only
     *         count as others, and the rows need not be the values with the most requests of all.
     *   - `searched-back-to` (integer, optional)
     *     The time of the oldest request looked at, matching or not, as UNIX epoch. Requests
     *     are not strictly ordered in the log, so this does not bound the covered time.
     *   - `since` (integer, required)
     *     The start of the time range, as UNIX epoch.
     *   - `statuses` (object, required)
     *     The status codes with the most requests. A missing key denotes an unknown status.
     *     Error counts include only requests with a known status.
     *     - type: `object`
     *       The status codes with the most requests. A missing key denotes an unknown
     *       status. Error counts include only requests with a known status.
     *     - properties:
     *       - `others` (object, required)
     *         The requests of all other values.
     *         - type: `object`
     *         - properties:
     *           - `client-errors` (integer, required)
     *             The number of requests with a known client-error status, 400 to 499.
     *           - `requests` (integer, required)
     *             The number of requests.
     *           - `server-errors` (integer, required)
     *             The number of requests with a known server-error status, 500 or more.
     *           - `unauthenticated` (integer, required)
     *             The number of requests without an authenticated user.
     *       - `rows` (array, required)
     *         The values with the most requests, most first.
     *         - type: `array`
     *         - items:
     *           - type: `object`
     *           - properties:
     *             - `client-errors` (integer, required)
     *               The number of requests with a known client-error status, 400 to 499.
     *             - `key` (string, optional)
     *               The value, missing for requests without one.
     *             - `last` (integer, required)
     *               When the newest of the requests got logged, as UNIX epoch.
     *             - `requests` (integer, required)
     *               The number of requests.
     *             - `server-errors` (integer, required)
     *               The number of requests with a known server-error status, 500 or more.
     *             - `unauthenticated` (integer, required)
     *               The number of requests without an authenticated user.
     *       - `tracked` (integer, required)
     *         The number of values counted separately.
     *       - `truncated` (boolean, required)
     *         Whether there were more values than get counted separately, so further ones only
     *         count as others, and the rows need not be the values with the most requests of all.
     *   - `stopped` (string, optional) enum `read-budget`, `parse-budget`, `damaged`
     *     Why the counting stopped before the oldest file ended.
     *   - `total` (object, required)
     *     The counts of all matching requests.
     *     - type: `object`
     *       The counts of all matching requests.
     *     - properties:
     *       - `client-errors` (integer, required)
     *         The number of requests with a known client-error status, 400 to 499.
     *       - `requests` (integer, required)
     *         The number of requests.
     *       - `server-errors` (integer, required)
     *         The number of requests with a known server-error status, 500 or more.
     *       - `unauthenticated` (integer, required)
     *         The number of requests without an authenticated user.
     *   - `until` (integer, required)
     *     The end of the time range, as UNIX epoch.
     */
    public function get(array $params = []): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional(), $params);
    }

}
