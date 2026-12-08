<?php

namespace App\Modules\Shared;

final readonly class ActionDto
{
    public function __construct(
        protected bool $visible,
        protected RuleResult $availability,
        protected Endpoint $endpoint
    ){}

    public function isVisible(): bool 
    {
        return $this->isVisible();
    }

    public function toArray(): array 
    {
        return [
            'availability' => $this->availability->toArray(),
            'endpoint' => $this->endpoint->toArray()
        ];
    }    
}