<?php

namespace Proxmox\Api\Nodes\Node\Ceph\Cfg;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Db
 * @package Proxmox\Api\Nodes\Node\Ceph\Cfg
 */
class Db extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'db/');
    }

    /**
     * Get the Ceph configuration database.
     *
     * HTTP GET `/nodes/{node}/ceph/cfg/db`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/ceph/cfg/db
     * Permissions:
     * Check: `["perm", "/", ["Sys.Audit", "Datastore.Audit"], "any", 1]`
     * API tokens allowed: `1`
     * Protected: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `array`
     * - items:
     *   - type: `object`
     *   - properties:
     *     - `can_update_at_runtime` (boolean, required)
     *       Set if the value can be changed at runtime without restarting the affected daemons.
     *       Emitted as the integer 1/0 to match the existing PVE wire convention.
     *     - `level` (string, required) enum `basic`, `advanced`, `dev`
     *       Config level the entry is exposed at: 'basic' for operator-visible settings,
     *       'advanced' for tuning parameters, 'dev' for developer-only knobs.
     *     - `mask` (string, required)
     *       Match expression restricting the entry's scope; empty when the entry has no mask.
     *       Examples: 'host:foo', 'class:ssd'.
     *     - `name` (string, required)
     *       Config key name.
     *     - `section` (string, required)
     *       Ceph config section the entry applies to: 'global', a daemon type ('mon', 'osd',
     *       'mgr', 'mds', 'client'), or a specific daemon (e.g. 'osd.0', 'mon.<name>').
     *     - `value` (string, required)
     *       Configured value for the key (always serialised as a string by Ceph, regardless of
     *       the option's underlying type).
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

}
