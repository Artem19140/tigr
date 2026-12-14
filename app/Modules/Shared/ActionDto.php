<?php

namespace App\Modules\Shared;

final readonly class ActionDto
{
    public function __construct(
        protected RuleResult $availability,
        protected Endpoint $endpoint
    ){}

    public function toArray(): array 
    {
        return [
            'availability' => $this->availability->toArray(),
            'endpoint' => $this->endpoint->toArray()
        ];
    }    

    public function isDisabled(): bool 
    {
        return $this->availability->isNotAvailable();
    }
    
}