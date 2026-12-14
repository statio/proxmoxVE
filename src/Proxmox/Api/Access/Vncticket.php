<?php

namespace Proxmox\Api\Access;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Vncticket
 * @package Proxmox\Api\Access
 */
class Vncticket extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'vncticket/');
    }

    /**
     * verify VNC authentication ticket.
     *
     * HTTP POST `/access/vncticket`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/access/vncticket
     * Permissions:
     * You need to pass valid credientials.
     * User: `world`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `authid` (string, required) typetext `<string>`
     *   UserId or token
     * - `path` (string, required) typetext `<string>`
     *   Verify ticket, and check if user have access 'privs' on 'path'
     * - `port` (integer, optional) typetext `<integer>`
     *   Verify that the ticket is valid for this port.
     * - `privs` (string, required) format `pve-priv-list`; typetext `<string>`
     *   Verify ticket, and check if user have access 'privs' on 'path'
     * - `vncticket` (string, required) typetext `<string>`
     *   The VNC ticket.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function post(array $params = []): ?array
    {
        return $this->getPve()->getApi()->post($this->getPathAdditional(), $params);
    }

}
