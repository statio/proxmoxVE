<?php

namespace Proxmox\Api\Cluster\Sdn\Fabrics;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class All
 * @package Proxmox\Api\Cluster\Sdn\Fabrics
 */
class All extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'all/');
    }

    /**
     * SDN Fabrics Index
     *
     * HTTP GET `/cluster/sdn/fabrics/all`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/fabrics/all
     * Permissions:
     * Only list fabrics where you have 'SDN.Audit' or 'SDN.Allocate' permissions on
     * '/sdn/fabrics/<fabric>', only list nodes where you have 'Sys.Audit' or 'Sys.Modify' on
     * /nodes/<node_id>
     * User: `all`
     * API tokens allowed: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `pending` (boolean, optional) typetext `<boolean>`
     *   Display pending config.
     * - `running` (boolean, optional) typetext `<boolean>`
     *   Display running config.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `object`
     * - properties:
     *   - `fabrics` (array, required)
     *     - type: `array`
     *     - items:
     *       - type: `object`
     *       - properties:
     *         - `area` (string, optional) format `pve-sdn-fabric-ospf-area`
     *           OSPF area. Either a IPv4 address or a 32-bit number. Gets validated in rust.
     *         - `csnp_interval` (number, optional) minimum 1; maximum 600
     *           The csnp_interval property for Openfabric
     *         - `digest` (string, optional)
     *           Prevent changes if current configuration file has a different digest. This can be
     *           used to prevent concurrent modifications.
     *         - `hello_interval` (number, optional) minimum 1; maximum 600
     *           The hello_interval property for Openfabric
     *         - `id` (string, optional) format `pve-sdn-fabric-id`; pattern `[a-zA-Z0-9][a-zA-Z0-9-]{0,6}[a-zA-Z0-9]`
     *           Identifier for SDN fabrics
     *         - `ip6_prefix` (string, optional) format `CIDR`
     *           The IP prefix for Node IPs
     *         - `ip_prefix` (string, optional) format `CIDR`
     *           The IP prefix for Node IPs
     *         - `pending` (object, optional)
     *           Changes that are not applied yet, 'deleted' for removed values. A new entry has all
     *           its values here.
     *         - `persistent_keepalive` (number, optional) minimum 0; maximum 65535
     *           A seconds interval, between 1 and 65535 inclusive, of how often to send an
     *           authenticated empty packet to the peer for the purpose of keeping a stateful
     *           firewall or NAT mapping valid persistently. For example, if the interface very
     *           rarely sends traffic, but it might at anytime receive traffic from another node, and
     *           it is behind NAT, the interface might benefit from having a persistent keepalive
     *           interval of 25 seconds. If unset or set to 0, it is turned off
     *         - `protocol` (string, optional) enum `openfabric`, `ospf`, `wireguard`, `bgp`
     *           Type of configuration entry in an SDN Fabric section config
     *         - `redistribute` (array, required)
     *         - `route_filter` (string, optional) format `pve-sdn-prefix-list-id`
     *           A prefix list that should be used for filtering routes that are to be installed into
     *           the kernel routing table
     *         - `state` (string, optional) enum `new`, `changed`, `deleted`
     *           State of the SDN configuration object.
     *         - `zone` (string, optional) format `pve-sdn-zone-id`; pattern `[a-zA-Z][a-zA-Z0-9]*[a-zA-Z0-9]`
     *           Simple zone whose VRF contains this fabric.
     *   - `nodes` (array, required)
     *     - type: `array`
     *     - items:
     *       - type: `object`
     *       - properties:
     *         - `allowed_ips` (array, optional)
     *           A list of IPs that are routable via this node in the WireGuard fabric.
     *         - `digest` (string, optional)
     *           Prevent changes if current configuration file has a different digest. This can be
     *           used to prevent concurrent modifications.
     *         - `endpoint` (string, optional)
     *           The endpoint used for connecting to this node.
     *         - `fabric_id` (string, optional) format `pve-sdn-fabric-id`; pattern `[a-zA-Z0-9][a-zA-Z0-9-]{0,6}[a-zA-Z0-9]`
     *           Identifier for SDN fabrics
     *         - `interfaces` (array, required)
     *         - `ip` (string, optional) format `ipv4`
     *           IPv4 address for this node
     *         - `ip6` (string, optional) format `ipv6`
     *           IPv6 address for this node
     *         - `node_id` (string, optional) format `pve-node`
     *           Identifier for nodes in an SDN fabric
     *         - `peers` (array, optional)
     *         - `pending` (object, optional)
     *           Changes that are not applied yet, 'deleted' for removed values. A new entry has all
     *           its values here.
     *         - `protocol` (string, optional) enum `openfabric`, `ospf`, `wireguard`, `bgp`
     *           Type of configuration entry in an SDN Fabric section config
     *         - `public_key` (string, optional) format `pve-sdn-wireguard-key`
     *           The public key for the external node.
     *         - `role` (string, optional) enum `internal`, `external`
     *           The role of this node in the WireGuard fabric.
     *         - `state` (string, optional) enum `new`, `changed`, `deleted`
     *           State of the SDN configuration object.
     */
    public function get(array $params = []): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional(), $params);
    }

}
