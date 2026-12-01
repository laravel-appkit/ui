<?php

namespace AppKit\UI\Components;

use AppKit\UI\Attributes\Slot;
use AppKit\UI\Components\Concerns\IsModal;
use AppKit\UI\Facades\UI;

#[Slot('body', default: true)]
#[Slot('actions')]
class Modal extends BaseComponent
{
    use IsModal;

    /**
     * Create an instance of the component
     *
     * @param string $name
     * @param string $title
     */
    public function __construct(
        public string $name,
        public string $title,
    ) {
        UI::registerModal($this->name);

        // constructor promotion handles the rest
    }
}
