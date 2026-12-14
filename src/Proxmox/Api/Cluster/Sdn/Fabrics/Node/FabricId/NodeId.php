<?php

namespace Proxmox\Api\Cluster\Sdn\Fabrics\Node\FabricId;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class NodeId
 * @package Proxmox\Api\Cluster\Sdn\Fabrics\Node\FabricId
 */
class NodeId extends PVEPathClassBase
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
     * HTTP DELETE `/cluster/sdn/fabrics/node/{fabric_id}/{node_id}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/fabrics/node/{fabric_id}/{node_id}
     * Permissions:
     * Check: `["and", ["perm", "/sdn/fabrics/{fabric_id}", ["SDN.Allocate"]], ["perm", "/nodes/{node_id}", ["Sys.Modify"]]]`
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
     * Get a node
     *
     * HTTP GET `/cluster/sdn/fabrics/node/{fabric_id}/{node_id}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/fabrics/node/{fabric_id}/{node_id}
     * Permissions:
     * Check: `["and", ["perm", "/sdn/fabrics/{fabric_id}", ["SDN.Audit", "SDN.Allocate"], "any", 1], ["perm", "/nodes/{node_id}", ["Sys.Audit", "Sys.Modify"], "any", 1]]`
     * API tokens allowed: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - properties:
     *   - `allowed_ips` (array, optional)
     *     A list of IPs that are routable via this node in the WireGuard fabric.
     *     - type: `array`
     *       A list of IPs that are routable via this node in the WireGuard fabric.
     *     - items:
     *       - type: `string`
     *   - `digest` (string, optional)
     *     Prevent changes if current configuration file has a different digest. This can be
     *     used to prevent concurrent modifications.
     *   - `endpoint` (string, optional)
     *     The endpoint used for connecting to this node.
     *   - `fabric_id` (string, required) format `pve-sdn-fabric-id`; pattern `[a-zA-Z0-9][a-zA-Z0-9-]{0,6}[a-zA-Z0-9]`
     *     Identifier for SDN fabrics
     *   - `interfaces` (array, required)
     *   - `ip` (string, optional) format `ipv4`
     *     IPv4 address for this node
     *   - `ip6` (string, optional) format `ipv6`
     *     IPv6 address for this node
     *   - `lock-token` (string, optional)
     *     the token for unlocking the global SDN configuration
     *   - `node_id` (string, required) format `pve-node`
     *     Identifier for nodes in an SDN fabric
     *   - `peers` (array, optional)
     *     - type: `array`
     *     - items:
     *       - type: `string`
     *   - `protocol` (string, required) enum `openfabric`, `ospf`, `wireguard`, `bgp`
     *     Type of configuration entry in an SDN Fabric section config
     *   - `public_key` (string, optional) format `pve-sdn-wireguard-key`
     *     The public key for the external node.
     *   - `role` (string, optional) enum `internal`, `external`
     *     The role of this node in the WireGuard fabric.
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

    /**
     * Update a node
     *
     * HTTP PUT `/cluster/sdn/fabrics/node/{fabric_id}/{node_id}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/fabrics/node/{fabric_id}/{node_id}
     * Permissions:
     * Check: `["and", ["perm", "/sdn/fabrics/{fabric_id}", ["SDN.Allocate"]], ["perm", "/nodes/{node_id}", ["Sys.Modify"]]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `allowed_ips` (array, optional) typetext `<array>`
     *   A list of IPs that are routable via this node in the WireGuard fabric.
     * - `delete` (array, required) typetext `<array>`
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
    public function put(array $params = []): ?array
    {
        return $this->getPve()->getApi()->put($this->getPathAdditional(), $params);
    }

}
