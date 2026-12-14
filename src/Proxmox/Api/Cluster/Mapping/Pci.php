<?php

namespace Proxmox\Api\Cluster\Mapping;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Cluster\Mapping\Pci\Id;

/**
 * Class Pci
 * @package Proxmox\Api\Cluster\Mapping
 */
class Pci extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'pci/');
    }

    /**
     * Remove Hardware Mapping.
     *
     * Path `/cluster/mapping/pci/{id}`
     *
     * @param string $id Path parameter `{id}`.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/mapping/pci/{id}
     * @return Id
     */
    public function id(string $id): Id
    {
        return new Id($this->getPve(), $this->getPathAdditional() . $id . '/');
    }

    /**
     * List PCI Hardware Mapping
     *
     * HTTP GET `/cluster/mapping/pci`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/mapping/pci
     * Permissions:
     * Only lists entries where you have 'Mapping.Modify', 'Mapping.Use' or 'Mapping.Audit'
     * permissions on '/mapping/pci/<id>'.
     * User: `all`
     * API tokens allowed: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `check-node` (string, optional) format `pve-node`; typetext `<string>`
     *   If given, checks the configurations on the given node for correctness, and adds
     *   relevant diagnostics for the devices to the response.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `array`
     * - items:
     *   - type: `object`
     *   - properties:
     *     - `checks` (array, optional)
     *       A list of checks, only present if 'check_node' is set.
     *       - type: `array`
     *         A list of checks, only present if 'check_node' is set.
     *       - items:
     *         - type: `object`
     *         - properties:
     *           - `message` (string, required)
     *             The message of the error
     *           - `severity` (string, required) enum `warning`, `error`
     *             The severity of the error
     *     - `description` (string, required)
     *       A description of the logical mapping.
     *     - `id` (string, required)
     *       The logical ID of the mapping.
     *     - `map` (array, required)
     *       The entries of the mapping.
     *       - type: `array`
     *         The entries of the mapping.
     *       - items:
     *         - type: `string`
     */
    public function get(array $params = []): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional(), $params);
    }

    /**
     * Create a new hardware mapping.
     *
     * HTTP POST `/cluster/mapping/pci`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/mapping/pci
     * Permissions:
     * Check: `["perm", "/mapping/pci", ["Mapping.Modify"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `description` (string, optional) typetext `<string>`
     *   Description of the logical PCI device.
     * - `id` (string, required) format `pve-configid`; typetext `<string>`
     *   The ID of the logical PCI mapping.
     * - `live-migration-capable` (boolean, optional) default `0`; typetext `<boolean>`
     *   Marks the device(s) as being able to be live-migrated (Experimental). This needs
     *   hardware and driver support to work.
     * - `map` (array, required) typetext `<array>`
     *   A list of maps for the cluster nodes.
     * - `mdev` (boolean, optional) default `0`; typetext `<boolean>`
     *   Marks the device(s) as being capable of providing mediated devices.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function post(array $params = []): ?array
    {
        return $this->getPve()->getApi()->post($this->getPathAdditional(), $params);
    }

}
