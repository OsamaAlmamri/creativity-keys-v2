<?php

namespace Tests\Unit;

use App\Models\Service;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ServiceStartingPriceTest extends TestCase
{
    /**
     * @return array<string, array{?string, ?string}>
     */
    public static function prices(): array
    {
        return [
            'plain text' => ['يبدأ من 150 ر.س', '150'],
            'range takes the first number' => ['150 - 300 ر.س', '150'],
            'arabic-indic digits' => ['يبدأ من ١٢٠ ريال', '120'],
            'decimal' => ['99.5', '99.5'],
            'no number' => ['حسب الطلب', null],
            'empty' => [null, null],
        ];
    }

    #[DataProvider('prices')]
    public function test_starting_price_amount(?string $text, ?string $expected): void
    {
        $service = new Service(['price_starting_at' => $text]);

        $this->assertSame($expected, $service->startingPriceAmount());
    }
}
