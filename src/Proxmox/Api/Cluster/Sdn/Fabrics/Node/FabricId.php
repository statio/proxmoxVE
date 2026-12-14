<?php

namespace Proxmox\Api\Cluster\Sdn\Fabrics\Node;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Cluster\Sdn\Fabrics\Node\FabricId\NodeId;

/**
 * Class FabricId
 * @package Proxmox\Api\Cluster\Sdn\Fabrics\Node
 */
class FabricId extends PVEPathClassBase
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
     * Add a node
     *
     * Path `/cluster/sdn/fabrics/node/{fabric_id}/{node_id}`
     *
     * @param string $nodeId Path parameter `{node_id}`.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/fabrics/node/{fabric_id}/{node_id}
     * @return NodeId
     */
    public function nodeId(string $nodeId): NodeId
    {
        return new NodeId($this->getPve(), $this->getPathAdditional() . $nodeId . '/');
    }

    /**
     * SDN Fabrics Index
     *
     * HTTP GET `/cluster/sdn/fabrics/node/{fabric_id}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/fabrics/node/{fabric_id}
     * Permissions:
     * Only returns nodes where you have 'Sys.Audit' or 'Sys.Modify' permissions.
     * Check: `["perm", "/sdn/fabrics/{fabric_id}", ["SDN.Audit"]]`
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
     *     - `allowed_ips` (array, optional)
     *       A list of IPs that are routable via this node in the WireGuard fabric.
     *       - type: `array`
     *         A list of IPs that are routable via this node in the WireGuard fabric.
     *       - items:
     *         - type: `string`
     *     - `digest` (string, optional)
     *       Prevent changes if current configuration file has a different digest. This can be
     *       used to prevent concurrent modifications.
     *     - `endpoint` (string, optional)
     *       The endpoint used for connecting to this node.
     *     - `fabric_id` (string, optional) format `pve-sdn-fabric-id`; pattern `[a-zA-Z0-9][a-zA-Z0-9-]{0,6}[a-zA-Z0-9]`
     *       Identifier for SDN fabrics
     *     - `interfaces` (array, required)
     *     - `ip` (string, optional) format `ipv4`
     *       IPv4 address for this node
     *     - `ip6` (string, optional) format `ipv6`
     *       IPv6 address for this node
     *     - `node_id` (string, optional) format `pve-node`
     *       Identifier for nodes in an SDN fabric
     *     - `peers` (array, optional)
     *       - type: `array`
     *       - items:
     *         - type: `string`
     *     - `pending` (object, optional)
     *       Changes that are not applied yet, 'deleted' for removed values. A new entry has all
     *       its values here.
     *       - type: `object`
     *         Changes that are not applied yet, 'deleted' for removed values. A new entry has
     *         all its values here.
     *       - properties:
     *         - `allowed_ips` (array, optional)
     *           A list of IPs that are routable via this node in the WireGuard fabric.
     *         - `endpoint` (string, optional)
     *           The endpoint used for connecting to this node.
     *         - `fabric_id` (string, optional) format `pve-sdn-fabric-id`; pattern `[a-zA-Z0-9][a-zA-Z0-9-]{0,6}[a-zA-Z0-9]`
     *           Identifier for SDN fabrics
     *         - `interfaces` (array, optional)
     *         - `ip` (string, optional) format `ipv4`
     *           IPv4 address for this node
     *         - `ip6` (string, optional) format `ipv6`
     *           IPv6 address for this node
     *         - `node_id` (string, optional) format `pve-node`
     *           Identifier for nodes in an SDN fabric
     *         - `peers` (array, optional)
     *         - `protocol` (string, optional) enum `openfabric`, `ospf`, `wireguard`, `bgp`
     *           Type of configuration entry in an SDN Fabric section config
     *         - `public_key` (string, optional) format `pve-sdn-wireguard-key`
     *           The public key for the external node.
     *         - `role` (string, optional) enum `internal`, `external`
     *           The role of this node in the WireGuard fabric.
     *     - `protocol` (string, optional) enum `openfabric`, `ospf`, `wireguard`, `bgp`
     *       Type of configuration entry in an SDN Fabric section config
     *     - `public_key` (string, optional) format `pve-sdn-wireguard-key`
     *       The public key for the external node.
     *     - `role` (string, optional) enum `internal`, `external`
     *       The role of this node in the WireGuard fabric.
     *     - `state` (string, optional) enum `new`, `changed`, `deleted`
     *       State of the SDN configuration object.
     */
    public function get(array $params = []): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional(), $params);
    }

    /**
     * Add a node
     *
     * HTTP POST `/cluster/sdn/fabrics/node/{fabric_id}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/fabrics/node/{fabric_id}
     * Permissions:
     * If the fabric uses a VRF zone, also requires 'SDN.Use' or 'SDN.Allocate' on
     * '/sdn/zones/<zone>'.
     * Check: `["and", ["perm", "/sdn/fabrics/{fabric_id}", ["SDN.Allocate"]], ["perm", "/nodes/{node_id}", ["Sys.Modify"]]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `allowed_ips` (array, optional) typetext `<array>`
     *   A list of IPs that are routable via this node in the WireGuard fabric.
     * - `digest` (string, optional) typetext `<string>`
     *   Prevent changes if current configuration file has a different digest. This can be
     *   used to prevent concurrent modifications.
     * - `endpoint` (string, optional) typetext `<string>`
     *   The endpoint used for connecting to this node.
     * - `interfaces` (array, required) typetext `<array>`
     * - `ip` (string, optional) format `ipv4`; typetext `<string>`
     *   IPv4 address for this node
     * - `ip6` (string, optional) format `ipv6`; typetext `<string>`
     *   IPv6 address for this node
     * - `lock-token` (string, optional) typetext `<string>`
     *   the token for unlocking the global SDN configuration
     * - `node_id` (string, required) format `pve-node`; typetext `<string>`
     *   Identifier for nodes in an SDN fabric
     * - `peers` (array, optional) typetext `<array>`
     * - `protocol` (string, required) enum `openfabric`, `ospf`, `wireguard`, `bgp`
     *   Type of configuration entry in an SDN Fabric section config
     * - `public_key` (string, optional) format `pve-sdn-wireguard-key`; typetext `<string>`
     *   The public key for the external node.
     * - `role` (string, optional) enum `internal`, `external`
     *   The role of this node in the WireGuard fabric.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function post(array $params = []): ?array
    {
        return $this->getPve()->getApi()->post($this->getPathAdditional(), $params);
    }

}
