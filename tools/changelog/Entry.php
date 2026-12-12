<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tools\Changelog;

/**
 * One change described by a file in .changes/nextrelease, or by an item in a
 * .changes/<version> file.
 *
 * @internal
 */
final class Entry
{
    /**
     * The accepted types, in the order a release lists them, with the
     * heading each one gets.
     */
    public const TYPES = [
        'breaking' => 'Breaking changes',
        'feature' => 'Features',
        'enhancement' => 'Enhancements',
        'api-change' => 'API changes',
        'bugfix' => 'Bug fixes',
        'docs' => 'Documentation',
        'misc' => 'Miscellaneous'
    ];

    /** The package name that stands for every package. */
    public const ALL_PACKAGES = '*';

    /**
     * @param list<string> $packages Short package names, or ["*"].
     */
    private function __construct(
        public readonly string $type,
        public readonly array $packages,
        public readonly string $description
    ) {
    }

    /**
     * Decodes and validates the JSON text of one entry file.
     *
     * @param list<string> $knownPackages Short names from the split map.
     * @throws \InvalidArgumentException With one line for each problem.
     */
    public static function fromJson(string $json, array $knownPackages): self
    {
        try {
            $data = \json_decode($json, true, 512, \JSON_THROW_ON_ERROR);
        } catch (\JsonException $exception) {
            throw new \InvalidArgumentException('invalid JSON: ' . $exception->getMessage());
        }

        if (!\is_array($data) || \array_is_list($data)) {
            throw new \InvalidArgumentException('must be a JSON object');
        }

        $problems = [];
        $type = $data['type'] ?? null;
        if (!\is_string($type) || !isset(self::TYPES[$type])) {
            $problems[] = 'type must be one of ' . \implode(', ', \array_keys(self::TYPES));
        }

        $packages = $data['packages'] ?? null;
        if (!\is_array($packages) || $packages === [] || !\array_is_list($packages)) {
            $problems[] = 'packages must be a non-empty list';
            $packages = [];
        }

        $names = [];
        foreach ($packages as $package) {
            if (!\is_string($package)
                || ($package !== self::ALL_PACKAGES && !\in_array($package, $knownPackages, true))
            ) {
                $problems[] = 'unknown package ' . \json_encode($package);
            } else {
                $names[] = $package;
            }
        }

        $description = $data['description'] ?? null;
        if (!\is_string($description) || \trim($description) === '') {
            $problems[] = 'description must be a non-empty string';
        }

        if ($problems !== []) {
            throw new \InvalidArgumentException(\implode('; ', $problems));
        }

        return new self((string) $type, $names, \trim((string) $description));
    }

    /**
     * Whether this entry applies to the given short package name.
     */
    public function affects(string $package): bool
    {
        return \in_array(self::ALL_PACKAGES, $this->packages, true)
            || \in_array($package, $this->packages, true);
    }
}
