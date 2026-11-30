<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Shape;

use Aws\Services\Lambda\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\EnumInterface;

final class EventType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.lambda#EventType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function executionStarted(): self
    {
        return self::$known['ExecutionStarted'] ??= new self('ExecutionStarted');
    }

    public static function executionSucceeded(): self
    {
        return self::$known['ExecutionSucceeded'] ??= new self('ExecutionSucceeded');
    }

    public static function executionFailed(): self
    {
        return self::$known['ExecutionFailed'] ??= new self('ExecutionFailed');
    }

    public static function executionTimedOut(): self
    {
        return self::$known['ExecutionTimedOut'] ??= new self('ExecutionTimedOut');
    }

    public static function executionStopped(): self
    {
        return self::$known['ExecutionStopped'] ??= new self('ExecutionStopped');
    }

    public static function contextStarted(): self
    {
        return self::$known['ContextStarted'] ??= new self('ContextStarted');
    }

    public static function contextSucceeded(): self
    {
        return self::$known['ContextSucceeded'] ??= new self('ContextSucceeded');
    }

    public static function contextFailed(): self
    {
        return self::$known['ContextFailed'] ??= new self('ContextFailed');
    }

    public static function waitStarted(): self
    {
        return self::$known['WaitStarted'] ??= new self('WaitStarted');
    }

    public static function waitSucceeded(): self
    {
        return self::$known['WaitSucceeded'] ??= new self('WaitSucceeded');
    }

    public static function waitCancelled(): self
    {
        return self::$known['WaitCancelled'] ??= new self('WaitCancelled');
    }

    public static function stepStarted(): self
    {
        return self::$known['StepStarted'] ??= new self('StepStarted');
    }

    public static function stepSucceeded(): self
    {
        return self::$known['StepSucceeded'] ??= new self('StepSucceeded');
    }

    public static function stepFailed(): self
    {
        return self::$known['StepFailed'] ??= new self('StepFailed');
    }

    public static function chainedInvokeStarted(): self
    {
        return self::$known['ChainedInvokeStarted'] ??= new self('ChainedInvokeStarted');
    }

    public static function chainedInvokeSucceeded(): self
    {
        return self::$known['ChainedInvokeSucceeded'] ??= new self('ChainedInvokeSucceeded');
    }

    public static function chainedInvokeFailed(): self
    {
        return self::$known['ChainedInvokeFailed'] ??= new self('ChainedInvokeFailed');
    }

    public static function chainedInvokeTimedOut(): self
    {
        return self::$known['ChainedInvokeTimedOut'] ??= new self('ChainedInvokeTimedOut');
    }

    public static function chainedInvokeStopped(): self
    {
        return self::$known['ChainedInvokeStopped'] ??= new self('ChainedInvokeStopped');
    }

    public static function callbackStarted(): self
    {
        return self::$known['CallbackStarted'] ??= new self('CallbackStarted');
    }

    public static function callbackSucceeded(): self
    {
        return self::$known['CallbackSucceeded'] ??= new self('CallbackSucceeded');
    }

    public static function callbackFailed(): self
    {
        return self::$known['CallbackFailed'] ??= new self('CallbackFailed');
    }

    public static function callbackTimedOut(): self
    {
        return self::$known['CallbackTimedOut'] ??= new self('CallbackTimedOut');
    }

    public static function invocationCompleted(): self
    {
        return self::$known['InvocationCompleted'] ??= new self('InvocationCompleted');
    }

    public static function executionPaused(): self
    {
        return self::$known['ExecutionPaused'] ??= new self('ExecutionPaused');
    }

    public static function executionResumed(): self
    {
        return self::$known['ExecutionResumed'] ??= new self('ExecutionResumed');
    }

    /**
     * Create an instance from a string value.
     *
     * Known values are cached as singletons.
     * Unknown values create a fresh instance
     * for forward-compatibility with newer service versions.
     *
     * @param string $value
     * @return self
     */
    public static function fromValue(string $value): self
    {
        return match ($value) {
            'ExecutionStarted' => self::$known['ExecutionStarted'] ??= new self('ExecutionStarted'),
            'ExecutionSucceeded' => self::$known['ExecutionSucceeded'] ??= new self('ExecutionSucceeded'),
            'ExecutionFailed' => self::$known['ExecutionFailed'] ??= new self('ExecutionFailed'),
            'ExecutionTimedOut' => self::$known['ExecutionTimedOut'] ??= new self('ExecutionTimedOut'),
            'ExecutionStopped' => self::$known['ExecutionStopped'] ??= new self('ExecutionStopped'),
            'ContextStarted' => self::$known['ContextStarted'] ??= new self('ContextStarted'),
            'ContextSucceeded' => self::$known['ContextSucceeded'] ??= new self('ContextSucceeded'),
            'ContextFailed' => self::$known['ContextFailed'] ??= new self('ContextFailed'),
            'WaitStarted' => self::$known['WaitStarted'] ??= new self('WaitStarted'),
            'WaitSucceeded' => self::$known['WaitSucceeded'] ??= new self('WaitSucceeded'),
            'WaitCancelled' => self::$known['WaitCancelled'] ??= new self('WaitCancelled'),
            'StepStarted' => self::$known['StepStarted'] ??= new self('StepStarted'),
            'StepSucceeded' => self::$known['StepSucceeded'] ??= new self('StepSucceeded'),
            'StepFailed' => self::$known['StepFailed'] ??= new self('StepFailed'),
            'ChainedInvokeStarted' => self::$known['ChainedInvokeStarted'] ??= new self('ChainedInvokeStarted'),
            'ChainedInvokeSucceeded' => self::$known['ChainedInvokeSucceeded'] ??= new self('ChainedInvokeSucceeded'),
            'ChainedInvokeFailed' => self::$known['ChainedInvokeFailed'] ??= new self('ChainedInvokeFailed'),
            'ChainedInvokeTimedOut' => self::$known['ChainedInvokeTimedOut'] ??= new self('ChainedInvokeTimedOut'),
            'ChainedInvokeStopped' => self::$known['ChainedInvokeStopped'] ??= new self('ChainedInvokeStopped'),
            'CallbackStarted' => self::$known['CallbackStarted'] ??= new self('CallbackStarted'),
            'CallbackSucceeded' => self::$known['CallbackSucceeded'] ??= new self('CallbackSucceeded'),
            'CallbackFailed' => self::$known['CallbackFailed'] ??= new self('CallbackFailed'),
            'CallbackTimedOut' => self::$known['CallbackTimedOut'] ??= new self('CallbackTimedOut'),
            'InvocationCompleted' => self::$known['InvocationCompleted'] ??= new self('InvocationCompleted'),
            'ExecutionPaused' => self::$known['ExecutionPaused'] ??= new self('ExecutionPaused'),
            'ExecutionResumed' => self::$known['ExecutionResumed'] ??= new self('ExecutionResumed'),
            default => new self($value),
        };
    }

    /**
     * Returns all known enum values.
     *
     * @return list<self>
     */
    public static function cases(): array
    {
        return [self::executionStarted(), self::executionSucceeded(), self::executionFailed(), self::executionTimedOut(), self::executionStopped(), self::contextStarted(), self::contextSucceeded(), self::contextFailed(), self::waitStarted(), self::waitSucceeded(), self::waitCancelled(), self::stepStarted(), self::stepSucceeded(), self::stepFailed(), self::chainedInvokeStarted(), self::chainedInvokeSucceeded(), self::chainedInvokeFailed(), self::chainedInvokeTimedOut(), self::chainedInvokeStopped(), self::callbackStarted(), self::callbackSucceeded(), self::callbackFailed(), self::callbackTimedOut(), self::invocationCompleted(), self::executionPaused(), self::executionResumed()];
    }

    public function getValue(): string
    {
        return $this->value;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        return Schemas::eventType();
    }

    /**
     * Get the shape schema for this instance.
     */
    public function getSchema(): Schema
    {
        return self::schema();
    }

    /**
     * Serialize the shape to the desired wire format.
     *
     * @return void
     */
    public function serialize(ShapeSerializerInterface $serializer, int $idx): void
    {
        $serializer->serializeString(self::schema(), $this->value, $idx);
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
