<?php

// Prints a Markdown table of the packages changed between two importmap.php files.
// Usage: php importmap-changes.php <old-importmap.php> <new-importmap.php>

$oldEntries = require $argv[1];
$newEntries = require $argv[2];

$describe = static fn (array $entry): string => $entry['version'] ?? $entry['path'] ?? '';

$updateType = static function (string $from, string $to): string {
    $fromParts = explode('.', $from);
    $toParts = explode('.', $to);

    return match (true) {
        ($fromParts[0] ?? '') !== ($toParts[0] ?? '') => '**major**',
        ($fromParts[1] ?? '') !== ($toParts[1] ?? '') => 'minor',
        default => 'patch',
    };
};

$rows = [];
foreach (array_unique([...array_keys($oldEntries), ...array_keys($newEntries)]) as $name) {
    $from = isset($oldEntries[$name]) ? $describe($oldEntries[$name]) : null;
    $to = isset($newEntries[$name]) ? $describe($newEntries[$name]) : null;

    $rows[$name] = match (true) {
        null === $from => ['', $to, 'added'],
        null === $to => [$from, '', 'removed'],
        $from !== $to => [$from, $to, $updateType($from, $to)],
        default => null,
    };
}

$rows = array_filter($rows);
ksort($rows);

echo "| Package | From | To | Update |\n";
echo "| --- | --- | --- | --- |\n";
foreach ($rows as $name => [$from, $to, $type]) {
    echo "| `{$name}` | {$from} | {$to} | {$type} |\n";
}
