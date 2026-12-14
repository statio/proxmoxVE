<?php
/*
 * @copyright 2021 Daniel Engelschalk <hello@mrkampf.com>
 */

namespace Proxmox\Api\Nodes\Node\Lxc\VmId;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Migrate
 * @package Proxmox\Api\Nodes\Node\Lxc\VmId
 */
class Migrate extends PVEPathClassBase
{
    /**
     * Init constructor.
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'migrate/');
    }

    /**
     * Migrate the container to another node. Creates a new migration task.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/lxc/{vmid}/migrate
     * @param array $params
     * @return array|null
     */
    public function post(array $params = []): ?array
    {
        return $this->getPve()->getApi()->post($this->getPathAdditional(), $params);
    }

    /**
     * Get preconditions for migration.
     *
     * HTTP GET `/nodes/{node}/lxc/{vmid}/migrate`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/lxc/{vmid}/migrate
     * Permissions:
     * Check: `["perm", "/vms/{vmid}", ["VM.Migrate"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `target` (string, optional) format `pve-node`; typetext `<string>`
     *   Target node.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `object`
     * - properties:
     *   - `allowed-nodes` (array, optional)
     *     List of nodes allowed for migration.
     *     - type: `array`
     *       List of nodes allowed for migration.
     *     - items:
     *       - type: `string`
     *         An allowed node
     *   - `dependent-ha-resources` (array, optional)
     *     HA resources, which will be migrated to the same target node as the VM, because
     *     these are in positive affinity with the VM.
     *     - type: `array`
     *       HA resources, which will be migrated to the same target node as the VM, because
     *       these are in positive affinity with the VM.
     *     - items:
     *       - type: `string`
     *         The '<ty>:<id>' resource IDs of a HA resource with a positive affinity rule to
     *         this CT.
     *   - `not-allowed-nodes` (object, optional)
     *     Not allowed nodes, keyed by node name, with the reasons.
     *   - `running` (boolean, required)
     *     Determines if the container is running.
     */
    public function get(array $params = []): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional(), $params);
    }

}
