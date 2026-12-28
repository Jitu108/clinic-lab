<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Http\Middleware\AssignRequestId;
use Illuminate\Support\Str;
use Tests\TestCase;

class RequestIdTest extends TestCase
{
    public function test_every_response_gets_a_uuid_request_id(): void
    {
        $response = $this->getJson(route('api.health'));

        $response->assertOk()->assertHeader(AssignRequestId::HEADER);
        $this->assertTrue(Str::isUuid($response->headers->get(AssignRequestId::HEADER)));
    }

    public function test_a_request_id_sent_by_called_is_kept(): void
    {
        $this->getJson(route('api.health'), [AssignRequestId::HEADER => '1b-1234'])
            ->assertHeader(AssignRequestId::HEADER, '1b-1234');
    }

    public function test_404_responses_get_the_header_too(): void
    {
        $this->getJson('members/100', [AssignRequestId::HEADER => 'header-by-jitendra'])
            ->assertHeader(AssignRequestId::HEADER, 'header-by-jitendra');
    }
}
