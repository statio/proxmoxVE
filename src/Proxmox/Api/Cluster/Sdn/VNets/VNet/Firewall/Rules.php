<?php

namespace Proxmox\Api\Cluster\Sdn\VNets\VNet\Firewall;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Cluster\Sdn\VNets\VNet\Firewall\Rules\Pos;

/**
 * Class Rules
 * @package Proxmox\Api\Cluster\Sdn\VNets\VNet\Firewall
 */
class Rules extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'rules/');
    }

    /**
     * Delete rule.
     *
     * Path `/cluster/sdn/vnets/{vnet}/firewall/rules/{pos}`
     *
     * @param string $pos Path parameter `{pos}`.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/vnets/{vnet}/firewall/rules/{pos}
     * @return Pos
     */
    public function pos(string $pos): Pos
    {
        return new Pos($this->getPve(), $this->getPathAdditional() . $pos . '/');
    }

    /**
     * List rules.
     *
     * HTTP GET `/cluster/sdn/vnets/{vnet}/firewall/rules`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/vnets/{vnet}/firewall/rules
     * Permissions:
     * Needs SDN.Audit or SDN.Allocate permissions on '/sdn/zones/<zone>/<vnet>'
     * User: `all`
     * API tokens allowed: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `array`
     * - items:
     *   - type: `object`
     *   - properties:
     *     - `action` (string, required)
     *       Rule action ('ACCEPT', 'DROP', 'REJECT') or security group name
     *     - `comment` (string, optional)
     *       Descriptive comment
     *     - `dest` (string, optional)
     *       Restrict packet destination address
     *     - `dport` (string, optional)
     *       Restrict TCP/UDP destination port
     *     - `enable` (integer, optional)
     *       Flag to enable/disable a rule
     *     - `icmp-type` (string, optional)
     *       Specify icmp-type. Only valid if proto equals 'icmp' or 'icmpv6'/'ipv6-icmp'
     *     - `iface` (string, optional)
     *       Network interface name. You have to use network configuration key names for VMs and
     *       containers
     *     - `ipversion` (integer, optional)
     *       IP version (4 or 6) - automatically determined from source/dest addresses
     *     - `log` (string, optional) enum `emerg`, `alert`, `crit`, `err`, `warning`, `notice`, `info`, `debug`, `nolog`
     *       Log level for firewall rule
     *     - `macro` (string, optional)
     *       Use predefined standard macro
     *     - `pos` (integer, required)
     *       Rule position in the ruleset
     *     - `proto` (string, optional)
     *       IP protocol. You can use protocol names ('tcp'/'udp') or simple numbers, as defined
     *       in '/etc/protocols'
     *     - `source` (string, optional)
     *       Restrict packet source address
     *     - `sport` (string, optional)
     *       Restrict TCP/UDP source port
     *     - `type` (string, required)
     *       Rule type
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

    /**
     * Create new rule.
     *
     * HTTP POST `/cluster/sdn/vnets/{vnet}/firewall/rules`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/vnets/{vnet}/firewall/rules
     * Permissions:
     * Needs SDN.Allocate permissions on '/sdn/zones/<zone>/<vnet>'
     * User: `all`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `action` (string, required) pattern `[A-Za-z][A-Za-z0-9\-\_]+`
     *   Rule action ('ACCEPT', 'DROP', 'REJECT') or security group name.
     * - `comment` (string, optional) format `pve-fw-comment-spec`; typetext `<string>`
     *   Descriptive comment.
     * - `dest` (string, optional) format `pve-fw-addr-spec`; typetext `<string>`
     *   Restrict packet destination address. This can refer to a single IP address, an IP
     *   set ('+ipsetname') or an IP alias definition. You can also specify an address range
     *   like '20.34.101.207-201.3.9.99', or a list of IP addresses and networks (entries are
     *   separated by comma). Please do not mix IPv4 and IPv6 addresses inside such lists.
     * - `digest` (string, optional) typetext `<string>`
     *   Prevent changes if current configuration file has a different digest. This can be
     *   used to prevent concurrent modifications.
     * - `dport` (string, optional) format `pve-fw-dport-spec`; typetext `<string>`
     *   Restrict TCP/UDP destination port. You can use service names or simple numbers
     *   (0-65535), as defined in '/etc/services'. Port ranges can be specified with
     *   '\d+:\d+', for example '80:85', and you can use comma separated list to match
     *   several ports or ranges.
     * - `enable` (integer, optional) typetext `<integer> (0 - N)`; minimum 0
     *   Flag to enable/disable a rule.
     * - `icmp-type` (string, optional) format `pve-fw-icmp-type-spec`; typetext `<string>`
     *   Specify icmp-type. Only valid if proto equals 'icmp' or 'icmpv6'/'ipv6-icmp'.
     * - `iface` (string, optional) format `pve-iface`; typetext `<string>`
     *   Network interface name. You have to use network configuration key names for VMs and
     *   containers ('net\d+'). Host related rules can use arbitrary strings.
     * - `log` (string, optional) enum `emerg`, `alert`, `crit`, `err`, `warning`, `notice`, `info`, `debug`, `nolog`
     *   Log level for firewall rule.
     * - `macro` (string, optional) typetext `<string>`
     *   Use predefined standard macro.
     * - `pos` (integer, optional) typetext `<integer> (0 - N)`; minimum 0
     *   Update rule at position <pos>.
     * - `proto` (string, optional) format `pve-fw-protocol-spec`; typetext `<string>`
     *   IP protocol. You can use protocol names ('tcp'/'udp') or simple numbers, as defined
     *   in '/etc/protocols'.
     * - `source` (string, optional) format `pve-fw-addr-spec`; typetext `<string>`
     *   Restrict packet source address. This can refer to a single IP address, an IP set
     *   ('+ipsetname') or an IP alias definition. You can also specify an address range like
     *   '20.34.101.207-201.3.9.99', or a list of IP addresses and networks (entries are
     *   separated by comma). Please do not mix IPv4 and IPv6 addresses inside such lists.
     * - `sport` (string, optional) format `pve-fw-sport-spec`; typetext `<string>`
     *   Restrict TCP/UDP source port. You can use service names or simple numbers (0-65535),
     *   as defined in '/etc/services'. Port ranges can be specified with '\d+:\d+', for
     *   example '80:85', and you can use comma separated list to match several ports or
     *   ranges.
     * - `type` (string, required) enum `in`, `out`, `forward`, `group`
     *   Rule type.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function post(array $params = []): ?array
    {
        return $this->getPve()->getApi()->post($this->getPathAdditional(), $params);
    }

}
