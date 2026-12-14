<?php
/*
 * @copyright 2021 Daniel Engelschalk <hello@mrkampf.com>
 */

namespace Proxmox\Api\Cluster\Ha;

use Proxmox\Api\Cluster\Ha\Status\Current;
use Proxmox\Api\Cluster\Ha\Status\ManagerStatus;
use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Cluster\Ha\Status\DisarmHa;
use Proxmox\Api\Cluster\Ha\Status\ArmHa;

/**
 * Class Status
 * @package Proxmox\Api\Cluster\Ha
 */
class Status extends PVEPathClassBase
{
    /**
     * Status constructor.
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'status/');
    }

    /**
     * Get full HA manger status, including LRM status.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/ha/status/manager_status
     * @return Current
     */
    public function current(): Current
    {
        return new Current($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Get full HA manger status, including LRM status.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/ha/status/manager_status
     * @return ManagerStatus
     */
    public function managerStatus(): ManagerStatus
    {
        return new ManagerStatus($this->getPve(), $this->getPathAdditional());
    }

    /**
     * List HA resources.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/ha/status
     * @param array $params
     * @return array|null
     */
    public function get(array $params = []): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional(), $params);
    }


    /**
     * Request disarming the HA stack, releasing all watchdogs cluster-wide.
     *
     * Path `/cluster/ha/status/disarm-ha`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/ha/status/disarm-ha
     * @return DisarmHa
     */
    public function disarmHa(): DisarmHa
    {
        return new DisarmHa($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Request re-arming the HA stack after it was disarmed.
     *
     * Path `/cluster/ha/status/arm-ha`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/ha/status/arm-ha
     * @return ArmHa
     */
    public function armHa(): ArmHa
    {
        return new ArmHa($this->getPve(), $this->getPathAdditional());
    }

}