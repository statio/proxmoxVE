<?php

namespace Proxmox\Api\Cluster\Ha\Rules;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Rule
 * @package Proxmox\Api\Cluster\Ha\Rules
 */
class Rule extends PVEPathClassBase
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
     * Delete HA rule.
     *
     * HTTP DELETE `/cluster/ha/rules/{rule}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/ha/rules/{rule}
     * Permissions:
     * Check: `["perm", "/", ["Sys.Console"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function delete(): ?array
    {
        return $this->getPve()->getApi()->delete($this->getPathAdditional());
    }

    /**
     * Read HA rule.
     *
     * HTTP GET `/cluster/ha/rules/{rule}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/ha/rules/{rule}
     * Permissions:
     * Check: `["perm", "/", ["Sys.Audit"]]`
     * API tokens allowed: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `object`
     * - properties:
     *   - `rule` (string, required) format `pve-configid`
     *     HA rule identifier.
     *   - `type` (string, required) enum `node-affinity`, `resource-affinity`
     *     HA rule type.
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

    /**
     * Update HA rule.
     *
     * HTTP PUT `/cluster/ha/rules/{rule}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/ha/rules/{rule}
     * Permissions:
     * Check: `["perm", "/", ["Sys.Console"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * Parameter set `allOf[0]`:
     * - `delete` (string, optional) format `pve-configid-list`; typetext `<string>`
     *   A list of settings you want to delete.
     * - `digest` (string, optional) typetext `<string>`
     *   Prevent changes if current configuration file has a different digest. This can be
     *   used to prevent concurrent modifications.
     * Parameter set `allOf[2] / node-affinity`:
     * - `affinity` (string, optional) default `"positive"`; enum `positive`, `negative`
     *   Describes whether the HA resources are supposed to be placed on the given nodes
     *   ('positive'), or are supposed to be placed on any but the given nodes ('negative').
     * - `comment` (string, optional) typetext `<string>`
     *   HA rule description.
     * - `disable` (boolean, optional) typetext `<boolean>`
     *   Whether the HA rule is disabled.
     * - `nodes` (string, optional) format `pve-ha-node-list`; typetext `<node>[:<pri>]{,<node>[:<pri>]}*`
     *   List of cluster node names with optional priority.
     * - `resources` (string, optional) format `pve-ha-resource-id-list`; typetext `<type>:<name>{,<type>:<name>}*`
     *   List of HA resource IDs. This consists of a list of resource types followed by a
     *   resource specific name separated with a colon (example: vm:100,ct:101).
     * - `strict` (boolean, optional) default `0`; typetext `<boolean>`
     *   Describes whether the node affinity rule is strict or non-strict.
     * Parameter set `allOf[2] / resource-affinity`:
     * - `affinity` (string, optional) enum `positive`, `negative`
     *   Describes whether the HA resources are supposed to be kept on the same node
     *   ('positive'), or are supposed to be kept on separate nodes ('negative').
     * - `comment` (string, optional) typetext `<string>`
     *   HA rule description.
     * - `disable` (boolean, optional) typetext `<boolean>`
     *   Whether the HA rule is disabled.
     * - `resources` (string, optional) format `pve-ha-resource-id-list`; typetext `<type>:<name>{,<type>:<name>}*`
     *   List of HA resource IDs. This consists of a list of resource types followed by a
     *   resource specific name separated with a colon (example: vm:100,ct:101).
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function put(array $params = []): ?array
    {
        return $this->getPve()->getApi()->put($this->getPathAdditional(), $params);
    }

}
