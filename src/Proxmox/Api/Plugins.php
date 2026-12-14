<?php

namespace Proxmox\Api;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Plugins\Storage;

/**
 * Class Plugins
 * @package Proxmox\Api
 */
class Plugins extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'plugins/');
    }

    /**
     * Directory index.
     *
     * Path `/plugins/storage`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/plugins/storage
     * @return Storage
     */
    public function storage(): Storage
    {
        return new Storage($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Directory index.
     *
     * HTTP GET `/plugins`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/plugins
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
