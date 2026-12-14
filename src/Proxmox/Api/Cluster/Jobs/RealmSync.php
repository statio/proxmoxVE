<?php

namespace Proxmox\Api\Cluster\Jobs;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Cluster\Jobs\RealmSync\Id;

/**
 * Class RealmSync
 * @package Proxmox\Api\Cluster\Jobs
 */
class RealmSync extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'realm-sync/');
    }

    /**
     * Delete realm-sync job definition.
     *
     * Path `/cluster/jobs/realm-sync/{id}`
     *
     * @param string $id Path parameter `{id}`.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/jobs/realm-sync/{id}
     * @return Id
     */
    public function id(string $id): Id
    {
        return new Id($this->getPve(), $this->getPathAdditional() . $id . '/');
    }

    /**
     * List configured realm-sync-jobs.
     *
     * HTTP GET `/cluster/jobs/realm-sync`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/jobs/realm-sync
     * Permissions:
     * Check: `["perm", "/", ["Sys.Audit"]]`
     * API tokens allowed: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `array`
     * - items:
     *   - type: `object`
     *   - properties:
     *     - `comment` (string, optional)
     *       A comment for the job.
     *     - `enabled` (boolean, required)
     *       If the job is enabled or not.
     *     - `id` (string, required)
     *       The ID of the entry.
     *     - `last-run` (integer, optional)
     *       Last execution time of the job in seconds since the beginning of the UNIX epoch
     *     - `next-run` (integer, optional)
     *       Next planned execution time of the job in seconds since the beginning of the UNIX
     *       epoch.
     *     - `realm` (string, required) format `pve-realm`
     *       Authentication domain ID
     *     - `remove-vanished` (string, optional) default `"none"`; typetext `([acl];[properties];[entry])|none`; pattern `(?:(?:(?:acl|properties|entry);)*(?:acl|properties|entry))|none`
     *       A semicolon-separated list of things to remove when they or the user vanishes during
     *       a sync. The following values are possible: 'entry' removes the user/group when not
     *       returned from the sync. 'properties' removes the set properties on existing
     *       user/group that do not appear in the source (even custom ones). 'acl' removes acls
     *       when the user/group is not returned from the sync. Instead of a list it also can be
     *       'none' (the default).
     *     - `schedule` (string, required)
     *       The configured sync schedule.
     *     - `scope` (string, optional) enum `users`, `groups`, `both`
     *       Select what to sync.
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

}
