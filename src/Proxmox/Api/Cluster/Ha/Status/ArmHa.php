<?php

namespace Proxmox\Api\Cluster\Ha\Status;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class ArmHa
 * @package Proxmox\Api\Cluster\Ha\Status
 */
class ArmHa extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'arm-ha/');
    }

    /**
     * Request re-arming the HA stack after it was disarmed.
     *
     * HTTP POST `/cluster/ha/status/arm-ha`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/ha/status/arm-ha
     * Permissions:
     * Check: `["perm", "/", ["Sys.Console"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function post(): ?array
    {
        return $this->getPve()->getApi()->post($this->getPathAdditional());
    }

}
