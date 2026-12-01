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

/**
 * <p>The type of delivery events:</p>
         <ul>
            <li>
               <p>
                 
 * <code>SEND</code> - The send request was successful and SES will
                    attempt to deliver the message
 * to the recipient’s mail server. (If account-level
                    or global suppression is being used, SES will
 * still count it as a send,
                    but delivery is suppressed.)</p>
            </li>
            <li>
   
 * <p>
                  <code>DELIVERY</code> - SES successfully delivered the email to the
                   
 * recipient's mail server. Excludes deliveries to the mailbox simulator and
                    emails addressed to
 * more than one recipient.</p>
            </li>
            <li>
               <p>
                 
 * <code>TRANSIENT_BOUNCE</code> - Feedback received for
                    delivery failures excluding issues with
 * non-existent mailboxes. Excludes bounces from the
                    mailbox simulator, and those from emails
 * addressed to more than one recipient.</p>
            </li>
            <li>
               <p>
                 
 * <code>PERMANENT_BOUNCE</code> - Feedback received for
                    emails sent to non-existent mailboxes.
 * Excludes bounces from the mailbox simulator, those
                    originating from your account-level
 * suppression list (if enabled), and those from emails
                    addressed to more than one recipient.</p>
  
 * </li>
            <li>
               <p>
                  <code>UNDETERMINED_BOUNCE</code> - SES was unable to
 * determine the bounce reason.</p>
            </li>
            <li>
               <p>
                 
 * <code>COMPLAINT</code> - Complaint received for the email.
                    This excludes complaints from the
 * mailbox simulator, those originating from
                    your account-level suppression list (if enabled), and
 * those from emails addressed to more
                    than one recipient.</p>
            </li>
         </ul>
 */
final class DeliveryEventType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#DeliveryEventType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function send(): self
    {
        return self::$known['SEND'] ??= new self('SEND');
    }

    public static function delivery(): self
    {
        return self::$known['DELIVERY'] ??= new self('DELIVERY');
    }

    public static function transientBounce(): self
    {
        return self::$known['TRANSIENT_BOUNCE'] ??= new self('TRANSIENT_BOUNCE');
    }

    public static function permanentBounce(): self
    {
        return self::$known['PERMANENT_BOUNCE'] ??= new self('PERMANENT_BOUNCE');
    }

    public static function undeterminedBounce(): self
    {
        return self::$known['UNDETERMINED_BOUNCE'] ??= new self('UNDETERMINED_BOUNCE');
    }

    public static function complaint(): self
    {
        return self::$known['COMPLAINT'] ??= new self('COMPLAINT');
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
            'SEND' => self::$known['SEND'] ??= new self('SEND'),
            'DELIVERY' => self::$known['DELIVERY'] ??= new self('DELIVERY'),
            'TRANSIENT_BOUNCE' => self::$known['TRANSIENT_BOUNCE'] ??= new self('TRANSIENT_BOUNCE'),
            'PERMANENT_BOUNCE' => self::$known['PERMANENT_BOUNCE'] ??= new self('PERMANENT_BOUNCE'),
            'UNDETERMINED_BOUNCE' => self::$known['UNDETERMINED_BOUNCE'] ??= new self('UNDETERMINED_BOUNCE'),
            'COMPLAINT' => self::$known['COMPLAINT'] ??= new self('COMPLAINT'),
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
        return [self::send(), self::delivery(), self::transientBounce(), self::permanentBounce(), self::undeterminedBounce(), self::complaint()];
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
        return Schemas::deliveryEventType();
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
