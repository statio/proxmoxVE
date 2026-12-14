<?php

namespace Proxmox\Api\Cluster\Sdn\RouteMaps\Entries\RouteMapId;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Cluster\Sdn\RouteMaps\Entries\RouteMapId\Entry\Order;

/**
 * Class Entry
 * @package Proxmox\Api\Cluster\Sdn\RouteMaps\Entries\RouteMapId
 */
class Entry extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'entry/');
    }

    /**
     * Delete Route Map Entry
     *
     * Path `/cluster/sdn/route-maps/entries/{route-map-id}/entry/{order}`
     *
     * @param string $order Path parameter `{order}`.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/route-maps/entries/{route-map-id}/entry/{order}
     * @return Order
     */
    public function order(string $order): Order
    {
        return new Order($this->getPve(), $this->getPathAdditional() . $order . '/');
    }

}
