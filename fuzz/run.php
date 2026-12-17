<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

/*
 * Runs fuzz targets with php-fuzzer.
 *
 * Usage:
 *   php fuzz/run.php [all|<target>...] [--max-duration=60s] [--list]
 *
 * `--max-duration` takes seconds, or a number with an `s`, `m` or `h` suffix,
 * and applies to each target. The default is 60 seconds.
 *
 * Each target runs with a working corpus under `build/fuzz/<target>/corpus`.
 * The committed seeds in `fuzz/corpus/<target>` are copied there first, so
 * the committed directory never grows. Crash inputs are written to
 * `build/fuzz/<target>/crashes`. The exit status is 1 when any target
 * crashed.
 */

$root = dirname(__DIR__);

$targets = [];
foreach (glob(__DIR__ . '/targets/*.php') ?: [] as $file) {
    $targets[basename($file, '.php')] = $file;
}
ksort($targets);

$names = [];
$seconds = 60;
foreach (array_slice($argv, 1) as $arg) {
    if ($arg === '--list') {
        echo implode("\n", array_keys($targets)), "\n";
        exit(0);
    }

    if (str_starts_with($arg, '--max-duration=')) {
        $seconds = parseDuration(substr($arg, strlen('--max-duration=')));
        continue;
    }

    if ($arg === 'all') {
        continue;
    }

    if (!isset($targets[$arg])) {
        fwrite(STDERR, "Unknown target '{$arg}'. Known: "
            . implode(', ', array_keys($targets)) . "\n");
        exit(2);
    }

    $names[] = $arg;
}

if ($names === []) {
    $names = array_keys($targets);
}

$crashed = [];
foreach ($names as $name) {
    $crashes = runTarget($root, $name, $targets[$name], $seconds);
    if ($crashes > 0) {
        $crashed[] = $name;
    }
}

if ($crashed !== []) {
    fwrite(STDERR, "\nCrashes found in: " . implode(', ', $crashed) . "\n");
    exit(1);
}

exit(0);

function parseDuration(string $value): int
{
    if (preg_match('/^(\d+)([smh]?)$/', $value, $m) !== 1) {
        fwrite(STDERR, "Invalid duration '{$value}'.\n");
        exit(2);
    }

    $multiplier = match ($m[2]) {
        'm' => 60,
        'h' => 3600,
        default => 1,
    };

    return max(1, (int) $m[1] * $multiplier);
}

/**
 * Run one target and return the number of crash files it left behind.
 */
function runTarget(
    string $root,
    string $name,
    string $targetFile,
    int $seconds
): int
{
    $work = "{$root}/build/fuzz/{$name}";
    $corpus = "{$work}/corpus";
    $crashDir = "{$work}/crashes";
    foreach ([$corpus, $crashDir] as $dir) {
        if (!is_dir($dir) && !mkdir($dir, 0777, true)) {
            fwrite(STDERR, "Could not create {$dir}\n");
            exit(2);
        }
    }

    foreach (glob(__DIR__ . "/corpus/{$name}/*") ?: [] as $seed) {
        $copy = "{$corpus}/" . basename($seed);
        if (!is_file($copy)) {
            copy($seed, $copy);
        }
    }

    foreach (glob("{$crashDir}/crash-*") ?: [] as $old) {
        unlink($old);
    }

    $command = [
        PHP_BINARY,
        '-d', 'memory_limit=512M',
        "{$root}/vendor/nikic/php-fuzzer/bin/php-fuzzer",
        'fuzz',
        '--timeout', '5',
    ];
    $dictionary = __DIR__ . "/dict/{$name}.dict";
    if (is_file($dictionary)) {
        array_push($command, '--dict', $dictionary);
    }

    array_push($command, $targetFile, $corpus);

    $log = "{$work}/output.log";
    echo "== {$name}: {$seconds}s\n";
    $process = proc_open(
        $command,
        [1 => ['file', $log, 'w'], 2 => ['file', $log, 'a']],
        $pipes,
        $crashDir
    );
    if (!is_resource($process)) {
        fwrite(STDERR, "Could not start php-fuzzer.\n");
        exit(2);
    }

    $deadline = microtime(true) + $seconds;
    while (proc_get_status($process)['running']) {
        if (microtime(true) >= $deadline) {
            proc_terminate($process);
            break;
        }

        usleep(200_000);
    }

    proc_close($process);

    $lines = file($log, FILE_IGNORE_NEW_LINES) ?: [];
    echo implode("\n", array_slice($lines, -3)), "\n";

    $crashes = glob("{$crashDir}/crash-*") ?: [];
    foreach (array_slice($crashes, 0, 5) as $crash) {
        echo "CRASH: {$crash}\n";
    }

    if (count($crashes) > 5) {
        echo '... and ' . (count($crashes) - 5) . " more in {$crashDir}\n";
    }

    $text = implode("\n", $lines);
    if ($crashes === [] && str_contains($text, 'CORPUS CRASH')) {
        echo "CRASH: a corpus input fails; see {$log}\n";

        return 1;
    }

    return count($crashes);
}
