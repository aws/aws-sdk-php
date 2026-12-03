<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\EnumInterface;

final class BulkEmailStatus implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#BulkEmailStatus';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function success(): self
    {
        return self::$known['SUCCESS'] ??= new self('SUCCESS');
    }

    public static function messageRejected(): self
    {
        return self::$known['MESSAGE_REJECTED'] ??= new self('MESSAGE_REJECTED');
    }

    public static function mailFromDomainNotVerified(): self
    {
        return self::$known['MAIL_FROM_DOMAIN_NOT_VERIFIED'] ??= new self('MAIL_FROM_DOMAIN_NOT_VERIFIED');
    }

    public static function configurationSetNotFound(): self
    {
        return self::$known['CONFIGURATION_SET_NOT_FOUND'] ??= new self('CONFIGURATION_SET_NOT_FOUND');
    }

    public static function templateNotFound(): self
    {
        return self::$known['TEMPLATE_NOT_FOUND'] ??= new self('TEMPLATE_NOT_FOUND');
    }

    public static function accountSuspended(): self
    {
        return self::$known['ACCOUNT_SUSPENDED'] ??= new self('ACCOUNT_SUSPENDED');
    }

    public static function accountThrottled(): self
    {
        return self::$known['ACCOUNT_THROTTLED'] ??= new self('ACCOUNT_THROTTLED');
    }

    public static function accountDailyQuotaExceeded(): self
    {
        return self::$known['ACCOUNT_DAILY_QUOTA_EXCEEDED'] ??= new self('ACCOUNT_DAILY_QUOTA_EXCEEDED');
    }

    public static function invalidSendingPoolName(): self
    {
        return self::$known['INVALID_SENDING_POOL_NAME'] ??= new self('INVALID_SENDING_POOL_NAME');
    }

    public static function accountSendingPaused(): self
    {
        return self::$known['ACCOUNT_SENDING_PAUSED'] ??= new self('ACCOUNT_SENDING_PAUSED');
    }

    public static function configurationSetSendingPaused(): self
    {
        return self::$known['CONFIGURATION_SET_SENDING_PAUSED'] ??= new self('CONFIGURATION_SET_SENDING_PAUSED');
    }

    public static function invalidParameter(): self
    {
        return self::$known['INVALID_PARAMETER'] ??= new self('INVALID_PARAMETER');
    }

    public static function transientFailure(): self
    {
        return self::$known['TRANSIENT_FAILURE'] ??= new self('TRANSIENT_FAILURE');
    }

    public static function failed(): self
    {
        return self::$known['FAILED'] ??= new self('FAILED');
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
            'SUCCESS' => self::$known['SUCCESS'] ??= new self('SUCCESS'),
            'MESSAGE_REJECTED' => self::$known['MESSAGE_REJECTED'] ??= new self('MESSAGE_REJECTED'),
            'MAIL_FROM_DOMAIN_NOT_VERIFIED' => self::$known['MAIL_FROM_DOMAIN_NOT_VERIFIED'] ??= new self('MAIL_FROM_DOMAIN_NOT_VERIFIED'),
            'CONFIGURATION_SET_NOT_FOUND' => self::$known['CONFIGURATION_SET_NOT_FOUND'] ??= new self('CONFIGURATION_SET_NOT_FOUND'),
            'TEMPLATE_NOT_FOUND' => self::$known['TEMPLATE_NOT_FOUND'] ??= new self('TEMPLATE_NOT_FOUND'),
            'ACCOUNT_SUSPENDED' => self::$known['ACCOUNT_SUSPENDED'] ??= new self('ACCOUNT_SUSPENDED'),
            'ACCOUNT_THROTTLED' => self::$known['ACCOUNT_THROTTLED'] ??= new self('ACCOUNT_THROTTLED'),
            'ACCOUNT_DAILY_QUOTA_EXCEEDED' => self::$known['ACCOUNT_DAILY_QUOTA_EXCEEDED'] ??= new self('ACCOUNT_DAILY_QUOTA_EXCEEDED'),
            'INVALID_SENDING_POOL_NAME' => self::$known['INVALID_SENDING_POOL_NAME'] ??= new self('INVALID_SENDING_POOL_NAME'),
            'ACCOUNT_SENDING_PAUSED' => self::$known['ACCOUNT_SENDING_PAUSED'] ??= new self('ACCOUNT_SENDING_PAUSED'),
            'CONFIGURATION_SET_SENDING_PAUSED' => self::$known['CONFIGURATION_SET_SENDING_PAUSED'] ??= new self('CONFIGURATION_SET_SENDING_PAUSED'),
            'INVALID_PARAMETER' => self::$known['INVALID_PARAMETER'] ??= new self('INVALID_PARAMETER'),
            'TRANSIENT_FAILURE' => self::$known['TRANSIENT_FAILURE'] ??= new self('TRANSIENT_FAILURE'),
            'FAILED' => self::$known['FAILED'] ??= new self('FAILED'),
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
        return [self::success(), self::messageRejected(), self::mailFromDomainNotVerified(), self::configurationSetNotFound(), self::templateNotFound(), self::accountSuspended(), self::accountThrottled(), self::accountDailyQuotaExceeded(), self::invalidSendingPoolName(), self::accountSendingPaused(), self::configurationSetSendingPaused(), self::invalidParameter(), self::transientFailure(), self::failed()];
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
        return Schemas::bulkEmailStatus();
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
