<?php

namespace App\Modules\Shared;

use App\Enums\HttpMethod;

final readonly class Endpoint
{
    public function __construct(
        protected string $url,
        protected HttpMethod $method  = HttpMethod::GET
    ){}
    
    public function toArray(): array 
    {
        return [
            'url' => $this->url,
            'method' => $this->method
        ];
    }

    public static function get(string $url): self
    {
        return new self($url, HttpMethod::GET);
    }

    public static function post(string $url): self
    {
        return new self($url, HttpMethod::POST);
    }

    public static function put(string $url): self
    {
        return new self($url, HttpMethod::PUT);
    }

    public static function delete(string $url): self
    {
        return new self($url, HttpMethod::DELETE);
    }
    
}