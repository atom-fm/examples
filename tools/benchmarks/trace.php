<?php

declare(strict_types=1);

// Loaded only by the two disposable copies created by profile.mjs.
final class BenchTrace
{
    private static array $stack = [];
    private static array $self = [];
    private static array $inclusive = [];
    private static array $counts = [];
    private static array $lookups = [];
    private static array $loads = [];

    public static function enter(string $name): void
    {
        self::$stack[] = [$name, hrtime(true), 0];
    }

    public static function leave(): void
    {
        $end = hrtime(true);
        [$name, $start, $children] = array_pop(self::$stack);
        $elapsed = $end - $start;
        $own = $elapsed - $children;
        $parent = count(self::$stack) - 1;
        if ($parent >= 0) {
            self::$stack[$parent][2] += $elapsed;
        }
        self::$self[$name] = (self::$self[$name] ?? 0) + $own;
        self::$inclusive[$name] = (self::$inclusive[$name] ?? 0) + $elapsed;
        self::$counts[$name] = (self::$counts[$name] ?? 0) + 1;
        if ($name === "autoload" || $name === "lookup") {
            while ($parent >= 0 && self::$stack[$parent][0] === "autoload") {
                --$parent;
            }
            $caller = self::$stack[$parent][0] ?? "other";
            if ($name === "lookup") {
                self::$lookups[$caller] = (self::$lookups[$caller] ?? 0) + 1;
            }
            self::$loads[$caller] = (self::$loads[$caller] ?? 0) + $own;
        }
    }

    public static function finish(): void
    {
        self::leave();
        if (self::$stack !== []) {
            throw new RuntimeException("Unbalanced trace");
        }
        $row = [
            "self" => self::$self, "inclusive" => self::$inclusive, "loads" => self::$loads, "lookups" => self::$lookups,
            "counts" => self::$counts, "files" => count(get_included_files()),
            "method" => $_SERVER["REQUEST_METHOD"], "status" => http_response_code(),
        ];
        file_put_contents(__DIR__ . "/trace.ndjson", json_encode($row, JSON_THROW_ON_ERROR) . PHP_EOL, FILE_APPEND);
    }
}

BenchTrace::enter("entry");
