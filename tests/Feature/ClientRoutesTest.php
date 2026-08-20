<?php

namespace Tests\Feature;

use App\Models\PropertyRequest;
use Tests\TestCase;

class ClientRoutesTest extends TestCase
{
    public function test_client_routes_are_registered_with_standardized_names(): void
    {
        $this->assertSame(url('/client/dashboard'), route('client.dashboard'));
        $this->assertSame(url('/client/browse'), route('client.browse'));
        $this->assertSame(url('/client/properties/1'), route('client.properties.show', ['property' => 1]));
        $this->assertSame(url('/client/properties/1/rent'), route('client.properties.rent', ['property' => 1]));
        $this->assertSame(url('/client/properties/1/request'), route('client.properties.request.store', ['property' => 1]));
    }

    public function test_property_request_model_uses_the_existing_database_table(): void
    {
        $this->assertSame('property__requests', (new PropertyRequest())->getTable());
    }
}
