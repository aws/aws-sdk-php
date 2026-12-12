<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tools\Changelog;

/**
 * Renders release sections and adds them to CHANGELOG.md text.
 *
 * @internal
 */
final class Changelog
{
    private const TITLE = "# Changelog\n\n";

    /**
     * Renders one release section, with the entries grouped by type.
     *
     * @param list<Entry> $entries
     * @param string|null $package A short package name. The section then
     *     lists only the entries that affect that package, without package
     *     labels. Null renders the root section, labelled by package.
     */
    public static function section(string $version, string $date, array $entries, ?string $package = null): string
    {
        $section = "## {$version} - {$date}\n";

        foreach (Entry::TYPES as $type => $heading) {
            $lines = [];
            foreach ($entries as $entry) {
                if ($entry->type !== $type || ($package !== null && !$entry->affects($package))) {
                    continue;
                }

                $label = '';
                if ($package === null) {
                    $label = \in_array(Entry::ALL_PACKAGES, $entry->packages, true)
                        ? '**all packages**: '
                        : '**' . \implode(', ', $entry->packages) . '**: ';
                }

                $lines[] = "- {$label}{$entry->description}\n";
            }

            if ($lines !== []) {
                $section .= "\n### {$heading}\n\n" . \implode('', $lines);
            }
        }

        return $section;
    }

    /**
     * Whether the changelog text already has a section for the version.
     */
    public static function hasVersion(string $changelog, string $version): bool
    {
        return \preg_match('/^## ' . \preg_quote($version, '/') . ' - /m', $changelog) === 1;
    }

    /**
     * Puts a section above the existing ones, under the title.
     */
    public static function prepend(string $changelog, string $section): string
    {
        $body = \str_starts_with($changelog, self::TITLE)
            ? \substr($changelog, \strlen(self::TITLE))
            : $changelog;

        return self::TITLE . \rtrim($section, "\n") . "\n"
            . (\trim($body) === '' ? '' : "\n" . \ltrim($body, "\n"));
    }
}
