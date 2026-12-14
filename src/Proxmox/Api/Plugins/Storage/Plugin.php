<?php

namespace Proxmox\Api\Plugins\Storage;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Plugins\Storage\Plugin\Type;

/**
 * Class Plugin
 * @package Proxmox\Api\Plugins\Storage
 */
class Plugin extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'plugin/');
    }

    /**
     * Fetch metadata of a storage plugin.
     *
     * Path `/plugins/storage/plugin/{type}`
     *
     * @param string $type Path parameter `{type}`.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/plugins/storage/plugin/{type}
     * @return Type
     */
    public function type(string $type): Type
    {
        return new Type($this->getPve(), $this->getPathAdditional() . $type . '/');
    }

    /**
     * List all available storage plugins and their metadata.
     *
     * HTTP GET `/plugins/storage/plugin`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/plugins/storage/plugin
     * Permissions:
     * User: `all`
     * API tokens allowed: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `origin` (string, optional) enum `builtin`, `custom`
     *   Only list plugins of this origin.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `array`
     * - items:
     *   - type: `object`
     *   - properties:
     *     - `content` (object, required)
     *       The content types of the plugin.
     *       - type: `object`
     *         The content types of the plugin.
     *       - properties:
     *         - `default` (array, required)
     *           The content types enabled by default.
     *         - `supported` (array, required)
     *           The content types the plugin supports.
     *     - `display-name` (string, optional)
     *       The name of the storage type, if the plugin provides one.
     *     - `origin` (string, required) enum `builtin`, `custom`
     *       Whether the plugin is shipped with Proxmox VE ('builtin') or installed separately
     *       ('custom').
     *     - `schema` (object, required)
     *     - `type` (string, required) enum `btrfs`, `cephfs`, `cifs`, `dir`, `esxi`, `iscsi`, `iscsidirect`, `lvm`, `lvmthin`, `nfs`, `nvmeof`, `pbs`, `rbd`, `zfs`, `zfspool`
     *       The storage type of the plugin.
     */
    public function get(array $params = []): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional(), $params);
    }

}
