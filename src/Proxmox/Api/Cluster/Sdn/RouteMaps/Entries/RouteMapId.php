<?php

namespace Proxmox\Api\Cluster\Sdn\RouteMaps\Entries;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Cluster\Sdn\RouteMaps\Entries\RouteMapId\Entry;

/**
 * Class RouteMapId
 * @package Proxmox\Api\Cluster\Sdn\RouteMaps\Entries
 */
class RouteMapId extends PVEPathClassBase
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
     * Open `/cluster/sdn/route-maps/entries/{route-map-id}/entry`.
     *
     * Path `/cluster/sdn/route-maps/entries/{route-map-id}/entry`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/route-maps/entries/{route-map-id}/entry
     * @return Entry
     */
    public function entry(): Entry
    {
        return new Entry($this->getPve(), $this->getPathAdditional());
    }

    /**
     * List all entries for a given Route Map
     *
     * HTTP GET `/cluster/sdn/route-maps/entries/{route-map-id}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/route-maps/entries/{route-map-id}
     * Permissions:
     * Check: `["perm", "/sdn/route-maps/{route-map-id}", ["SDN.Audit", "SDN.Allocate"], "any", 1]`
     * API tokens allowed: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `pending` (boolean, optional) typetext `<boolean>`
     *   Display pending config.
     * - `running` (boolean, optional) typetext `<boolean>`
     *   Display running config.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `array`
     * - items:
     *   - type: `object`
     *   - properties:
     *     - `action` (string, required) enum `permit`, `deny`
     *       Matching policy of a route map entry.
     *     - `call` (string, optional) format `pve-sdn-route-map-id`
     *       The SDN route map identifier
     *     - `digest` (string, optional)
     *       Prevent changes if current configuration file has a different digest. This can be
     *       used to prevent concurrent modifications.
     *     - `exit-action` (string, optional)
     *     - `match` (array, optional)
     *       - type: `array`
     *       - items:
     *         - type: `string`
     *     - `order` (integer, required) minimum 0; maximum 65535
     *       The index of this route map entry
     *     - `route-map-id` (string, required) format `pve-sdn-route-map-id`
     *       The SDN route map identifier
     *     - `set` (array, optional)
     *       - type: `array`
     *       - items:
     *         - type: `string`
     */
    public function get(array $params = []): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional(), $params);
    }

}
