<?php

use App\Libraries\DocumentNumber;
use PHPUnit\Framework\TestCase;

// Invented, not observed. Verify against the production snapshot before P5.
final class DocumentNumberTest extends TestCase
{
    public function numbers(): array
    {
        return [
            [null, '', '001/PHI53100/2026-S0'],
            ['009/PHI53100/2026-S0', '', '010/PHI53100/2026-S0'],
            ['009/PHI53100/2025-S0', '', '001/PHI53100/2026-S0'],
            ['009/PHI53110/2026-S0', '', '001/PHI53100/2026-S0'],
            ['009/PHI53100/2026-S4', '', '001/PHI53100/2026-S0'],
            ['009/PHI53100/2026-S0', 'BA', 'BA-001/PHI53100/2026-S0'],
            ['BA-009/PHI53100/2026-S0', 'BA', 'BA-010/PHI53100/2026-S0'],
        ];
    }

    /** @dataProvider numbers */
    public function testNext(?string $last, string $code, string $expected): void
    {
        $this->assertSame($expected, DocumentNumber::next($last, $code, 'PHI53100', '2026', 'S0'));
    }

    public function testSuffix(): void
    {
        $this->assertSame('BA-001A/X/2026-S0', DocumentNumber::after('BA-001/X/2026-S0'));
        $this->assertSame('001AA/X/2026-S0', DocumentNumber::after('001Z/X/2026-S0'));
    }
}
