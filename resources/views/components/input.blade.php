{{ $wrapperElement->openingTag() }}
    @if (!empty($prefix))
        {{-- $prefixElement->renderWithContent($prefix) --}}
        <span class="flex select-none items-center pl-3 text-gray-500 sm:text-sm">{{ $prefix }}</span>
    @endif

    <input type="{{ $type }}" name="{{ $name }}" id="{{ $id }}" {{ $attributes }} />

    @if (!empty($postfix))
        {{-- $postfixElement->renderWithContent($postfix) --}}
        <span class="flex select-none items-center pr-3 text-gray-500 sm:text-sm">{{ $postfix }}</span>
    @endif
{{ $wrapperElement->closingTag() }}
