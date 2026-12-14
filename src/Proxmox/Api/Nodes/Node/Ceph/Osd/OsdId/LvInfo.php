<?php

namespace Proxmox\Api\Nodes\Node\Ceph\Osd\OsdId;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class LvInfo
 * @package Proxmox\Api\Nodes\Node\Ceph\Osd\OsdId
 */
class LvInfo extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'lv-info/');
    }

    /**
     * Get OSD volume details
     *
     * HTTP GET `/nodes/{node}/ceph/osd/{osdid}/lv-info`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/ceph/osd/{osdid}/lv-info
     * Permissions:
     * Check: `["perm", "/", ["Sys.Audit"], "any", 1]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `type` (string, optional) default `"block"`; enum `block`, `db`, `wal`
     *   OSD device type
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `object`
     * - properties:
     *   - `creation_time` (string, required)
     *     Creation time as reported by `lvs`.
     *   - `lv_name` (string, required)
     *     Name of the logical volume (LV).
     *   - `lv_path` (string, required)
     *     Path to the logical volume (LV).
     *   - `lv_size` (integer, required)
     *     Size of the logical volume (LV).
     *   - `lv_uuid` (string, required)
     *     UUID of the logical volume (LV).
     *   - `vg_name` (string, required)
     *     Name of the volume group (VG).
     */
    public function get(array $params = []): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional(), $params);
    }

}
