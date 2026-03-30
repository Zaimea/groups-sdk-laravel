<?php

declare(strict_types=1);

namespace ZWS\Groups\SDK\Resources;

class Medical extends Resource
{
    /**
     * The id of the group.
     *
     * @var int
     */
    public $groupId;

    /**
     * Get a specific medical record from the group.
     *
     * @param int $medicalId
     * @return void
     */
    public function medical(int $medicalId)
    {
        $this->sdk->medical($this->groupId, $medicalId);
    }

    /**
     * Read the group medical records paginated.
     *
     * @param array $filters
     * @param int $page
     * @return void
     */
    public function medicals(array $filters = [], int $page = 1)
    {
        $this->sdk->medicals($this->groupId, $filters, $page);
    }

    /**
     * Delete the given group medical record.
     *
     * @param  int  $medicalId
     * @return void
     */
    public function deleteMedical(int $medicalId)
    {
        $this->sdk->deleteMedical($this->groupId, $medicalId);
    }
}