<?php

namespace Proxmox\Api\Nodes\Node\Sdn\Fabrics\Fabric;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Neighbors
 * @package Proxmox\Api\Nodes\Node\Sdn\Fabrics\Fabric
 */
class Neighbors extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'neighbors/');
    }

    /**
     * Get all neighbors for a fabric, empty if this node is not part of it.
     *
     * HTTP GET `/nodes/{node}/sdn/fabrics/{fabric}/neighbors`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/sdn/fabrics/{fabric}/neighbors
     * Permissions:
     * Check: `["perm", "/sdn/fabrics/{fabric}", ["SDN.Audit"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `array`
     * - items:
     *   - type: `object`
     *   - properties:
     *     - `allowed-ips` (string, optional)
     *       The allowed IPs for this neighbor, omitted if there are none (WireGuard only)
     *     - `bytes-rx` (number, optional)
     *       The number of bytes received from this neighbor (WireGuard only)
     *     - `bytes-tx` (number, optional)
     *       The number of bytes transmitted to this neighbor (WireGuard only)
     *     - `interface` (string, optional)
     *       The name of the interface that uses this neighbor as a peer (WireGuard only)
     *     - `latest-handshake` (number, optional)
     *       UNIX Timestamp of the last successful handshake, omitted if no handshake happened
     *       yet (WireGuard only)
     *     - `name` (string, optional)
     *       The name for this neighbor in the WireGuard fabric. Omitted for peers that are not
     *       part of the fabric configuration. (WireGuard only)
     *     - `neighbor` (string, optional)
     *       The IP or hostname of the neighbor. For WireGuard, the endpoint currently used,
     *       including the port. Omitted for WireGuard peers without a known endpoint.
     *     - `persistent-keepalive` (number, optional)
     *       The currently used persistent keepalive interval for this neighbor in seconds,
     *       omitted if disabled (WireGuard only)
     *     - `public-key` (string, optional)
     *       The public key used for this neighbor (WireGuard only)
     *     - `status` (string, required)
     *       The status of the neighbor. As returned by FRR for OSPF, Openfabric and BGP. For
     *       WireGuard, derived from the latest handshake: 'active' if the peer has a recent
     *       session, 'down' if it is unreachable despite persistent keepalive, 'idle' otherwise.
     *     - `uptime` (string, optional)
     *       The uptime of this neighbor, as returned by FRR, e.g. 8h24m12s (OSPF, Openfabric,
     *       BGP only)
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

}
