<?php

namespace Proxmox\Api\Cluster\Multipath\Wwid;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class WwidId
 * @package Proxmox\Api\Cluster\Multipath\Wwid
 */
class WwidId extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional);
    }

    /**
     * Remove an explicit multipath entry without changing node allow-lists.
     *
     * HTTP DELETE `/cluster/multipath/wwid/{wwid}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/multipath/wwid/{wwid}
     * Permissions:
     * Check: `["perm", "/", ["Sys.Modify"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `digest` (string, optional) typetext `<string>`
     *   Prevent changes if current configuration file has a different digest. This can be
     *   used to prevent concurrent modifications.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function delete(array $params = []): ?array
    {
        return $this->getPve()->getApi()->delete($this->getPathAdditional(), $params);
    }

    /**
     * Read the explicit multipath entry of a WWID, with the digest of the configuration it was read from.
     *
     * HTTP GET `/cluster/multipath/wwid/{wwid}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/multipath/wwid/{wwid}
     * Permissions:
     * Check: `["perm", "/", ["Sys.Audit"]]`
     * API tokens allowed: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `object`
     * - properties:
     *   - `alias` (string, optional) pattern `[a-zA-Z0-9][a-zA-Z0-9._-]*`
     *     The name of the multipath map.
     *   - `digest` (string, optional)
     *     Prevent changes if current configuration file has a different digest. This can be
     *     used to prevent concurrent modifications.
     *   - `no-path-retry` (string, optional) pattern `(?:queue|fail|[0-9]+)`
     *     The action or number of retries when all paths are down.
     *   - `nodes` (string, optional) format `pve-node-list`
     *     The nodes that should assemble the map, or all nodes when unset.
     *   - `paths-expected` (integer, optional) minimum 1
     *     The number of paths each node should have to the LUN. A node with fewer paths
     *     reports the LUN as degraded.
     *   - `wwid` (string, required)
     *     The LUN WWID.
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

    /**
     * Update the alias, node restriction, and per-LUN settings of an explicit multipath entry.
     *
     * HTTP PUT `/cluster/multipath/wwid/{wwid}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/multipath/wwid/{wwid}
     * Permissions:
     * Check: `["perm", "/", ["Sys.Modify"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `alias` (string, optional) pattern `[a-zA-Z0-9][a-zA-Z0-9._-]*`
     *   The name of the multipath map.
     * - `delete` (string, optional) format `pve-configid-list`; typetext `<string>`
     *   Comma-separated list of settings to unset.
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
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function put(array $params = []): ?array
    {
        return $this->getPve()->getApi()->put($this->getPathAdditional(), $params);
    }

}
