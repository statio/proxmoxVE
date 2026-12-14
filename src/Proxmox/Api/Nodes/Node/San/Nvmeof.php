<?php

namespace Proxmox\Api\Nodes\Node\San;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Nodes\Node\San\Nvmeof\Status;
use Proxmox\Api\Nodes\Node\San\Nvmeof\Controller;

/**
 * Class Nvmeof
 * @package Proxmox\Api\Nodes\Node\San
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
     * Report the NVMe host identity and nvme-cli availability.
     *
     * Path `/nodes/{node}/san/nvmeof/status`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/san/nvmeof/status
     * @return Status
     */
    public function status(): Status
    {
        return new Status($this->getPve(), $this->getPathAdditional());
    }

    /**
     * List connected NVMe over Fabrics controllers and their states.
     *
     * Path `/nodes/{node}/san/nvmeof/controller`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/san/nvmeof/controller
     * @return Controller
     */
    public function controller(): Controller
    {
        return new Controller($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Node NVMe over Fabrics index.
     *
     * HTTP GET `/nodes/{node}/san/nvmeof`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/san/nvmeof
     * Permissions:
     * User: `all`
     * API tokens allowed: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `array`
     * - items:
     *   - type: `object`
     *   - properties:
     *     - `name` (string, required)
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

}
