<?php

declare(strict_types=1);

namespace IbexaLogsUi\Bundle\LogManager;

use IbexaLogsUi\Bundle\Controller\LogsManagerController;
use IbexaLogsUi\Bundle\Parser\LineLogParser;

class LogFile
{
    /** @var array<string, string> Log levels for Bootstrap classes */
    public const LOG_LEVELS = [
        'DEBUG' => 'secondary',
        'INFO' => 'info',
        'NOTICE' => 'info',
        'WARNING' => 'warning',
        'ERROR' => 'danger',
        'CRITICAL' => 'danger',
        'ALERT' => 'danger',
        'EMERGENCY' => 'danger',
    ];

    public function __construct(private readonly string $filePath)
    {
    }

    /**
     * Read lines from current log file
     * Inspired by the work of Ain Tohvri.
     *
     * @see http://tekkie.flashbit.net/php/tail-functionality-in-php
     *
     * @param int $lines
     * @param bool $skipEmptyLines
     *
     * @return string[]
     */
    public function tail(int $lines = 100, bool $skipEmptyLines = true): array
    {
        $handle = fopen($this->filePath, 'r');
        $lineCounter = $lines;
        $beginning = false;
        $text = [];
        $pos = -2;

        while ($lineCounter > 0) {
            $t = ' ';
            while ($t !== "\n") {
                if (fseek($handle, $pos, \SEEK_END) === -1) {
                    $beginning = true;
                    break;
                }

                $t = fgetc($handle);
                --$pos;
            }

            --$lineCounter;
            if ($beginning) {
                rewind($handle);
            }

            $line = fgets($handle);
            if (\is_string($line) && trim($line)) {
                $text[$lines - $lineCounter - 1] = $line;
            } elseif ($skipEmptyLines && $lineCounter < ($lines + LogsManagerController::PER_PAGE_LOGS)) {
                ++$lineCounter;
            }

            if ($beginning) {
                break;
            }
        }

        fclose($handle);

        return array_map('trim', $text);
    }

    /**
     * Parse log line.
     *
     * @param string[] $lines
     *
     * @return array<int, array<string, mixed>>
     */
    public function parse(array $lines): array
    {
        $lines = array_map(static function (string $log) {
            $log = (new LineLogParser())->parse($log);

            if (\array_key_exists('level', $log) && \array_key_exists($log['level'], self::LOG_LEVELS)) {
                $log['class'] = self::LOG_LEVELS[$log['level']];
            }

            return $log;
        }, $lines);

        return array_filter($lines, static fn (array $log): bool => \count($log) > 0);
    }
}
