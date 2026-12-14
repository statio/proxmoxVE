<?php

namespace Proxmox\Api\Cluster\Multipath;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Cluster\Multipath\Wwid\WwidId;

/**
 * Class Wwid
 * @package Proxmox\Api\Cluster\Multipath
 */
class Wwid extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'wwid/');
    }

    /**
     * Remove an explicit multipath entry without changing node allow-lists.
     *
     * Path `/cluster/multipath/wwid/{wwid}`
     *
     * @param string $wwid Path parameter `{wwid}`.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/multipath/wwid/{wwid}
     * @return WwidId
     */
    public function wwid(string $wwid): WwidId
    {
        return new WwidId($this->getPve(), $this->getPathAdditional() . $wwid . '/');
    }

    /**
     * List the explicit multipath entries with their alias and per-LUN settings.
     *
     * HTTP GET `/cluster/multipath/wwid`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/multipath/wwid
     * Permissions:
     * Check: `["perm", "/", ["Sys.Audit"]]`
     * API tokens allowed: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `array`
     * - items:
     *   - type: `object`
     *   - properties:
     *     - `alias` (string, optional) pattern `[a-zA-Z0-9][a-zA-Z0-9._-]*`
     *       The name of the multipath map.
     *     - `no-path-retry` (string, optional) pattern `(?:queue|fail|[0-9]+)`
     *       The action or number of retries when all paths are down.
     *     - `nodes` (string, optional) format `pve-node-list`
     *       The nodes that should assemble the map, or all nodes when unset.
     *     - `paths-expected` (integer, optional) minimum 1
     *       The number of paths each node should have to the LUN. A node with fewer paths
     *       reports the LUN as degraded.
     *     - `wwid` (string, required)
     *       The LUN WWID.
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

    /**
     * Add an explicit multipath entry for a LUN, with an optional alias, node restriction, and per-LUN settings. For a LUN of an iSCSI storage with multipath enabled, an entry is only needed to set an alias or per-LUN settings. The entry keeps the LUN managed even if the storage's 'managed-multipath' option is disabled.
     *
     * HTTP POST `/cluster/multipath/wwid`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/multipath/wwid
     * Permissions:
     * Check: `["perm", "/", ["Sys.Modify"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `alias` (string, optional) pattern `[a-zA-Z0-9][a-zA-Z0-9._-]*`
     *   The name of the multipath map.
     * - `digest` (string, optional) typetext `<string>`
     *   Prevent changes if current configuration file has a different digest. This can be
     *   used to prevent concurrent modifications.
     * - `no-path-retry` (string, optional) pattern `(?:queue|fail|[0-9]+)`
     *   The action or number of retries when all paths are down.
     * - `nodes` (string, optional) format `pve-node-list`; typetext `<string>`
     *   The nodes that should assemble the map, or all nodes when unset.
     * - `paths-expected` (integer, optional) typetext `<integer> (1 - N)`; minimum 1
     *   The number of paths each node should have to the LUN. A node with fewer paths
     *   reports the LUN as degraded.
     * - `wwid` (string, required) pattern `(?!-|[0-9]+:-?[0-9])[a-zA-Z0-9._:-]+`
     *   The WWID of the LUN to manage via multipath.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function post(array $params = []): ?array
    {
        return $this->getPve()->getApi()->post($this->getPathAdditional(), $params);
    }

}
