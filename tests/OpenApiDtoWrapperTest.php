<?php

namespace App\Tests;

use ApiPlatform\Symfony\Bundle\Test\ApiTestCase;

class OpenApiDtoWrapperTest extends ApiTestCase
{
    protected static ?bool $alwaysBootKernel = true;

    public function testDtoGreetingPropertyIsSelfReferencingBug(): void
    {
        $response = self::createClient()->request('GET', '/api/docs', [
            'headers' => ['Accept' => 'application/vnd.openapi+json'],
        ]);

        $this->assertResponseIsSuccessful();
        $json = $response->toArray(false);

        $ref = $json['components']['schemas']['Greeting.GreetingOverviewDto.jsonld-Advanced']
        ['properties']['greeting']['$ref'];

        $this->assertSame(
            '#/components/schemas/Greeting.GreetingOverviewDto.jsonld-Advanced',
            $ref
        );
    }
}
