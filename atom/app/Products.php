<?php

declare(strict_types=1);

namespace App;

use Atom\Session\SessionInterface;

final readonly class Products
{
    public function __construct(private SessionInterface $session) {}

    /** @return array<int, object> */
    public function all(): array
    {
        return $this->session->get("products", [
            1 => (object) ["id" => 1, "name" => "Steel ruler", "description" => "30 cm workshop ruler", "price_cents" => 895],
            2 => (object) ["id" => 2, "name" => "Claw hammer", "description" => "Ash handle", "price_cents" => 1995],
        ]);
    }

    public function save(?int $id, string $name, string $description, int $cents): void
    {
        $items = $this->all();
        $id ??= max(array_keys($items ?: [0])) + 1;
        $items[$id] = (object) ["id" => $id, "name" => $name, "description" => $description, "price_cents" => $cents];
        $this->session->put("products", $items);
    }

    public function delete(int $id): void
    {
        $items = $this->all();
        unset($items[$id]);
        $this->session->put("products", $items);
    }
}
