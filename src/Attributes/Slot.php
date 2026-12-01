<?php

namespace AppKit\UI\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_CLASS | Attribute::IS_REPEATABLE)]
final class Slot
{
    public function __construct(
        public readonly string $name,
        public readonly bool $default = false,
    ) {

    }
}
