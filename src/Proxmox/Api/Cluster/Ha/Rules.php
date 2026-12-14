<?php

namespace Proxmox\Api\Cluster\Ha;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Cluster\Ha\Rules\Rule;

/**
 * Class Rules
 * @package Proxmox\Api\Cluster\Ha
 */
class Rules extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'rules/');
    }

    /**
     * Delete HA rule.
     *
     * Path `/cluster/ha/rules/{rule}`
     *
     * @param string $rule Path parameter `{rule}`.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/ha/rules/{rule}
     * @return Rule
     */
    public function rule(string $rule): Rule
    {
        return new Rule($this->getPve(), $this->getPathAdditional() . $rule . '/');
    }

    /**
     * Get HA rules.
     *
     * HTTP GET `/cluster/ha/rules`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/ha/rules
     * Permissions:
     * Check: `["perm", "/", ["Sys.Audit"]]`
     * API tokens allowed: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `resource` (string, optional) typetext `<string>`
     *   Limit the returned list to rules affecting the specified resource.
     * - `type` (string, optional) enum `node-affinity`, `resource-affinity`
     *   Limit the returned list to the specified rule type.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `array`
     * - items:
     *   - type: `object`
     *   - properties:
     *     - `rule` (string, required)
     */
    public function get(array $params = []): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional(), $params);
    }

    /**
     * Create HA rule.
     *
     * HTTP POST `/cluster/ha/rules`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/ha/rules
     * Permissions:
     * Check: `["perm", "/", ["Sys.Console"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * Parameter set `allOf[0]`:
     * - `rule` (string, required) format `pve-configid`; typetext `<string>`
     *   HA rule identifier.
     * Parameter set `allOf[1] / node-affinity`:
     * - `affinity` (string, optional) default `"positive"`; enum `positive`, `negative`
     *   Describes whether the HA resources are supposed to be placed on the given nodes
     *   ('positive'), or are supposed to be placed on any but the given nodes ('negative').
     * - `comment` (string, optional) typetext `<string>`
     *   HA rule description.
     * - `disable` (boolean, optional) typetext `<boolean>`
     *   Whether the HA rule is disabled.
     * - `nodes` (string, required) format `pve-ha-node-list`; typetext `<node>[:<pri>]{,<node>[:<pri>]}*`
     *   List of cluster node names with optional priority.
     * - `resources` (string, required) format `pve-ha-resource-id-list`; typetext `<type>:<name>{,<type>:<name>}*`
     *   List of HA resource IDs. This consists of a list of resource types followed by a
     *   resource specific name separated with a colon (example: vm:100,ct:101).
     * - `strict` (boolean, optional) default `0`; typetext `<boolean>`
     *   Describes whether the node affinity rule is strict or non-strict.
     * Parameter set `allOf[1] / resource-affinity`:
     * - `affinity` (string, required) enum `positive`, `negative`
     *   Describes whether the HA resources are supposed to be kept on the same node
     *   ('positive'), or are supposed to be kept on separate nodes ('negative').
     * - `comment` (string, optional) typetext `<string>`
     *   HA rule description.
     * - `disable` (boolean, optional) typetext `<boolean>`
     *   Whether the HA rule is disabled.
     * - `resources` (string, required) format `pve-ha-resource-id-list`; typetext `<type>:<name>{,<type>:<name>}*`
     *   List of HA resource IDs. This consists of a list of resource types followed by a
     *   resource specific name separated with a colon (example: vm:100,ct:101).
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function post(array $params = []): ?array
    {
        return $this->getPve()->getApi()->post($this->getPathAdditional(), $params);
    }

}
