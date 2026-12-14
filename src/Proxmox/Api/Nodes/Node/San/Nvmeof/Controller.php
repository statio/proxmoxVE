<?php

namespace Proxmox\Api\Nodes\Node\San\Nvmeof;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Nodes\Node\San\Nvmeof\Controller\ControllerId;

/**
 * Class Controller
 * @package Proxmox\Api\Nodes\Node\San\Nvmeof
 */
class Controller extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'controller/');
    }

    /**
     * Disconnect one fabrics controller. Refuse when a namespace in use has no other usable path. A storage still listing the portal reconnects it on activation.
     *
     * Path `/nodes/{node}/san/nvmeof/controller/{controller}`
     *
     * @param string $controller Path parameter `{controller}`.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/san/nvmeof/controller/{controller}
     * @return ControllerId
     */
    public function controller(string $controller): ControllerId
    {
        return new ControllerId($this->getPve(), $this->getPathAdditional() . $controller . '/');
    }

    /**
     * List connected NVMe over Fabrics controllers and their states.
     *
     * HTTP GET `/nodes/{node}/san/nvmeof/controller`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/san/nvmeof/controller
     * Permissions:
     * Check: `["or", ["perm", "/nodes/{node}", ["Sys.Audit"]], ["perm", "/storage", ["Datastore.Allocate"]]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `array`
     * - items:
     *   - type: `object`
     *   - properties:
     *     - `controller` (string, required) pattern `nvme[0-9]+`
     *       The fabrics controller name, for example nvme3.
     *     - `namespaces` (integer, required)
     *       The number of namespaces of the subsystem, counted by the devices that native NVMe
     *       multipath creates for them.
     *     - `portal` (string, required)
     *       The controller address and port, if applicable.
     *     - `state` (string, required)
     *       The controller state, such as live or connecting.
     *     - `subsysnqn` (string, required)
     *       The subsystem NQN.
     *     - `transport` (string, required)
     *       The controller transport.
     *     - `used-by-storage` (string, optional)
     *       An NVMe over Fabrics storage using the subsystem.
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

}
