<?php

declare(strict_types=1);

namespace think;

/**
 * Minimal stand-in for think\Config.
 */
class Config
{
    /** @var array<string, mixed> */
    private array $items = [];

    public function __construct(array $items = [])
    {
        $this->items = $items;
    }

    /**
     * @return mixed
     */
    public function get(string $key, $default = null)
    {
        return $this->items[$key] ?? $default;
    }

    public function set(array $config, ?string $name = null): void
    {
        if ($name === null || $name === '') {
            $this->items = \array_merge($this->items, \array_change_key_case($config));
            return;
        }
        $this->items[$name] = \array_merge($this->items[$name] ?? [], $config);
    }
}
