<?php

namespace Proxmox\Api\Nodes\Node;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Maintenance
 * @package Proxmox\Api\Nodes\Node
 */
class Maintenance extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'maintenance/');
    }

    /**
     * Enable or disable maintenance mode for the node. Currently, this only requests the HA node maintenance mode.
     *
     * HTTP PUT `/nodes/{node}/maintenance`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/maintenance
     * Permissions:
     * Check: `["perm", "/", ["Sys.Modify"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `maintenance-mode` (string, required) enum `enable`, `disable`
     *   Specifies whether the maintenance mode for the specified node should be enabled or
     *   disabled.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function put(array $params = []): ?array
    {
        return $this->getPve()->getApi()->put($this->getPathAdditional(), $params);
    }

}
