<?php

namespace Proxmox\Api\Nodes\Node\Qemu\VmId;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Mtunnelwebsocket
 * @package Proxmox\Api\Nodes\Node\Qemu\VmId
 */
class Mtunnelwebsocket extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'mtunnelwebsocket/');
    }

    /**
     * Migration tunnel endpoint for websocket upgrade - only for internal use by VM migration.
     *
     * HTTP GET `/nodes/{node}/qemu/{vmid}/mtunnelwebsocket`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/qemu/{vmid}/mtunnelwebsocket
     * Permissions:
     * You need to pass a ticket valid for the selected socket. Tickets can be created via the
     * mtunnel API call, which will check permissions accordingly.
     * User: `all`
     * API tokens allowed: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `socket` (string, required) typetext `<string>`
     *   unix socket to forward to
     * - `ticket` (string, required) typetext `<string>`
     *   ticket return by initial 'mtunnel' API call, or retrieved via 'ticket' tunnel
     *   command
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `object`
     * - properties:
     *   - `port` (string, optional)
     *   - `socket` (string, optional)
     */
    public function get(array $params = []): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional(), $params);
    }

}
