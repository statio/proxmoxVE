<?php

namespace Proxmox\Api\Cluster\Multipath;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Overrides
 * @package Proxmox\Api\Cluster\Multipath
 */
class Overrides extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'overrides/');
    }

    /**
     * Read the verbatim multipath.conf override sections.
     *
     * HTTP GET `/cluster/multipath/overrides`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/multipath/overrides
     * Permissions:
     * Check: `["perm", "/", ["Sys.Audit"]]`
     * API tokens allowed: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `object`
     * - properties:
     *   - `digest` (string, optional)
     *     Prevent changes if current configuration file has a different digest. This can be
     *     used to prevent concurrent modifications.
     *   - `overrides` (string, optional)
     *     Verbatim override sections.
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

    /**
     * Set the verbatim multipath.conf sections for hardware-specific settings: 'devices', 'overrides', 'defaults', 'blacklist' and 'blacklist_exceptions' blocks, for example a 'devices' section with 'device' subsections.
     *
     * HTTP PUT `/cluster/multipath/overrides`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/multipath/overrides
     * Permissions:
     * Check: `["perm", "/", ["Sys.Modify"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `digest` (string, optional) typetext `<string>`
     *   Prevent changes if current configuration file has a different digest. This can be
     *   used to prevent concurrent modifications.
     * - `overrides` (string, optional) typetext `<string>`
     *   Verbatim override sections. Omit to clear them.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function put(array $params = []): ?array
    {
        return $this->getPve()->getApi()->put($this->getPathAdditional(), $params);
    }

}
