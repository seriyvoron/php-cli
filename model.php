<?php

class Model
{
    private $items = [];
    private $filePath;

    public function __construct(string $filePath = 'items.json')
    {
        $this->filePath = $filePath;
        $this->load();
    }

    public function getItems(): array
    {
        return $this->items;
    }

    public function addItem(string $item): void
    {
        $this->items[] = $item;
    }

    public function removeItem(int $index): bool
    {
        if (isset($this->items[$index])) {
            array_splice($this->items, $index, 1);
            return true;
        }
        return false;
    }

    public function save(): bool
    {
        $json = json_encode($this->items, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        return file_put_contents($this->filePath, $json) !== false;
    }

    public function load(): bool
    {
        if (!file_exists($this->filePath)) {
            // Инициализируем пустым списком
            $this->items = [];
            return false;
        }

        $json = file_get_contents($this->filePath);
        $data = json_decode($json, true);

        if (is_array($data)) {
            $this->items = $data;
            return true;
        }

        $this->items = [];
        return false;
    }
}

