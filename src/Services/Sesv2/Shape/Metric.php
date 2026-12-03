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
 * <p>The metric to export, can be one of the following:</p>
         <ul>
            <li>
               <p>
         
 * <code>SEND</code> - Emails sent eligible for tracking in the VDM
                    dashboard. This excludes emails
 * sent to the mailbox simulator and emails
                    addressed to more than one recipient.</p>
           
 * </li>
            <li>
               <p>
                  <code>COMPLAINT</code> - Complaints received for your
 * account. This
                    excludes complaints from the mailbox simulator, those originating from your
       
 * account-level suppression list (if enabled), and those for emails addressed to
                    more than one
 * recipient</p>
            </li>
            <li>
               <p>
                  <code>PERMANENT_BOUNCE</code> -
 * Permanent bounces - i.e., feedback
                    received for emails sent to non-existent mailboxes. Excludes
 * bounces from the
                    mailbox simulator, those originating from your account-level suppression list
  
 * (if enabled), and those for emails addressed to more than one recipient.</p>
            </li>
            <li>
     
 * <p>
                  <code>TRANSIENT_BOUNCE</code> - Transient bounces - i.e., feedback
                    received
 * for delivery failures excluding issues with non-existent mailboxes.
                    Excludes bounces from the
 * mailbox simulator, and those for emails addressed to
                    more than one recipient.</p>
           
 * </li>
            <li>
               <p>
                  <code>OPEN</code> - Unique open events for emails
 * including open
                    trackers. Excludes opens for emails addressed to more than one recipient.</p>
    
 * </li>
            <li>
               <p>
                  <code>CLICK</code> - Unique click events for emails
 * including wrapped
                    links. Excludes clicks for emails addressed to more than one recipient.</p>
   
 * </li>
            <li>
               <p>
                  <code>DELIVERY</code> - Successful deliveries for email
 * sending
                    attempts. Excludes deliveries to the mailbox simulator and for emails addressed
         
 * to more than one recipient.</p>
            </li>
            <li>
               <p>
                 
 * <code>DELIVERY_OPEN</code> - Successful deliveries for email sending
                    attempts. Excludes
 * deliveries to the mailbox simulator, for emails addressed to
                    more than one recipient, and emails
 * without open trackers.</p>
            </li>
            <li>
               <p>
                 
 * <code>DELIVERY_CLICK</code> - Successful deliveries for email sending
                    attempts. Excludes
 * deliveries to the mailbox simulator, for emails addressed to
                    more than one recipient, and emails
 * without click trackers.</p>
            </li>
            <li>
               <p>
                 
 * <code>DELIVERY_COMPLAINT</code> - Successful deliveries for email
                    sending attempts. Excludes
 * deliveries to the mailbox simulator, for emails
                    addressed to more than one recipient, and emails
 * addressed to recipients hosted
                    by ISPs with which Amazon SES does not have a feedback loop
 * agreement.</p>
            </li>
         </ul>
 */
final class Metric implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#Metric';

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

    public static function complaint(): self
    {
        return self::$known['COMPLAINT'] ??= new self('COMPLAINT');
    }

    public static function permanentBounce(): self
    {
        return self::$known['PERMANENT_BOUNCE'] ??= new self('PERMANENT_BOUNCE');
    }

    public static function transientBounce(): self
    {
        return self::$known['TRANSIENT_BOUNCE'] ??= new self('TRANSIENT_BOUNCE');
    }

    public static function open(): self
    {
        return self::$known['OPEN'] ??= new self('OPEN');
    }

    public static function click(): self
    {
        return self::$known['CLICK'] ??= new self('CLICK');
    }

    public static function delivery(): self
    {
        return self::$known['DELIVERY'] ??= new self('DELIVERY');
    }

    public static function deliveryOpen(): self
    {
        return self::$known['DELIVERY_OPEN'] ??= new self('DELIVERY_OPEN');
    }

    public static function deliveryClick(): self
    {
        return self::$known['DELIVERY_CLICK'] ??= new self('DELIVERY_CLICK');
    }

    public static function deliveryComplaint(): self
    {
        return self::$known['DELIVERY_COMPLAINT'] ??= new self('DELIVERY_COMPLAINT');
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
            'COMPLAINT' => self::$known['COMPLAINT'] ??= new self('COMPLAINT'),
            'PERMANENT_BOUNCE' => self::$known['PERMANENT_BOUNCE'] ??= new self('PERMANENT_BOUNCE'),
            'TRANSIENT_BOUNCE' => self::$known['TRANSIENT_BOUNCE'] ??= new self('TRANSIENT_BOUNCE'),
            'OPEN' => self::$known['OPEN'] ??= new self('OPEN'),
            'CLICK' => self::$known['CLICK'] ??= new self('CLICK'),
            'DELIVERY' => self::$known['DELIVERY'] ??= new self('DELIVERY'),
            'DELIVERY_OPEN' => self::$known['DELIVERY_OPEN'] ??= new self('DELIVERY_OPEN'),
            'DELIVERY_CLICK' => self::$known['DELIVERY_CLICK'] ??= new self('DELIVERY_CLICK'),
            'DELIVERY_COMPLAINT' => self::$known['DELIVERY_COMPLAINT'] ??= new self('DELIVERY_COMPLAINT'),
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
        return [self::send(), self::complaint(), self::permanentBounce(), self::transientBounce(), self::open(), self::click(), self::delivery(), self::deliveryOpen(), self::deliveryClick(), self::deliveryComplaint()];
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
        return Schemas::metric();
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
