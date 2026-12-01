<?php

namespace AppKit\UI;

use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;

class ElementAttributeBag implements Htmlable
{
    private ComponentBuilder $componentBuilder;

    public function __construct(protected string $element, protected ?string $tag)
    {

    }

    public function setComponentBuilder(ComponentBuilder $componentBuilder): self
    {
        $this->componentBuilder = $componentBuilder;

        return $this;
    }

    public function attributes(): array
    {
        return $this->componentBuilder->getAttributeBag($this->element)->getAttributes();
    }

    public function openingTag()
    {
        return new HtmlString('<' . $this->tag . ' ' . $this->__toString() . '>');
    }

    public function closingTag()
    {
        return new HtmlString('</' . $this->tag . '>');
    }

    public function __toString(): string
    {
        return $this->componentBuilder->getAttributeBag($this->element)->__toString();
    }

    public function toHtml(): string
    {
        return $this->__toString();
    }
}
