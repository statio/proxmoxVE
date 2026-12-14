<?php

namespace Proxmox\Api\Nodes\Node\San;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Nodes\Node\San\Iscsi\Status;
use Proxmox\Api\Nodes\Node\San\Iscsi\Target;

/**
 * Class Iscsi
 * @package Proxmox\Api\Nodes\Node\San
 */
class Iscsi extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'iscsi/');
    }

    /**
     * Report the iSCSI initiator identity and availability.
     *
     * Path `/nodes/{node}/san/iscsi/status`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/san/iscsi/status
     * @return Status
     */
    public function status(): Status
    {
        return new Status($this->getPve(), $this->getPathAdditional());
    }

    /**
     * List iSCSI targets and their sessions and devices.
     *
     * Path `/nodes/{node}/san/iscsi/target`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/san/iscsi/target
     * @return Target
     */
    public function target(): Target
    {
        return new Target($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Node iSCSI index.
     *
     * HTTP GET `/nodes/{node}/san/iscsi`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/san/iscsi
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
