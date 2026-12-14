<?php

namespace Proxmox\Api\Cluster\Sdn\Fabrics;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Cluster\Sdn\Fabrics\Fabric\Id;

/**
 * Class Fabric
 * @package Proxmox\Api\Cluster\Sdn\Fabrics
 */
class Fabric extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'fabric/');
    }

    /**
     * Add a fabric
     *
     * Path `/cluster/sdn/fabrics/fabric/{id}`
     *
     * @param string $id Path parameter `{id}`.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/fabrics/fabric/{id}
     * @return Id
     */
    public function id(string $id): Id
    {
        return new Id($this->getPve(), $this->getPathAdditional() . $id . '/');
    }

    /**
     * SDN Fabrics Index
     *
     * HTTP GET `/cluster/sdn/fabrics/fabric`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/fabrics/fabric
     * Permissions:
     * Only list entries where you have 'SDN.Audit' or 'SDN.Allocate' permissions on
     * '/sdn/fabrics/<fabric>'
     * User: `all`
     * API tokens allowed: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `pending` (boolean, optional) typetext `<boolean>`
     *   Display pending config.
     * - `running` (boolean, optional) typetext `<boolean>`
     *   Display running config.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `array`
     * - items:
     *   - type: `object`
     *   - properties:
     *     - `area` (string, optional) format `pve-sdn-fabric-ospf-area`
     *       OSPF area. Either a IPv4 address or a 32-bit number. Gets validated in rust.
     *     - `csnp_interval` (number, optional) minimum 1; maximum 600
     *       The csnp_interval property for Openfabric
     *     - `digest` (string, optional)
     *       Prevent changes if current configuration file has a different digest. This can be
     *       used to prevent concurrent modifications.
     *     - `hello_interval` (number, optional) minimum 1; maximum 600
     *       The hello_interval property for Openfabric
     *     - `id` (string, optional) format `pve-sdn-fabric-id`; pattern `[a-zA-Z0-9][a-zA-Z0-9-]{0,6}[a-zA-Z0-9]`
     *       Identifier for SDN fabrics
     *     - `ip6_prefix` (string, optional) format `CIDR`
     *       The IP prefix for Node IPs
     *     - `ip_prefix` (string, optional) format `CIDR`
     *       The IP prefix for Node IPs
     *     - `pending` (object, optional)
     *       Changes that are not applied yet, 'deleted' for removed values. A new entry has all
     *       its values here.
     *       - type: `object`
     *         Changes that are not applied yet, 'deleted' for removed values. A new entry has
     *         all its values here.
     *       - properties:
     *         - `area` (string, optional) format `pve-sdn-fabric-ospf-area`
     *           OSPF area. Either a IPv4 address or a 32-bit number. Gets validated in rust.
     *         - `csnp_interval` (number, optional) minimum 1; maximum 600
     *           The csnp_interval property for Openfabric
     *         - `hello_interval` (number, optional) minimum 1; maximum 600
     *           The hello_interval property for Openfabric
     *         - `id` (string, optional) format `pve-sdn-fabric-id`; pattern `[a-zA-Z0-9][a-zA-Z0-9-]{0,6}[a-zA-Z0-9]`
     *           Identifier for SDN fabrics
     *         - `ip6_prefix` (string, optional) format `CIDR`
     *           The IP prefix for Node IPs
     *         - `ip_prefix` (string, optional) format `CIDR`
     *           The IP prefix for Node IPs
     *         - `persistent_keepalive` (number, optional) minimum 0; maximum 65535
     *           A seconds interval, between 1 and 65535 inclusive, of how often to send an
     *           authenticated empty packet to the peer for the purpose of keeping a stateful
     *           firewall or NAT mapping valid persistently. For example, if the interface very
     *           rarely sends traffic, but it might at anytime receive traffic from another node, and
     *           it is behind NAT, the interface might benefit from having a persistent keepalive
     *           interval of 25 seconds. If unset or set to 0, it is turned off
     *         - `protocol` (string, optional) enum `openfabric`, `ospf`, `wireguard`, `bgp`
     *           Type of configuration entry in an SDN Fabric section config
     *         - `redistribute` (array, optional)
     *         - `route_filter` (string, optional) format `pve-sdn-prefix-list-id`
     *           A prefix list that should be used for filtering routes that are to be installed into
     *           the kernel routing table
     *         - `zone` (string, optional) format `pve-sdn-zone-id`; pattern `[a-zA-Z][a-zA-Z0-9]*[a-zA-Z0-9]`
     *           Simple zone whose VRF contains this fabric.
     *     - `persistent_keepalive` (number, optional) minimum 0; maximum 65535
     *       A seconds interval, between 1 and 65535 inclusive, of how often to send an
     *       authenticated empty packet to the peer for the purpose of keeping a stateful
     *       firewall or NAT mapping valid persistently. For example, if the interface very
     *       rarely sends traffic, but it might at anytime receive traffic from another node, and
     *       it is behind NAT, the interface might benefit from having a persistent keepalive
     *       interval of 25 seconds. If unset or set to 0, it is turned off
     *     - `protocol` (string, optional) enum `openfabric`, `ospf`, `wireguard`, `bgp`
     *       Type of configuration entry in an SDN Fabric section config
     *     - `redistribute` (array, required)
     *     - `route_filter` (string, optional) format `pve-sdn-prefix-list-id`
     *       A prefix list that should be used for filtering routes that are to be installed into
     *       the kernel routing table
     *     - `state` (string, optional) enum `new`, `changed`, `deleted`
     *       State of the SDN configuration object.
     *     - `zone` (string, optional) format `pve-sdn-zone-id`; pattern `[a-zA-Z][a-zA-Z0-9]*[a-zA-Z0-9]`
     *       Simple zone whose VRF contains this fabric.
     */
    public function get(array $params = []): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional(), $params);
    }

    /**
     * Add a fabric
     *
     * HTTP POST `/cluster/sdn/fabrics/fabric`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/fabrics/fabric
     * Permissions:
     * Assigning a VRF zone additionally requires 'SDN.Use' or 'SDN.Allocate' on
     * '/sdn/zones/<zone>'.
     * Check: `["perm", "/sdn/fabrics", ["SDN.Allocate"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `area` (string, optional) format `pve-sdn-fabric-ospf-area`; typetext `<string>`
     *   OSPF area. Either a IPv4 address or a 32-bit number. Gets validated in rust.
     * - `csnp_interval` (number, optional) typetext `<number> (1 - 600)`; minimum 1; maximum 600
     *   The csnp_interval property for Openfabric
     * - `digest` (string, optional) typetext `<string>`
     *   Prevent changes if current configuration file has a different digest. This can be
     *   used to prevent concurrent modifications.
     * - `hello_interval` (number, optional) typetext `<number> (1 - 600)`; minimum 1; maximum 600
     *   The hello_interval property for Openfabric
     * - `id` (string, required) format `pve-sdn-fabric-id`; pattern `[a-zA-Z0-9][a-zA-Z0-9-]{0,6}[a-zA-Z0-9]`
     *   Identifier for SDN fabrics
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
    public function post(array $params = []): ?array
    {
        return $this->getPve()->getApi()->post($this->getPathAdditional(), $params);
    }

}
