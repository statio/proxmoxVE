<?php

namespace Proxmox\Api\Nodes\Node;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class QueryUrlMetadata
 * @package Proxmox\Api\Nodes\Node
 */
class QueryUrlMetadata extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'query-url-metadata/');
    }

    /**
     * Query metadata of an URL: file size, file name and mime type.
     *
     * HTTP GET `/nodes/{node}/query-url-metadata`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/query-url-metadata
     * Permissions:
     * Check: `["or", ["perm", "/", ["Sys.Audit", "Sys.Modify"]], ["perm", "/nodes/{node}", ["Sys.AccessNetwork"]]]`
     * API tokens allowed: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `url` (string, required) pattern `https?://.*`
     *   The URL to query the metadata from.
     * - `verify-certificates` (boolean, optional) default `1`; typetext `<boolean>`
     *   If false, no SSL/TLS certificates will be verified.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `object`
     * - properties:
     *   - `filename` (string, optional)
     *   - `mimetype` (string, optional)
     *   - `size` (integer, optional)
     */
    public function get(array $params = []): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional(), $params);
    }

}
