<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ApiAuthenticationTest extends TestCase
{
    #[DataProvider('acceptHeaders')]
    public function test_unauthenticated_api_requests_return_json(array $headers): void
    {
        $this->get('/api/user', $headers)
            ->assertUnauthorized()
            ->assertExactJson(['message' => 'Unauthenticated.']);
    }

    public static function acceptHeaders(): array
    {
        return [
            'no Accept header' => [[]],
            'HTML' => [['Accept' => 'text/html']],
            'JSON' => [['Accept' => 'application/json']],
        ];
    }
}
