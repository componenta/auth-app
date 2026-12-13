<?php

declare(strict_types=1);

namespace Componenta\Auth\App\Attribute;

use Attribute;
use Componenta\DI\Resolver\Parameter\Request\ConstrainedRequestObjectSourceInterface;
use Componenta\Identity\IdentityInterface;

/** Injects the authenticated identity from the current PSR-7 request. */
#[Attribute(Attribute::TARGET_PARAMETER)]
final readonly class CurrentUser implements ConstrainedRequestObjectSourceInterface
{
    /** @param class-string|null $type */
    public function __construct(public ?string $type = null) {}

    /** @return class-string<IdentityInterface> */
    public function objectType(): string
    {
        return IdentityInterface::class;
    }

    /** @return class-string|null */
    public function requiredType(): ?string
    {
        return $this->type;
    }
}
