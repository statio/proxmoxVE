<?php

namespace Proxmox\Api\Cluster\Mapping;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Cluster\Mapping\Usb\Id;

/**
 * Class Usb
 * @package Proxmox\Api\Cluster\Mapping
 */
class Usb extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'usb/');
    }

    /**
     * Remove Hardware Mapping.
     *
     * Path `/cluster/mapping/usb/{id}`
     *
     * @param string $id Path parameter `{id}`.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/mapping/usb/{id}
     * @return Id
     */
    public function id(string $id): Id
    {
        return new Id($this->getPve(), $this->getPathAdditional() . $id . '/');
    }

    /**
     * List USB Hardware Mappings
     *
     * HTTP GET `/cluster/mapping/usb`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/mapping/usb
     * Permissions:
     * Only lists entries where you have 'Mapping.Modify', 'Mapping.Use' or 'Mapping.Audit'
     * permissions on '/mapping/usb/<id>'.
     * User: `all`
     * API tokens allowed: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `check-node` (string, optional) format `pve-node`; typetext `<string>`
     *   If given, checks the configurations on the given node for correctness, and adds
     *   relevant errors to the devices.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `array`
     * - items:
     *   - type: `object`
     *   - properties:
     *     - `description` (string, required)
     *       A description of the logical mapping.
     *     - `error` (unspecified, required)
     *       A list of errors when 'check_node' is given.
     *         A list of errors when 'check_node' is given.
     *       - items:
     *         - type: `object`
     *         - properties:
     *           - `message` (string, required)
     *             The message of the error
     *           - `severity` (string, required)
     *             The severity of the error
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
     * Create a new hardware mapping.
     *
     * HTTP POST `/cluster/mapping/usb`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/mapping/usb
     * Permissions:
     * Check: `["perm", "/mapping/usb", ["Mapping.Modify"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `description` (string, optional) typetext `<string>`
     *   Description of the logical USB device.
     * - `id` (string, required) format `pve-configid`; typetext `<string>`
     *   The ID of the logical USB mapping.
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
