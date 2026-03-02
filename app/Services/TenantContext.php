<?php

namespace App\Services;

class TenantContext
{
    /**
     * Create a new class instance.
     */
    protected ?int $companyId = null;

    public function setCompanyId(int $companyId): void
    {
        $this->companyId = $companyId;
    }

    public function getCompanyId(): ?int
    {
        return $this->companyId;
    }
}
