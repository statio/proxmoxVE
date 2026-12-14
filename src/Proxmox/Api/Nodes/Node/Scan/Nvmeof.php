<?php

namespace Proxmox\Api\Nodes\Node\Scan;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Nvmeof
 * @package Proxmox\Api\Nodes\Node\Scan
 */
class Nvmeof extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'nvmeof/');
    }

    /**
     * List the NVMe over TCP subsystems offered to this node by a discovery controller.
     *
     * HTTP GET `/nodes/{node}/scan/nvmeof`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/scan/nvmeof
     * Permissions:
     * Check: `["perm", "/storage", ["Datastore.Allocate"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `portal` (string, required) format `pve-storage-nvme-portal`; typetext `<string>`
     *   IPv4 or bracketed IPv6 discovery address with an optional port. Without a port, try
     *   8009 then 4420.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `array`
     * - items:
     *   - type: `object`
     *   - properties:
     *     - `portals` (string, required)
     *       The discovered TCP portals, comma separated.
     *     - `subsysnqn` (string, required)
     *       The subsystem NQN.
     */
    public function get(array $params = []): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional(), $params);
    }

}
