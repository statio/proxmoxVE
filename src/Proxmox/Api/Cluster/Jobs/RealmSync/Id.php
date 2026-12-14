<?php

namespace Proxmox\Api\Cluster\Jobs\RealmSync;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Id
 * @package Proxmox\Api\Cluster\Jobs\RealmSync
 */
class Id extends PVEPathClassBase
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
     * Delete realm-sync job definition.
     *
     * HTTP DELETE `/cluster/jobs/realm-sync/{id}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/jobs/realm-sync/{id}
     * Permissions:
     * Check: `["perm", "/", ["Sys.Modify"]]`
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
     * Read realm-sync job definition.
     *
     * HTTP GET `/cluster/jobs/realm-sync/{id}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/jobs/realm-sync/{id}
     * Permissions:
     * Check: `["perm", "/", ["Sys.Audit"]]`
     * API tokens allowed: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `object`
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

    /**
     * Create new realm-sync job.
     *
     * HTTP POST `/cluster/jobs/realm-sync/{id}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/jobs/realm-sync/{id}
     * Permissions:
     * 'Realm.AllocateUser' on '/access/realm/<realm>' and 'User.Modify' permissions to
     * '/access/groups/'.
     * Check: `["and", ["perm", "/access/realm/{realm}", ["Realm.AllocateUser"]], ["perm", "/access/groups", ["User.Modify"]]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `comment` (string, optional) typetext `<string>`
     *   Description for the Job.
     * - `enable-new` (boolean, optional) default `"1"`; typetext `<boolean>`
     *   Enable newly synced users immediately.
     * - `enabled` (boolean, optional) default `1`; typetext `<boolean>`
     *   Determines if the job is enabled.
     * - `realm` (string, optional) format `pve-realm`; typetext `<string>`
     *   Authentication domain ID
     * - `remove-vanished` (string, optional) default `"none"`; typetext `([acl];[properties];[entry])|none`; pattern `(?:(?:(?:acl|properties|entry);)*(?:acl|properties|entry))|none`
     *   A semicolon-separated list of things to remove when they or the user vanishes during
     *   a sync. The following values are possible: 'entry' removes the user/group when not
     *   returned from the sync. 'properties' removes the set properties on existing
     *   user/group that do not appear in the source (even custom ones). 'acl' removes acls
     *   when the user/group is not returned from the sync. Instead of a list it also can be
     *   'none' (the default).
     * - `schedule` (string, required) format `pve-calendar-event`; typetext `<string>`
     *   Backup schedule. The format is a subset of `systemd` calendar events.
     * - `scope` (string, optional) enum `users`, `groups`, `both`
     *   Select what to sync.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function post(array $params = []): ?array
    {
        return $this->getPve()->getApi()->post($this->getPathAdditional(), $params);
    }

    /**
     * Update realm-sync job definition.
     *
     * HTTP PUT `/cluster/jobs/realm-sync/{id}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/jobs/realm-sync/{id}
     * Permissions:
     * 'Realm.AllocateUser' on '/access/realm/<realm>' and 'User.Modify' permissions to
     * '/access/groups/'.
     * Check: `["and", ["perm", "/access/realm/{realm}", ["Realm.AllocateUser"]], ["perm", "/access/groups", ["User.Modify"]]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `comment` (string, optional) typetext `<string>`
     *   Description for the Job.
     * - `delete` (string, optional) format `pve-configid-list`; typetext `<string>`
     *   A list of settings you want to delete.
     * - `enable-new` (boolean, optional) default `"1"`; typetext `<boolean>`
     *   Enable newly synced users immediately.
     * - `enabled` (boolean, optional) default `1`; typetext `<boolean>`
     *   Determines if the job is enabled.
     * - `remove-vanished` (string, optional) default `"none"`; typetext `([acl];[properties];[entry])|none`; pattern `(?:(?:(?:acl|properties|entry);)*(?:acl|properties|entry))|none`
     *   A semicolon-separated list of things to remove when they or the user vanishes during
     *   a sync. The following values are possible: 'entry' removes the user/group when not
     *   returned from the sync. 'properties' removes the set properties on existing
     *   user/group that do not appear in the source (even custom ones). 'acl' removes acls
     *   when the user/group is not returned from the sync. Instead of a list it also can be
     *   'none' (the default).
     * - `schedule` (string, required) format `pve-calendar-event`; typetext `<string>`
     *   Backup schedule. The format is a subset of `systemd` calendar events.
     * - `scope` (string, optional) enum `users`, `groups`, `both`
     *   Select what to sync.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function put(array $params = []): ?array
    {
        return $this->getPve()->getApi()->put($this->getPathAdditional(), $params);
    }

}
