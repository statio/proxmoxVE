<?php

namespace Proxmox\Api\Cluster\Sdn;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Cluster\Sdn\RouteMaps\Entries;

/**
 * Class RouteMaps
 * @package Proxmox\Api\Cluster\Sdn
 */
class RouteMaps extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'route-maps/');
    }

    /**
     * Lists all route map entries.
     *
     * Path `/cluster/sdn/route-maps/entries`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/route-maps/entries
     * @return Entries
     */
    public function entries(): Entries
    {
        return new Entries($this->getPve(), $this->getPathAdditional());
    }

    /**
     * List Route Maps
     *
     * HTTP GET `/cluster/sdn/route-maps`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/route-maps
     * Permissions:
     * Only returns route maps where you have 'SDN.Audit' or 'SDN.Allocate' permissions.
     * User: `all`
     * API tokens allowed: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `running` (boolean, optional) typetext `<boolean>`
     *   Display running config.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `array`
     * - items:
     *   - type: `object`
     *   - properties:
     *     - `id` (string, required) format `pve-sdn-route-map-id`
     *       The SDN route map identifier
     */
    public function get(array $params = []): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional(), $params);
    }

}
