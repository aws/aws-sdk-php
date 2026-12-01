<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Shape;

/**
 * <p>An object that's returned when the stream has ended and all the payload chunks have been returned.</p>
 */
/** @internal */
final readonly class InvokeWithResponseStreamResponseEventInvokeComplete extends InvokeWithResponseStreamResponseEvent
{
    public function __construct(public InvokeWithResponseStreamCompleteEvent $value) {}

    public function getMemberIndex(): int
    {
        return 1;
    }

    public function tag(): string
    {
        return 'InvokeComplete';
    }

    public function value(): InvokeWithResponseStreamCompleteEvent
    {
        return $this->value;
    }
}
