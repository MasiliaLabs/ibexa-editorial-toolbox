<?php

declare(strict_types=1);

namespace Masilia\Contracts\EditorialToolbox\Block;

final readonly class BlockDescriptor
{
    public function __construct(
        public int $id,
        public string $name,
        public string $contentTypeIdentifier,
        public string $contentTypeName,
        public bool $enabled,
    ) {
    }

    /**
     * @return array{id: int, name: string, content_type: string, content_type_name: string, enabled: bool}
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'content_type' => $this->contentTypeIdentifier,
            'content_type_name' => $this->contentTypeName,
            'enabled' => $this->enabled,
        ];
    }
}
