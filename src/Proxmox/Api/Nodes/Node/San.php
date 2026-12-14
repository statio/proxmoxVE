<?php

namespace Proxmox\Api\Nodes\Node;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Nodes\Node\San\Iscsi;
use Proxmox\Api\Nodes\Node\San\Nvmeof;
use Proxmox\Api\Nodes\Node\San\Luns;

/**
 * Class San
 * @package Proxmox\Api\Nodes\Node
 */
class San extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'san/');
    }

    /**
     * Node iSCSI index.
     *
     * Path `/nodes/{node}/san/iscsi`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/san/iscsi
     * @return Iscsi
     */
    public function iscsi(): Iscsi
    {
        return new Iscsi($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Node NVMe over Fabrics index.
     *
     * Path `/nodes/{node}/san/nvmeof`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/san/nvmeof
     * @return Nvmeof
     */
    public function nvmeof(): Nvmeof
    {
        return new Nvmeof($this->getPve(), $this->getPathAdditional());
    }

    /**
     * List the SAN LUNs of the node with their paths and cached usage.
     *
     * Path `/nodes/{node}/san/luns`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/san/luns
     * @return Luns
     */
    public function luns(): Luns
    {
        return new Luns($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Directory index.
     *
     * HTTP GET `/nodes/{node}/san`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/san
     * Permissions:
     * User: `all`
     * API tokens allowed: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `array`
     * - items:
     *   - type: `object`
     *   - properties:
     *     - `name` (string, required)
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

}
