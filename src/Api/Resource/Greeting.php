<?php

namespace App\Api\Resource;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\Post;
use App\Api\Dto\GreetingOverviewDto;
use Symfony\Component\Serializer\Attribute as Serializer;
use Symfony\Component\Validator\Constraints as Assert;

#[ApiResource(
    normalizationContext: ['groups' => ['Simple']],
    operations: [
        new Get(
            output: GreetingOverviewDto::class,
            normalizationContext: ['groups' => ['Advanced']],
        ),
        new Post(),
    ],
)]
class Greeting
{
    #[Serializer\Groups(['Simple', 'Advanced'])]
    public ?int $id = null;

    /**
     * A nice person.
     */
    #[Assert\NotBlank]
    #[Serializer\Groups(['Simple', 'Advanced'])]
    public string $name = '';
}
