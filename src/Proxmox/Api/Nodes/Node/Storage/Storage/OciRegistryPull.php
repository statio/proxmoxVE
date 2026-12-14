<?php

namespace Proxmox\Api\Nodes\Node\Storage\Storage;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class OciRegistryPull
 * @package Proxmox\Api\Nodes\Node\Storage\Storage
 */
class OciRegistryPull extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'oci-registry-pull/');
    }

    /**
     * Pull an OCI image from a registry.
     *
     * HTTP POST `/nodes/{node}/storage/{storage}/oci-registry-pull`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/storage/{storage}/oci-registry-pull
     * Permissions:
     * Check: `["and", ["perm", "/storage/{storage}", ["Datastore.AllocateTemplate"]], ["perm", "/nodes/{node}", ["Sys.AccessNetwork"]]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `filename` (string, optional) typetext `<string>`
     *   Custom destination file name of the OCI image. Caution: This will be normalized!
     * - `reference` (string, required) pattern `^(?:(?:[a-zA-Z\d]|[a-zA-Z\d][a-zA-Z\d-]*[a-zA-Z\d])(?:\.(?:[a-zA-Z\d]|[a-zA-Z\d][a-zA-Z\d-]*[a-zA-Z\d]))*(?::\d+)?/)?[a-z\d]+(?:(?:[._]|__|[-]*)[a-z\d]+)*(?:/[a-z\d]+(?:(?:[._]|__|[-]*)[a-z\d]+)*)*:\w[\w.-]{0,127}$`
     *   The reference to the OCI image to download.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `string`
     */
    public function post(array $params = []): ?array
    {
        return $this->getPve()->getApi()->post($this->getPathAdditional(), $params);
    }

}
