<?php

namespace Proxmox\Api\Nodes\Node;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class QueryOciRepoTags
 * @package Proxmox\Api\Nodes\Node
 */
class QueryOciRepoTags extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'query-oci-repo-tags/');
    }

    /**
     * List all tags for an OCI repository reference.
     *
     * HTTP GET `/nodes/{node}/query-oci-repo-tags`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/query-oci-repo-tags
     * Permissions:
     * Check: `["perm", "/nodes/{node}", ["Sys.AccessNetwork"]]`
     * API tokens allowed: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `reference` (string, required) pattern `^(?:(?:[a-zA-Z\d]|[a-zA-Z\d][a-zA-Z\d-]*[a-zA-Z\d])(?:\.(?:[a-zA-Z\d]|[a-zA-Z\d][a-zA-Z\d-]*[a-zA-Z\d]))*(?::\d+)?/)?[a-z\d]+(?:(?:[._]|__|[-]*)[a-z\d]+)*(?:/[a-z\d]+(?:(?:[._]|__|[-]*)[a-z\d]+)*)*$`
     *   The reference to the repository to query tags from.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `array`
     * - items:
     *   - type: `string`
     */
    public function get(array $params = []): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional(), $params);
    }

}
