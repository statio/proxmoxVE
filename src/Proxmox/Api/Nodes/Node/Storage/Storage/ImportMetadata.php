<?php

namespace Proxmox\Api\Nodes\Node\Storage\Storage;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class ImportMetadata
 * @package Proxmox\Api\Nodes\Node\Storage\Storage
 */
class ImportMetadata extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'import-metadata/');
    }

    /**
     * Get the base parameters for creating a guest which imports data from a foreign importable guest, like an ESXi VM
     *
     * HTTP GET `/nodes/{node}/storage/{storage}/import-metadata`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/storage/{storage}/import-metadata
     * Permissions:
     * You need read access for the volume.
     * User: `all`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `volume` (string, required) typetext `<string>`
     *   Volume identifier for the guest archive/entry.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `object`
     * Information about how to import a guest.
     * - properties:
     *   - `create-args` (object, required)
     *     Parameters which can be used in a call to create a VM or container.
     *   - `disks` (object, optional)
     *     Recognised disk volumes as `$bus$id` => `$storeid:$path` map.
     *   - `net` (object, optional)
     *     Recognised network interfaces as `net$id` => { ...params } object.
     *   - `source` (string, required) enum `esxi`
     *     The type of the import-source of this guest volume.
     *   - `type` (string, required) enum `vm`
     *     The type of guest this is going to produce.
     *   - `warnings` (array, optional)
     *     List of known issues that can affect the import of a guest. Note that lack of
     *     warning does not imply that there cannot be any problems.
     *     - type: `array`
     *       List of known issues that can affect the import of a guest. Note that lack of
     *       warning does not imply that there cannot be any problems.
     *     - items:
     *       - type: `object`
     *       - properties:
     *         - `key` (string, optional)
     *           Related subject (config) key of warning.
     *         - `type` (string, required) enum `cdrom-image-ignored`, `efi-state-lost`, `guest-is-running`, `nvme-unsupported`, `ova-needs-extracting`, `ovmf-with-lsi-unsupported`, `serial-port-socket-only`
     *           What this warning is about.
     *         - `value` (string, optional)
     *           Related subject (config) value of warning.
     */
    public function get(array $params = []): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional(), $params);
    }

}
