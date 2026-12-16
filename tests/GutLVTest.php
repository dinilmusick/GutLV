<?php
declare(strict_types=1);
namespace GutLV\Tests;

use GutLV\BackoffPolicy;
use GutLV\GutCollections;
use GutLV\GutStrings;
use GutLV\GutUrls;
use GutLV\MemoryStorage;
use GutLV\Semver;
use PHPUnit\Framework\TestCase;

final class GutLVTest extends TestCase
{
    public function testAll(): void
    {
        $this->assertTrue(GutStrings::isBlank('  '));
        $this->assertTrue(GutStrings::isEmail('dev@skipo.io'));
        $this->assertSame('helloWorldTest', GutStrings::camelCase('hello_world-test'));
        $this->assertSame('hello-world', GutStrings::kebabCase('helloWorld'));
        $this->assertSame('hello_world', GutStrings::snakeCase('helloWorld'));
        $this->assertSame('ab...', GutStrings::truncate('abcdef', 5));
        $this->assertSame([1, 2], GutCollections::unique([1, 1, 2]));
        $this->assertSame(10.0, GutCollections::clamp(15, 0, 10));
        $this->assertSame('a/c.txt', GutUrls::normalizeStoragePath('/a/b/../c.txt'));
        $this->assertSame('https://api.skipo.io/v1/ping', GutUrls::resolveTrustedApiUrl('https://api.skipo.io', '/v1/ping', ['api.skipo.io']));
        $this->assertLessThan(0, Semver::parse('1.2.3')->compare(Semver::parse('v1.3.0')));
        $this->assertSame(400, (new BackoffPolicy())->delayForAttempt(2));
        $st = new MemoryStorage();
        $st->put('/docs/hi.txt', 'hi');
        $this->assertSame('hi', $st->get('docs/hi.txt'));
        $this->assertTrue($st->delete('docs/hi.txt'));
    }
}
