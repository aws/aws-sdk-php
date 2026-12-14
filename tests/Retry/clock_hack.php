<?php

namespace Aws\Retry;

// Lets tests set the system clock back by assigning a number of seconds to
// $_SERVER['aws_retry_clock_offset'], and record the sleeps the rate limiter
// asks for, instead of sleeping, by setting $_SERVER['aws_retry_sleeps'] to an
// array.

function microtime($asFloat = false)
{
    if (!isset($_SERVER['aws_retry_clock_offset'])) {
        return \microtime($asFloat);
    }
    $time = \microtime(true) + $_SERVER['aws_retry_clock_offset'];
    return $asFloat
        ? $time
        : sprintf('%.8F %d', $time - floor($time), (int) floor($time));
}

function usleep($microseconds)
{
    if (!isset($_SERVER['aws_retry_sleeps'])) {
        \usleep($microseconds);
        return;
    }
    $_SERVER['aws_retry_sleeps'][] = $microseconds / 1000000;
}
