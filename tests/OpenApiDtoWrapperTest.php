<?php

namespace App\Tests;

use ApiPlatform\Symfony\Bundle\Test\ApiTestCase;

class OpenApiDtoWrapperTest extends ApiTestCase
{
    protected static ?bool $alwaysBootKernel = true;

    public function testOpenApiDocumentationContainsSelfReferencingRefBug(): void
    {
        self::bootKernel();

        $response = self::createClient()->request('GET', '/api/docs', ['headers' => ['Accept' => 'application/vnd.openapi+json']]);
        $this->assertResponseIsSuccessful();
        $json = $response->toArray();

        $this->assertArrayHasKey('Greeting', $json['components']['schemas']);
        $this->assertArrayHasKey('id', $json['components']['schemas']['Greeting']['properties']);
        $this->assertArrayHasKey('Greeting.GreetingOverviewDto.jsonld-Advanced', $json['components']['schemas']);
        $this->assertArrayHasKey('greeting', $json['components']['schemas']['Greeting.GreetingOverviewDto.jsonld-Advanced']['properties']);
        // This assertion demonstrates the bug: greeting references the DTO schema itself.
        $this->assertEquals(['$ref' => '#/components/schemas/Greeting.GreetingOverviewDto.jsonld-Advanced'], $json['components']['schemas']['Greeting.GreetingOverviewDto.jsonld-Advanced']['properties']['greeting']);
    }
}
