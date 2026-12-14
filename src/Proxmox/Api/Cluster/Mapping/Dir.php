<?php

namespace Proxmox\Api\Cluster\Mapping;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Cluster\Mapping\Dir\Id;

/**
 * Class Dir
 * @package Proxmox\Api\Cluster\Mapping
 */
class Dir extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'dir/');
    }

    /**
     * Remove directory mapping.
     *
     * Path `/cluster/mapping/dir/{id}`
     *
     * @param string $id Path parameter `{id}`.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/mapping/dir/{id}
     * @return Id
     */
    public function id(string $id): Id
    {
        return new Id($this->getPve(), $this->getPathAdditional() . $id . '/');
    }

    /**
     * List directory mapping
     *
     * HTTP GET `/cluster/mapping/dir`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/mapping/dir
     * Permissions:
     * Only lists entries where you have 'Mapping.Modify', 'Mapping.Use' or 'Mapping.Audit'
     * permissions on '/mapping/dir/<id>'.
     * User: `all`
     * API tokens allowed: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `check-node` (string, optional) format `pve-node`; typetext `<string>`
     *   If given, checks the configurations on the given node for correctness, and adds
     *   relevant diagnostics for the directory to the response.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `array`
     * - items:
     *   - type: `object`
     *   - properties:
     *     - `checks` (array, optional)
     *       A list of checks, only present if 'check-node' is set.
     *       - type: `array`
     *         A list of checks, only present if 'check-node' is set.
     *       - items:
     *         - type: `object`
     *         - properties:
     *           - `message` (string, required)
     *             The message of the error
     *           - `severity` (string, required) enum `warning`, `error`
     *             The severity of the error
     *     - `description` (string, required)
     *       A description of the logical mapping.
     *     - `id` (string, required)
     *       The logical ID of the mapping.
     *     - `map` (array, required)
     *       The entries of the mapping.
     *       - type: `array`
     *         The entries of the mapping.
     *       - items:
     *         - type: `string`
     */
    public function get(array $params = []): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional(), $params);
    }

    /**
     * Create a new directory mapping.
     *
     * HTTP POST `/cluster/mapping/dir`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/mapping/dir
     * Permissions:
     * Check: `["perm", "/mapping/dir", ["Mapping.Modify"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `description` (string, optional) typetext `<string>`
     *   Description of the directory mapping
     * - `id` (string, required) format `pve-configid`; typetext `<string>`
     *   The ID of the directory mapping
     * - `map` (array, required) typetext `<array>`
     *   A list of maps for the cluster nodes.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function post(array $params = []): ?array
    {
        return $this->getPve()->getApi()->post($this->getPathAdditional(), $params);
    }

}
