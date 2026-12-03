<?php

namespace Tests;

use App\BreakPlanner;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class PlannerTest extends TestCase
{
    public static function sessions(): array
    {
        return [[1, 5], [25, 5], [26, 10], [150, 30], [240, 30]];
    }

    #[DataProvider('sessions')]
    public function test_break_length(int $study, int $expected): void
    {
        self::assertSame($expected, (new BreakPlanner())->minutes($study));
    }

    public function test_invalid_duration(): void
    {
        $this->expectException(InvalidArgumentException::class);
        (new BreakPlanner())->minutes(0);
    }

    public static function requests(): array
    {
        return [['/', 200, ['study' => 25, 'break' => 5]], ['/?minutes=50', 200, ['study' => 50, 'break' => 10]], ['/?minutes=no', 422, ['error' => 'Use a whole number from 1 to 240.']]];
    }

    #[DataProvider('requests')]
    public function test_http_response(string $url, int $status, array $expected): void
    {
        $app = require __DIR__.'/../bootstrap/app.php';
        $response = $app->make(Kernel::class)->handle(Request::create($url));
        \Illuminate\Foundation\Bootstrap\HandleExceptions::flushState($this);
        self::assertSame($status, $response->getStatusCode());
        self::assertSame($expected, json_decode($response->getContent(), true));
    }
}

