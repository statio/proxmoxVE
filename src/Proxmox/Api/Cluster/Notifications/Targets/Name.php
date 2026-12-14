<?php

namespace Proxmox\Api\Cluster\Notifications\Targets;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Cluster\Notifications\Targets\Name\Test;

/**
 * Class Name
 * @package Proxmox\Api\Cluster\Notifications\Targets
 */
class Name extends PVEPathClassBase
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
     * Send a test notification to a provided target.
     *
     * Path `/cluster/notifications/targets/{name}/test`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/notifications/targets/{name}/test
     * @return Test
     */
    public function test(): Test
    {
        return new Test($this->getPve(), $this->getPathAdditional());
    }

}
