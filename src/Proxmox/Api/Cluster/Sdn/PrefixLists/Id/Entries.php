<?php

namespace Proxmox\Api\Cluster\Sdn\PrefixLists\Id;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Cluster\Sdn\PrefixLists\Id\Entries\UrlSeq;

/**
 * Class Entries
 * @package Proxmox\Api\Cluster\Sdn\PrefixLists\Id
 */
class Entries extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'entries/');
    }

    /**
     * Delete Prefix List Entry
     *
     * Path `/cluster/sdn/prefix-lists/{id}/entries/{url_seq}`
     *
     * @param string $urlSeq Path parameter `{url_seq}`.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/prefix-lists/{id}/entries/{url_seq}
     * @return UrlSeq
     */
    public function urlSeq(string $urlSeq): UrlSeq
    {
        return new UrlSeq($this->getPve(), $this->getPathAdditional() . $urlSeq . '/');
    }

    /**
     * List Prefix List Entries
     *
     * HTTP GET `/cluster/sdn/prefix-lists/{id}/entries`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/prefix-lists/{id}/entries
     * Permissions:
     * Check: `["perm", "/sdn/prefix-lists/{id}", ["SDN.Audit"]]`
     * API tokens allowed: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `array`
     * - items:
     *   - type: `object`
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

    /**
     * Create Prefix List Entry
     *
     * HTTP POST `/cluster/sdn/prefix-lists/{id}/entries`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/prefix-lists/{id}/entries
     * Permissions:
     * Check: `["perm", "/sdn/prefix-lists/{id}", ["SDN.Allocate"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `action` (string, required) enum `permit`, `deny`
     * - `ge` (integer, optional) typetext `<integer> (0 - 128)`; minimum 0; maximum 128
     * - `le` (integer, optional) typetext `<integer> (0 - 128)`; minimum 0; maximum 128
     * - `lock-token` (string, optional) typetext `<string>`
     *   the token for unlocking the global SDN configuration
     * - `prefix` (string, required) format `FullRangeCIDR`; typetext `<string>`
     * - `seq` (integer, optional) typetext `<integer> (1 - 4294967295)`; minimum 1; maximum 4294967295
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function post(array $params = []): ?array
    {
        return $this->getPve()->getApi()->post($this->getPathAdditional(), $params);
    }

}
