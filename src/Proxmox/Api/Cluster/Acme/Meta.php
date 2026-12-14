<?php

namespace Proxmox\Api\Cluster\Acme;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Meta
 * @package Proxmox\Api\Cluster\Acme
 */
class Meta extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'meta/');
    }

    /**
     * Retrieve ACME Directory Meta Information
     *
     * HTTP GET `/cluster/acme/meta`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/acme/meta
     * Permissions:
     * Check: `["perm", "/nodes/{node}", ["Sys.Audit"]]`
     * API tokens allowed: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `directory` (string, optional) default `"https://acme-v02.api.letsencrypt.org/directory"`; pattern `^https?://.*`
     *   URL of ACME CA directory endpoint.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `object`
     * - properties:
     *   - `caaIdentities` (array, optional)
     *     Hostnames referring to the ACME servers.
     *     - type: `array`
     *       Hostnames referring to the ACME servers.
     *     - items:
     *       - type: `string`
     *   - `externalAccountRequired` (boolean, optional)
     *     EAB Required
     *   - `termsOfService` (string, optional)
     *     ACME TermsOfService URL.
     *   - `website` (string, optional)
     *     URL to more information about the ACME server.
     */
    public function get(array $params = []): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional(), $params);
    }

}
