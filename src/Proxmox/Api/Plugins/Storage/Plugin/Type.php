<?php

namespace Proxmox\Api\Plugins\Storage\Plugin;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Type
 * @package Proxmox\Api\Plugins\Storage\Plugin
 */
class Type extends PVEPathClassBase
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
     * Fetch metadata of a storage plugin.
     *
     * HTTP GET `/plugins/storage/plugin/{type}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/plugins/storage/plugin/{type}
     * Permissions:
     * User: `all`
     * API tokens allowed: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `object`
     * - properties:
     *   - `content` (object, required)
     *     The content types of the plugin.
     *     - type: `object`
     *       The content types of the plugin.
     *     - properties:
     *       - `default` (array, required)
     *         The content types enabled by default.
     *         - type: `array`
     *         - items:
     *           - type: `string`
     *       - `supported` (array, required)
     *         The content types the plugin supports.
     *         - type: `array`
     *         - items:
     *           - type: `string`
     *   - `display-name` (string, optional)
     *     The name of the storage type, if the plugin provides one.
     *   - `origin` (string, required) enum `builtin`, `custom`
     *     Whether the plugin is shipped with Proxmox VE ('builtin') or installed separately
     *     ('custom').
     *   - `schema` (object, required)
     *   - `type` (string, required) enum `btrfs`, `cephfs`, `cifs`, `dir`, `esxi`, `iscsi`, `iscsidirect`, `lvm`, `lvmthin`, `nfs`, `nvmeof`, `pbs`, `rbd`, `zfs`, `zfspool`
     *     The storage type of the plugin.
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

}
