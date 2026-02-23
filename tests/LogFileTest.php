<?php

declare(strict_types=1);

namespace IbexaLogsUi\Tests;

use IbexaLogsUi\Bundle\LogManager\LogFile;
use PHPUnit\Framework\TestCase;
use Symfony\Component\VarDumper\Cloner\VarCloner;

class LogFileTest extends TestCase
{
    /** @var LogFile */
    private $validLogFile;

    /** @var LogFile */
    private $emptyLogFile;

    /** @var LogFile[] */
    private $invalidLogFiles = [];

    protected function setUp(): void
    {
        $logsPath = __DIR__ . \DIRECTORY_SEPARATOR . 'logs' . \DIRECTORY_SEPARATOR;

        $this->validLogFile = new LogFile($logsPath . 'valid.log');
        $this->emptyLogFile = new LogFile($logsPath . 'empty.log');

        $this->invalidLogFiles = [
            'partially' => new LogFile($logsPath . 'partially-invalid.log'),
            'full' => new LogFile($logsPath . 'full-invalid.log'),
        ];
    }

    public function testValidLogFileReadingAndParsing(): void
    {
        $lastLines = [
            '[2019-06-23 16:20:29] php.INFO: User Deprecated: Checking for the initialization of the ' .
            '"ezpublish.siteaccessaware.service.object_state" private service is deprecated since Symfony 3.4 ' .
            'and won\'t be supported anymore in Symfony 4.0. {"exception":"[object] (ErrorException(code: 0): ' .
            'User Deprecated: Checking for the initialization of the \"ezpublish.siteaccessaware.service.' .
            'object_state\" private service is deprecated since Symfony 3.4 and won\'t be supported anymore ' .
            'in Symfony 4.0. at ezplatform\\\\vendor\\\\symfony\\\\symfony\\\\src\\\\Symfony\\\\Component\\\\' .
            'DependencyInjection\\\\Container.php:364)"} []',
            '[2019-06-23 16:20:29] php.INFO: User Deprecated: Checking for the initialization of the ' .
            '"ezpublish.siteaccessaware.service.content_type" private service is deprecated since Symfony 3.4 ' .
            'and won\'t be supported anymore in Symfony 4.0. {"exception":"[object] (ErrorException(code: 0): ' .
            'User Deprecated: Checking for the initialization of the \"ezpublish.siteaccessaware.service.' .
            'content_type\" private service is deprecated since Symfony 3.4 and won\'t be supported anymore ' .
            'in Symfony 4.0. at ezplatform\\\\vendor\\\\symfony\\\\symfony\\\\src\\\\Symfony\\\\Component\\\\' .
            'DependencyInjection\\\\Container.php:364)"} []',
            '[2019-06-23 16:20:29] php.INFO: User Deprecated: Checking for the initialization of the ' .
            '"ezpublish.siteaccessaware.service.content" private service is deprecated since Symfony 3.4 ' .
            'and won\'t be supported anymore in Symfony 4.0. {"exception":"[object] (ErrorException(code: 0): ' .
            'User Deprecated: Checking for the initialization of the \"ezpublish.siteaccessaware.service.' .
            'content\" private service is deprecated since Symfony 3.4 and won\'t be supported anymore ' .
            'in Symfony 4.0. at ezplatform\\\\vendor\\\\symfony\\\\symfony\\\\src\\\\Symfony\\\\Component\\\\' .
            'DependencyInjection\\\\Container.php:364)"} []',
        ];

        $lines = $this->validLogFile->tail();
        $this->assertCount(32, $lines);
        $this->assertSame($lastLines, \array_slice($lines, 0, 3));

        $lines = $this->validLogFile->parse($lines);
        $this->assertCount(32, $lines);

        $cloner = new VarCloner();
        $this->assertEquals([
            'date' => '2019-06-23 16:20:29',
            'logger' => 'php',
            'level' => 'INFO',
            'message' => 'User Deprecated: Checking for the initialization of the ' .
                '"ezpublish.siteaccessaware.service.object_state" private service is deprecated ' .
                'since Symfony 3.4 and won\'t be supported anymore in Symfony 4.0.',
            'context' => $cloner->cloneVar([
                'exception' => '[object] (ErrorException(code: 0): User Deprecated: Checking for ' .
                    'the initialization of the "ezpublish.siteaccessaware.service.object_state" ' .
                    'private service is deprecated since Symfony 3.4 and won\'t be supported anymore ' .
                    'in Symfony 4.0. at ezplatform\\vendor\\symfony\\symfony\\src\\Symfony\\' .
                    'Component\\DependencyInjection\\Container.php:364)',
            ]),
            'extra' => $cloner->cloneVar([]),
            'class' => 'info',
        ], $lines[0]);
    }

    public function testEmptyLogFileReadingAndParsing(): void
    {
        $lines = $this->emptyLogFile->tail();
        $this->assertEmpty($lines);

        $lines = $this->emptyLogFile->parse($lines);
        $this->assertEmpty($lines);
    }

    public function testInvalidLogFileReadingAndParsing(): void
    {
        // Partially invalid
        $lines = $this->invalidLogFiles['partially']->tail();
        $this->assertCount(17, $lines);

        $lines = $this->invalidLogFiles['partially']->parse($lines);
        $this->assertCount(10, $lines);

        // Full invalid
        $lines = $this->invalidLogFiles['full']->tail();
        $this->assertCount(7, $lines);

        $lines = $this->invalidLogFiles['full']->parse($lines);
        $this->assertEmpty($lines);
    }
}
