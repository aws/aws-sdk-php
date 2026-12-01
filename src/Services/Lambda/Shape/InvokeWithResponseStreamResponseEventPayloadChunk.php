<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Shape;

/**
 * <p>A chunk of the streamed response payload.</p>
 */
/** @internal */
final readonly class InvokeWithResponseStreamResponseEventPayloadChunk extends InvokeWithResponseStreamResponseEvent
{
    public function __construct(public InvokeResponseStreamUpdate $value) {}

    public function getMemberIndex(): int
    {
        return 0;
    }

    public function tag(): string
    {
        return 'PayloadChunk';
    }

    public function value(): InvokeResponseStreamUpdate
    {
        return $this->value;
    }
}
