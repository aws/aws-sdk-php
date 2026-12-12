<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tools\Changelog;

/**
 * Decides whether a pull request label was applied by a maintainer, using
 * the GitHub issue events and collaborator permission endpoints.
 *
 * @internal
 */
final class MaintainerLabel
{
    private const MAINTAINER_ROLES = ['admin', 'maintain', 'write'];
    private const PAGE_SIZE = 100;

    /**
     * @param \Closure(string): mixed $get Returns the decoded JSON response
     *     for a GitHub API path, or throws when the request fails.
     */
    public function __construct(private readonly \Closure $get) {}

    /**
     * True when the most recent event that added the label was made by a
     * user with write, maintain or admin permission. Any other outcome,
     * including a failed request, is false.
     */
    public function isAppliedByMaintainer(string $repository, int $pullRequest, string $label): bool
    {
        try {
            $actor = $this->lastActor($repository, $pullRequest, $label);
            if ($actor === null) {
                return false;
            }

            $user = \rawurlencode($actor);
            $permission = ($this->get)("/repos/{$repository}/collaborators/{$user}/permission");
        } catch (\Throwable) {
            return false;
        }

        if (!\is_array($permission)) {
            return false;
        }

        $role = $permission['role_name'] ?? $permission['permission'] ?? null;

        return \is_string($role) && \in_array($role, self::MAINTAINER_ROLES, true);
    }

    private function lastActor(string $repository, int $pullRequest, string $label): ?string
    {
        $actor = null;
        for ($page = 1;; $page++) {
            $events = ($this->get)(
                "/repos/{$repository}/issues/{$pullRequest}/events?per_page=" . self::PAGE_SIZE . "&page={$page}"
            );
            if (!\is_array($events)) {
                return null;
            }

            foreach ($events as $event) {
                if (\is_array($event)
                    && ($event['event'] ?? null) === 'labeled'
                    && ($event['label']['name'] ?? null) === $label
                    && \is_string($event['actor']['login'] ?? null)
                ) {
                    $actor = $event['actor']['login'];
                } elseif (\is_array($event)
                    && ($event['event'] ?? null) === 'unlabeled'
                    && ($event['label']['name'] ?? null) === $label
                ) {
                    $actor = null;
                }
            }

            if (\count($events) < self::PAGE_SIZE) {
                return $actor;
            }
        }
    }
}
