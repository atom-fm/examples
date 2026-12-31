<?php

declare(strict_types=1);

namespace CatalogueData;

use Composer\InstalledVersions;
use PDO;
use RuntimeException;

final class Products
{
    private readonly PDO $db;

    /** @var list<Product>|null */
    private ?array $items = null;

    public function __construct()
    {
        $file = getenv("CATALOGUE_DATABASE");
        if ($file === false || $file === "") {
            $storage = InstalledVersions::getRootPackage()["install_path"] . "/storage";
            if (!is_dir($storage) && !mkdir($storage, 0775, true) && !is_dir($storage)) {
                throw new RuntimeException("Could not create catalogue storage.");
            }
            $file = $storage . "/catalogue.sqlite";
        }
        $this->db = new PDO("sqlite:" . $file, options: [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_TIMEOUT => 5,
        ]);

        if (!$this->hasTable()) {
            // Another request may have finished setup while we waited for the write lock.
            $this->db->exec("BEGIN IMMEDIATE");
            try {
                if (!$this->hasTable()) {
                    $this->db->exec(file_get_contents(__DIR__ . "/../schema.sql"));
                }
                $this->db->exec("COMMIT");
            } catch (\Throwable $error) {
                $this->db->exec("ROLLBACK");
                throw $error;
            }
        }
    }

    private function hasTable(): bool
    {
        return (bool) $this->db->query("SELECT 1 FROM sqlite_master WHERE type = 'table' AND name = 'product'")->fetchColumn();
    }

    /** @return list<Product> */
    public function all(): array
    {
        return $this->items ??= $this->db
            ->query("SELECT id, name, description, price_cents FROM product ORDER BY id DESC")
            ->fetchAll(PDO::FETCH_FUNC, static fn (...$fields) => new Product(...$fields));
    }

    public function find(int $id): ?Product
    {
        $query = $this->db->prepare("SELECT id, name, description, price_cents FROM product WHERE id = ?");
        $query->execute([$id]);
        $row = $query->fetch(PDO::FETCH_NUM);
        return $row === false ? null : new Product(...$row);
    }

    public function save(?int $id, string $name, string $description, int $cents): void
    {
        if ($id === null) {
            $query = $this->db->prepare("INSERT INTO product (name, description, price_cents) VALUES (?, ?, ?)");
            $query->execute([$name, $description, $cents]);
        } else {
            $query = $this->db->prepare("UPDATE product SET name = ?, description = ?, price_cents = ? WHERE id = ?");
            $query->execute([$name, $description, $cents, $id]);
            if (!$query->rowCount()) {
                throw new RuntimeException("Product no longer exists.");
            }
        }
        $this->items = null;
    }

    public function delete(int $id): void
    {
        $query = $this->db->prepare("DELETE FROM product WHERE id = ?");
        $query->execute([$id]);
        $this->items = null;
    }
}
