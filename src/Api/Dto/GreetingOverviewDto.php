<?php

namespace App\Api\Dto;

use App\Api\Resource\Greeting;
use Symfony\Component\Serializer\Attribute as Serializer;

class GreetingOverviewDto
{
    public function __construct(
        #[Serializer\Groups(['Advanced'])]
        public Greeting $greeting,

        #[Serializer\Groups(['Advanced'])]
        public int $viewCount,
    ) {
    }
}
