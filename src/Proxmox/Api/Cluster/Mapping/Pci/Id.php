<?php

namespace Proxmox\Api\Cluster\Mapping\Pci;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Id
 * @package Proxmox\Api\Cluster\Mapping\Pci
 */
class Id extends PVEPathClassBase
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
     * Remove Hardware Mapping.
     *
     * HTTP DELETE `/cluster/mapping/pci/{id}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/mapping/pci/{id}
     * Permissions:
     * Check: `["perm", "/mapping/pci", ["Mapping.Modify"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function delete(): ?array
    {
        return $this->getPve()->getApi()->delete($this->getPathAdditional());
    }

    /**
     * Get PCI Mapping.
     *
     * HTTP GET `/cluster/mapping/pci/{id}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/mapping/pci/{id}
     * Permissions:
     * Check: `["or", ["perm", "/mapping/pci/{id}", ["Mapping.Use"]], ["perm", "/mapping/pci/{id}", ["Mapping.Modify"]], ["perm", "/mapping/pci/{id}", ["Mapping.Audit"]]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `object`
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

    /**
     * Update a hardware mapping.
     *
     * HTTP PUT `/cluster/mapping/pci/{id}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/mapping/pci/{id}
     * Permissions:
     * Check: `["perm", "/mapping/pci/{id}", ["Mapping.Modify"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `delete` (string, optional) format `pve-configid-list`; typetext `<string>`
     *   A list of settings you want to delete.
     * - `description` (string, optional) typetext `<string>`
     *   Description of the logical PCI device.
     * - `digest` (string, optional) typetext `<string>`
     *   Prevent changes if current configuration file has a different digest. This can be
     *   used to prevent concurrent modifications.
     * - `live-migration-capable` (boolean, optional) default `0`; typetext `<boolean>`
     *   Marks the device(s) as being able to be live-migrated (Experimental). This needs
     *   hardware and driver support to work.
     * - `map` (array, optional) typetext `<array>`
     *   A list of maps for the cluster nodes.
     * - `mdev` (boolean, optional) default `0`; typetext `<boolean>`
     *   Marks the device(s) as being capable of providing mediated devices.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function put(array $params = []): ?array
    {
        return $this->getPve()->getApi()->put($this->getPathAdditional(), $params);
    }

}
