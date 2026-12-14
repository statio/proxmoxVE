<?php
/*
 * @copyright 2021 Daniel Engelschalk <hello@mrkampf.com>
 */

namespace Proxmox\Api\Nodes\Node;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Execute
 * @package Proxmox\Api\Nodes\Node
 */
class Execute extends PVEPathClassBase
{
    /**
     * Init constructor.
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'execute/');
    }

    /**
     * Execute multiple commands in order, root only.
     *
     * `commands` is a required JSON encoded array of commands.
     * The PVE 9.3 API definition declares POST only.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/execute
     * @param array $params
     * @return array|null
     */
    public function post(array $params = []): ?array
    {
        return $this->getPve()->getApi()->post($this->getPathAdditional(), $params);
    }
}