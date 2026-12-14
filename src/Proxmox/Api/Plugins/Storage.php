<?php

namespace Proxmox\Api\Plugins;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Plugins\Storage\Plugin;

/**
 * Class Storage
 * @package Proxmox\Api\Plugins
 */
class Storage extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'storage/');
    }

    /**
     * List all available storage plugins and their metadata.
     *
     * Path `/plugins/storage/plugin`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/plugins/storage/plugin
     * @return Plugin
     */
    public function plugin(): Plugin
    {
        return new Plugin($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Directory index.
     *
     * HTTP GET `/plugins/storage`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/plugins/storage
     * Permissions:
     * User: `all`
     * API tokens allowed: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `array`
     * - items:
     *   - type: `object`
     *   - properties:
     *     - `subdir` (string, required)
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

}
