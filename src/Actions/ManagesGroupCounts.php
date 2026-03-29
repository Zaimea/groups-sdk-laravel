<?php

declare(strict_types=1);

namespace ZWS\Groups\SDK\Actions;

use ZWS\Groups\SDK\Resources\Count;

trait ManagesGroupCounts
{
    /**
     * Get Employees counted.
     *
     * @return \ZWS\Groups\SDK\Resources\Count
     */
    public function countEmployees()
    {
        return new Count(
            $this->get("count/employees"), $this
        );
    }

    /**
     * Get Groups counted.
     *
     * @return \ZWS\Groups\SDK\Resources\Count
     */
    public function countGroups()
    {
        return new Count(
            $this->get("count/groups"), $this
        );
    }
    
    /**
     * Get Hours counted.
     *
     * @return \ZWS\Groups\SDK\Resources\Count
     */
    public function countHours()
    {
        return new Count(
            $this->get("count/hours"), $this
        );
    }
}