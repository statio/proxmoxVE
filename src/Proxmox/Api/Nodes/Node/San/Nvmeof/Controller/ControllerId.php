<?php

namespace Proxmox\Api\Nodes\Node\San\Nvmeof\Controller;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class ControllerId
 * @package Proxmox\Api\Nodes\Node\San\Nvmeof\Controller
 */
class ControllerId extends PVEPathClassBase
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
     * Disconnect one fabrics controller. Refuse when a namespace in use has no other usable path. A storage still listing the portal reconnects it on activation.
     *
     * HTTP DELETE `/nodes/{node}/san/nvmeof/controller/{controller}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/san/nvmeof/controller/{controller}
     * Permissions:
     * Check: `["perm", "/", ["Sys.Modify"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `portal` (string, optional) typetext `<string>`
     *   Refuse unless the controller still has this portal.
     * - `subsysnqn` (string, optional) typetext `<string>`
     *   Refuse unless the controller still has this subsystem NQN.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `string`
     * The task identifier.
     */
    public function delete(array $params = []): ?array
    {
        return $this->getPve()->getApi()->delete($this->getPathAdditional(), $params);
    }

}
