<?php

namespace Proxmox\Api\Nodes\Node\San\Iscsi;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Target
 * @package Proxmox\Api\Nodes\Node\San\Iscsi
 */
class Target extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'target/');
    }

    /**
     * List iSCSI targets and their sessions and devices.
     *
     * HTTP GET `/nodes/{node}/san/iscsi/target`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/san/iscsi/target
     * Permissions:
     * Check: `["or", ["perm", "/nodes/{node}", ["Sys.Audit"]], ["perm", "/storage", ["Datastore.Allocate"]]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `array`
     * - items:
     *   - type: `object`
     *   - properties:
     *     - `devices` (array, required)
     *       The block devices of the session.
     *       - type: `array`
     *         The block devices of the session.
     *       - items:
     *         - type: `object`
     *         - properties:
     *           - `devpath` (string, required)
     *             The block device path.
     *           - `lun` (integer, required)
     *             The LUN number.
     *     - `kernel-state` (string, optional)
     *       The kernel session state.
     *     - `portal` (string, required)
     *       The portal address and port.
     *     - `session-id` (integer, optional)
     *       The kernel session ID.
     *     - `state` (string, required) enum `logged-in`, `recovering`, `failed`, `not-connected`, `unknown`
     *       The connection state.
     *     - `target` (string, required)
     *       The target IQN.
     *     - `used-by-storage` (string, optional)
     *       An iSCSI storage using the target.
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

}
