<?php

namespace App\Exceptions;

use App\Enums\BusinessCode;

class BusinessException extends \Exception
{
    public function __construct(
        public BusinessCode $businessCode,
        public array $params = [],
        public string | null $context = null
    ) {
        parent::__construct($businessCode->value);
    }

    public function getBusinessCode(): BusinessCode 
    {
        return $this->businessCode;
    }
    

    public function getParams(): array 
    {
        return $this->params;
    }

    public function getContext(): string | null
    {
        return $this->context;
    }
    
    
}
