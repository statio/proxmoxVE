<?php

namespace Proxmox\Api\Cluster\Sdn;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Cluster\Sdn\PrefixLists\Id;

/**
 * Class PrefixLists
 * @package Proxmox\Api\Cluster\Sdn
 */
class PrefixLists extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'prefix-lists/');
    }

    /**
     * Delete Prefix List
     *
     * Path `/cluster/sdn/prefix-lists/{id}`
     *
     * @param string $id Path parameter `{id}`.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/prefix-lists/{id}
     * @return Id
     */
    public function id(string $id): Id
    {
        return new Id($this->getPve(), $this->getPathAdditional() . $id . '/');
    }

    /**
     * List Prefix Lists
     *
     * HTTP GET `/cluster/sdn/prefix-lists`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/prefix-lists
     * Permissions:
     * Only returns prefix list entries where you have 'SDN.Audit' or 'SDN.Allocate'
     * permissions.
     * User: `all`
     * API tokens allowed: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `pending` (boolean, optional) typetext `<boolean>`
     *   Display pending config.
     * - `running` (boolean, optional) typetext `<boolean>`
     *   Display running config.
     * - `verbose` (boolean, optional) typetext `<boolean>`
     *   If 0, only returns id - otherwise returns all properties.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `array`
     * - items:
     *   - type: `object`
     */
    public function get(array $params = []): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional(), $params);
    }

    /**
     * Create Prefix List
     *
     * HTTP POST `/cluster/sdn/prefix-lists`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/prefix-lists
     * Permissions:
     * Check: `["perm", "/sdn/prefix-lists", ["SDN.Allocate"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `digest` (string, optional) typetext `<string>`
     *   Prevent changes if current configuration file has a different digest. This can be
     *   used to prevent concurrent modifications.
     * - `entries` (array, optional) typetext `<array>`
     * - `id` (string, required) format `pve-sdn-prefix-list-id`; typetext `<string>`
     *   The SDN prefix list identifier
     * - `lock-token` (string, optional) typetext `<string>`
     *   the token for unlocking the global SDN configuration
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function post(array $params = []): ?array
    {
        return $this->getPve()->getApi()->post($this->getPathAdditional(), $params);
    }

}
