<?php

namespace Proxmox\Api\Nodes\Node\Apt;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Termlog
 * @package Proxmox\Api\Nodes\Node\Apt
 */
class Termlog extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'termlog/');
    }

    /**
     * Get the terminal output of a past APT transaction.
     *
     * HTTP GET `/nodes/{node}/apt/termlog`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/apt/termlog
     * Permissions:
     * Check: `["perm", "/nodes/{node}", ["Sys.Syslog"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `format` (string, optional) default `"plain"`; enum `plain`, `styled`
     *   Format of the output, 'styled' keeps bold, dim and the basic foreground colors as
     *   SGR escape sequences, each setting the complete style and none spanning a line
     *   break.
     * - `start-index` (integer, optional) default `0`; typetext `<integer> (0 - 4294967295)`; minimum 0; maximum 4294967295
     *   Start index of the transaction, as listed in the APT history.
     * - `start-time` (integer, required) typetext `<integer>`
     *   Start time of the transaction, as listed in the APT history.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `string`
     * The terminal output.
     */
    public function get(array $params = []): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional(), $params);
    }

}
