<?php

namespace Proxmox\Api\Nodes\Node;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Nodes\Node\AccessLog\Stats;

/**
 * Class AccessLog
 * @package Proxmox\Api\Nodes\Node
 */
class AccessLog extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'access-log/');
    }

    /**
     * Count the requests of the API access log of pveproxy and spiceproxy, including its rotated copies, in a time range, which defaults to the last day. As the log is not ordered by time, the counting reads through the files like a page of the access log does, as much as one page at most, and tells which parts of the files it covered.
     *
     * Path `/nodes/{node}/access-log/stats`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/access-log/stats
     * @return Stats
     */
    public function stats(): Stats
    {
        return new Stats($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Read a page of the API access log of pveproxy and spiceproxy, including its rotated copies, newest requests first. A page ends once enough requests matched or after reading 512 MiB of log data, also without any match, and the next page continues at its 'next-cursor'. The values of query parameters are redacted for all but root@pam.
     *
     * HTTP GET `/nodes/{node}/access-log`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/access-log
     * Permissions:
     * Check: `["perm", "/nodes/{node}", ["Sys.Syslog"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `after` (string, optional) pattern `[A-Za-z0-9._-]+`
     *   Only the requests logged after this position, the 'head-cursor' of an earlier page,
     *   to follow the log. Cannot be combined with 'cursor'.
     * - `auth-id` (string, optional) typetext `<string>`
     *   Only requests whose user or API token contains this text, ignoring case, so a user
     *   also matches its own API tokens.
     * - `auth-id-exact` (boolean, optional) typetext `<boolean>`
     *   Whether 'auth-id' only matches itself as a whole, so a user does not match its API
     *   tokens, and '-' matches requests without any.
     * - `client` (string, optional) format `ip`; typetext `<string>`
     *   Only requests from this client address.
     * - `cursor` (string, optional) pattern `[A-Za-z0-9._-]+`
     *   Continue with the requests logged before this position, the 'next-cursor' of the
     *   previous page.
     * - `limit` (integer, optional) default `500`; typetext `<integer> (1 - 1000)`; minimum 1; maximum 1000
     *   The maximum number of requests to return.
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
     * - `until` (integer, optional) typetext `<integer> (0 - 253402300799)`; minimum 0; maximum 253402300799
     *   Only requests logged at or before this UNIX epoch.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `object`
     * - properties:
     *   - `complete` (boolean, required)
     *     Whether this page and the ones before it covered the whole log, without any gap.
     *     With 'after', whether this page holds all requests logged since.
     *   - `dated-copies` (array, optional)
     *     Rotated copies named by date, as logrotate's 'dateext' names them, which are not
     *     read but can hold older requests. Only on the last page.
     *     - type: `array`
     *       Rotated copies named by date, as logrotate's 'dateext' names them, which are not
     *       read but can hold older requests. Only on the last page.
     *     - items:
     *       - type: `string`
     *   - `entries` (array, required)
     *     The matching requests, from the end of the log and its newest rotated copy on, in
     *     reverse order of logging. Their times need not decrease strictly, as requests can
     *     get logged late and rotated copies can overlap.
     *     - type: `array`
     *       The matching requests, from the end of the log and its newest rotated copy on,
     *       in reverse order of logging. Their times need not decrease strictly, as requests
     *       can get logged late and rotated copies can overlap.
     *     - items:
     *       - type: `object`
     *       - properties:
     *         - `auth-id` (string, optional)
     *           The authenticated user or API token.
     *         - `client` (string, optional) format `ip`
     *           The client address.
     *         - `http-version` (string, optional)
     *           The HTTP version, omitted if the request was not read or its attribution is
     *           ambiguous.
     *         - `method` (string, optional)
     *           The HTTP method, with special characters escaped as \xHH since pve-http-server
     *           6.0.6. Omitted if the request was not read or its attribution is ambiguous.
     *         - `request-line` (string, optional)
     *           The raw request region of the log line, if it contains more than method, URI and
     *           HTTP version, like text around the request before pve-http-server 6.0.6, or another
     *           record after a cut line. Only returned to root@pam, as it includes query parameter
     *           values.
     *         - `size` (integer, optional)
     *           The size of the response body in bytes, omitted when not logged or when the outcome
     *           is ambiguous.
     *         - `status` (integer, optional)
     *           The HTTP status code, omitted when the log line leaves the outcome ambiguous.
     *         - `time` (integer, required)
     *           When the request was logged, as UNIX epoch.
     *         - `uri` (string, optional)
     *           The request target as logged, normally percent-encoded, as sent by the client before
     *           pve-http-server 6.0.6. Omitted if the request was not read or its attribution is
     *           ambiguous.
     *         - `utc-offset` (integer, required)
     *           The offset of the node's local time to UTC, in seconds.
     *   - `gaps` (array, required)
     *     The parts of the log this page skipped, as they could not be read.
     *     - type: `array`
     *       The parts of the log this page skipped, as they could not be read.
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
     *   - `head-cursor` (string, optional)
     *     Where the log ended when this page started, to get the requests logged since with
     *     'after'. Missing on pages continuing at a cursor, and if the log has no complete
     *     line yet or ends in an unfinished overlong one.
     *   - `invalid-lines` (integer, required)
     *     The number of lines this page looked at that failed to parse.
     *   - `next-cursor` (string, optional)
     *     Where the next page continues, missing if no older requests are left to look at.
     *   - `searched-back-to` (integer, optional)
     *     The time of the oldest request this page looked at, matching or not, as UNIX epoch.
     *     Requests are not strictly ordered in the log, so older ones can still follow.
     */
    public function get(array $params = []): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional(), $params);
    }

}
