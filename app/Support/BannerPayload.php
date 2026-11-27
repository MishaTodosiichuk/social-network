<?php

namespace App\Support;

use Throwable;

final readonly class BannerPayload
{
    public function __construct(
        public string $id,
        public string $type,
        public string $title,
        public string $message,
    ) {}

    public static function success(string $title, string $message): self
    {
        return new self(
            id: uniqid('banner_', true),
            type: 'success',
            title: $title,
            message: $message,
        );
    }

    public static function error(string $title, string $message): self
    {
        return new self(
            id: uniqid('banner_', true),
            type: 'error',
            title: $title,
            message: $message,
        );
    }

    public static function fromThrowable(Throwable $exception, string $fallbackMessage, string $title = 'Update failed'): self
    {
        $message = $exception->getMessage() !== '' ? $exception->getMessage() : $fallbackMessage;

        return self::error($title, $message);
    }

    /**
     * @return array{id: string, type: string, title: string, message: string}
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'title' => $this->title,
            'message' => $this->message,
        ];
    }
}
