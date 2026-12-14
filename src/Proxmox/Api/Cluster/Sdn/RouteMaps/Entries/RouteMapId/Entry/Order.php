<?php

namespace Proxmox\Api\Cluster\Sdn\RouteMaps\Entries\RouteMapId\Entry;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Order
 * @package Proxmox\Api\Cluster\Sdn\RouteMaps\Entries\RouteMapId\Entry
 */
class Order extends PVEPathClassBase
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
     * Delete Route Map Entry
     *
     * HTTP DELETE `/cluster/sdn/route-maps/entries/{route-map-id}/entry/{order}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/route-maps/entries/{route-map-id}/entry/{order}
     * Permissions:
     * Check: `["perm", "/sdn/route-maps/{route-map-id}", ["SDN.Allocate"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `lock-token` (string, optional) typetext `<string>`
     *   the token for unlocking the global SDN configuration
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function delete(array $params = []): ?array
    {
        return $this->getPve()->getApi()->delete($this->getPathAdditional(), $params);
    }

    /**
     * Get Route Map Entry
     *
     * HTTP GET `/cluster/sdn/route-maps/entries/{route-map-id}/entry/{order}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/route-maps/entries/{route-map-id}/entry/{order}
     * Permissions:
     * Check: `["perm", "/sdn/route-maps/{route-map-id}", ["SDN.Audit", "SDN.Allocate"], "any", 1]`
     * API tokens allowed: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `object`
     * - properties:
     *   - `action` (string, required) enum `permit`, `deny`
     *     Matching policy of a route map entry.
     *   - `call` (string, optional) format `pve-sdn-route-map-id`
     *     The SDN route map identifier
     *   - `digest` (string, optional)
     *     Prevent changes if current configuration file has a different digest. This can be
     *     used to prevent concurrent modifications.
     *   - `exit-action` (string, optional)
     *   - `match` (array, optional)
     *     - type: `array`
     *     - items:
     *       - type: `string`
     *   - `order` (integer, required) minimum 0; maximum 65535
     *     The index of this route map entry
     *   - `route-map-id` (string, required) format `pve-sdn-route-map-id`
     *     The SDN route map identifier
     *   - `set` (array, optional)
     *     - type: `array`
     *     - items:
     *       - type: `string`
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

    /**
     * Update Route Map Entry
     *
     * HTTP PUT `/cluster/sdn/route-maps/entries/{route-map-id}/entry/{order}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/route-maps/entries/{route-map-id}/entry/{order}
     * Permissions:
     * Check: `["perm", "/sdn/route-maps/{route-map-id}", ["SDN.Allocate"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `action` (string, optional) enum `permit`, `deny`
     *   Matching policy of a route map entry.
     * - `call` (string, optional) format `pve-sdn-route-map-id`; typetext `<string>`
     *   The SDN route map identifier
     * - `delete` (array, optional) typetext `<array>`
     * - `digest` (string, optional) typetext `<string>`
     *   Prevent changes if current configuration file has a different digest. This can be
     *   used to prevent concurrent modifications.
     * - `exit-action` (string, optional) typetext `key=<on-match-goto|on-match-next|continue> [,value=<integer>]`
     * - `lock-token` (string, optional) typetext `<string>`
     *   the token for unlocking the global SDN configuration
     * - `match` (array, optional) typetext `<array>`
     * - `set` (array, optional) typetext `<array>`
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function put(array $params = []): ?array
    {
        return $this->getPve()->getApi()->put($this->getPathAdditional(), $params);
    }

}
