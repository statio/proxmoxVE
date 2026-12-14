<?php

namespace Proxmox\Api\Cluster\Sdn\RouteMaps;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Cluster\Sdn\RouteMaps\Entries\RouteMapId;

/**
 * Class Entries
 * @package Proxmox\Api\Cluster\Sdn\RouteMaps
 */
class Entries extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'entries/');
    }

    /**
     * List all entries for a given Route Map
     *
     * Path `/cluster/sdn/route-maps/entries/{route-map-id}`
     *
     * @param string $routeMapId Path parameter `{route-map-id}`.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/route-maps/entries/{route-map-id}
     * @return RouteMapId
     */
    public function routeMapId(string $routeMapId): RouteMapId
    {
        return new RouteMapId($this->getPve(), $this->getPathAdditional() . $routeMapId . '/');
    }

    /**
     * Lists all route map entries.
     *
     * HTTP GET `/cluster/sdn/route-maps/entries`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/route-maps/entries
     * Permissions:
     * Only returns route map entries where you have 'SDN.Audit' or 'SDN.Allocate' permissions.
     * User: `all`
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

    /**
     * Create Route Map entry
     *
     * HTTP POST `/cluster/sdn/route-maps/entries`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/route-maps/entries
     * Permissions:
     * Check: `["perm", "/sdn/route-maps", ["SDN.Allocate"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `action` (string, required) enum `permit`, `deny`
     *   Matching policy of a route map entry.
     * - `call` (string, optional) format `pve-sdn-route-map-id`; typetext `<string>`
     *   The SDN route map identifier
     * - `digest` (string, optional) typetext `<string>`
     *   Prevent changes if current configuration file has a different digest. This can be
     *   used to prevent concurrent modifications.
     * - `exit-action` (string, optional) typetext `key=<on-match-goto|on-match-next|continue> [,value=<integer>]`
     * - `lock-token` (string, optional) typetext `<string>`
     *   the token for unlocking the global SDN configuration
     * - `match` (array, optional) typetext `<array>`
     * - `order` (integer, required) typetext `<integer> (0 - 65535)`; minimum 0; maximum 65535
     *   The index of this route map entry
     * - `route-map-id` (string, required) format `pve-sdn-route-map-id`; typetext `<string>`
     *   The SDN route map identifier
     * - `set` (array, optional) typetext `<array>`
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function post(array $params = []): ?array
    {
        return $this->getPve()->getApi()->post($this->getPathAdditional(), $params);
    }

}
