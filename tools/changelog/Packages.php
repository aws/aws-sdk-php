<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tools\Changelog;

/**
 * The split packages listed in tools/split/packages.map.
 *
 * @internal
 */
final class Packages
{
    /**
     * @param array<string, string> $directories Source directory under src,
     *     keyed by short package name.
     */
    private function __construct(private readonly array $directories) {}

    /**
     * Reads the text of a split map. Each row is
     * "<src-subdir> <composer-name> <repo-slug>"; the short name is the
     * composer name without its vendor.
     */
    public static function fromMap(string $map): self
    {
        $directories = [];
        foreach (\explode("\n", $map) as $line) {
            $line = \trim($line);
            if ($line === '' || $line[0] === '#') {
                continue;
            }

            $columns = \preg_split('/\s+/', $line) ?: [];
            if (\count($columns) < 2 || !\str_contains($columns[1], '/')) {
                throw new \InvalidArgumentException("Invalid split map row: {$line}");
            }

            $directories[\explode('/', $columns[1], 2)[1]] = $columns[0];
        }

        return new self($directories);
    }

    /**
     * @return list<string> The short package names.
     */
    public function names(): array
    {
        return \array_keys($this->directories);
    }

    /**
     * The path of the package directory, relative to the repository root.
     */
    public function directory(string $name): string
    {
        return 'src/' . ($this->directories[$name]
            ?? throw new \InvalidArgumentException("Unknown package {$name}"));
    }
}
