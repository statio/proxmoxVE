<?php

namespace Proxmox\Api\Cluster\Sdn\Fabrics\Fabric;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Id
 * @package Proxmox\Api\Cluster\Sdn\Fabrics\Fabric
 */
class Id extends PVEPathClassBase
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
     * Add a fabric
     *
     * HTTP DELETE `/cluster/sdn/fabrics/fabric/{id}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/fabrics/fabric/{id}
     * Permissions:
     * Check: `["perm", "/sdn/fabrics/{id}", ["SDN.Allocate"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function delete(): ?array
    {
        return $this->getPve()->getApi()->delete($this->getPathAdditional());
    }

    /**
     * Update a fabric
     *
     * HTTP GET `/cluster/sdn/fabrics/fabric/{id}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/fabrics/fabric/{id}
     * Permissions:
     * Check: `["perm", "/sdn/fabrics/{id}", ["SDN.Audit", "SDN.Allocate"], "any", 1]`
     * API tokens allowed: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `object`
     * - properties:
     *   - `area` (string, optional) format `pve-sdn-fabric-ospf-area`
     *     OSPF area. Either a IPv4 address or a 32-bit number. Gets validated in rust.
     *   - `csnp_interval` (number, optional) minimum 1; maximum 600
     *     The csnp_interval property for Openfabric
     *   - `digest` (string, optional)
     *     Prevent changes if current configuration file has a different digest. This can be
     *     used to prevent concurrent modifications.
     *   - `hello_interval` (number, optional) minimum 1; maximum 600
     *     The hello_interval property for Openfabric
     *   - `id` (string, required) format `pve-sdn-fabric-id`; pattern `[a-zA-Z0-9][a-zA-Z0-9-]{0,6}[a-zA-Z0-9]`
     *     Identifier for SDN fabrics
     *   - `ip6_prefix` (string, optional) format `CIDR`
     *     The IP prefix for Node IPs
     *   - `ip_prefix` (string, optional) format `CIDR`
     *     The IP prefix for Node IPs
     *   - `lock-token` (string, optional)
     *     the token for unlocking the global SDN configuration
     *   - `persistent_keepalive` (number, optional) minimum 0; maximum 65535
     *     A seconds interval, between 1 and 65535 inclusive, of how often to send an
     *     authenticated empty packet to the peer for the purpose of keeping a stateful
     *     firewall or NAT mapping valid persistently. For example, if the interface very
     *     rarely sends traffic, but it might at anytime receive traffic from another node, and
     *     it is behind NAT, the interface might benefit from having a persistent keepalive
     *     interval of 25 seconds. If unset or set to 0, it is turned off
     *   - `protocol` (string, required) enum `openfabric`, `ospf`, `wireguard`, `bgp`
     *     Type of configuration entry in an SDN Fabric section config
     *   - `redistribute` (array, required)
     *   - `route_filter` (string, optional) format `pve-sdn-prefix-list-id`
     *     A prefix list that should be used for filtering routes that are to be installed into
     *     the kernel routing table
     *   - `zone` (string, optional) format `pve-sdn-zone-id`; pattern `[a-zA-Z][a-zA-Z0-9]*[a-zA-Z0-9]`
     *     Simple zone whose VRF contains this fabric.
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

    /**
     * Update a fabric
     *
     * HTTP PUT `/cluster/sdn/fabrics/fabric/{id}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/fabrics/fabric/{id}
     * Permissions:
     * Check: `["perm", "/sdn/fabrics/{id}", ["SDN.Allocate"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `area` (string, optional) format `pve-sdn-fabric-ospf-area`; typetext `<string>`
     *   OSPF area. Either a IPv4 address or a 32-bit number. Gets validated in rust.
     * - `csnp_interval` (number, optional) typetext `<number> (1 - 600)`; minimum 1; maximum 600
     *   The csnp_interval property for Openfabric
     * - `delete` (array, required) typetext `<array>`
     * - `digest` (string, optional) typetext `<string>`
     *   Prevent changes if current configuration file has a different digest. This can be
     *   used to prevent concurrent modifications.
     * - `hello_interval` (number, optional) typetext `<number> (1 - 600)`; minimum 1; maximum 600
     *   The hello_interval property for Openfabric
     * - `ip6_prefix` (string, optional) format `CIDR`; typetext `<string>`
     *   The IP prefix for Node IPs
     * - `ip_prefix` (string, optional) format `CIDR`; typetext `<string>`
     *   The IP prefix for Node IPs
     * - `lock-token` (string, optional) typetext `<string>`
     *   the token for unlocking the global SDN configuration
     * - `persistent_keepalive` (number, optional) typetext `<number> (0 - 65535)`; minimum 0; maximum 65535
     *   A seconds interval, between 1 and 65535 inclusive, of how often to send an
     *   authenticated empty packet to the peer for the purpose of keeping a stateful
     *   firewall or NAT mapping valid persistently. For example, if the interface very
     *   rarely sends traffic, but it might at anytime receive traffic from another node, and
     *   it is behind NAT, the interface might benefit from having a persistent keepalive
     *   interval of 25 seconds. If unset or set to 0, it is turned off
     * - `protocol` (string, required) enum `openfabric`, `ospf`, `wireguard`, `bgp`
     *   Type of configuration entry in an SDN Fabric section config
     * - `redistribute` (array, required) typetext `<array>`
     * - `route_filter` (string, optional) format `pve-sdn-prefix-list-id`; typetext `<string>`
     *   A prefix list that should be used for filtering routes that are to be installed into
     *   the kernel routing table
     * - `zone` (string, optional) format `pve-sdn-zone-id`; pattern `[a-zA-Z][a-zA-Z0-9]*[a-zA-Z0-9]`
     *   Simple zone whose VRF contains this fabric.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function put(array $params = []): ?array
    {
        return $this->getPve()->getApi()->put($this->getPathAdditional(), $params);
    }

}
