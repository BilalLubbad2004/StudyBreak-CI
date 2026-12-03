<?php

namespace App;

use InvalidArgumentException;

final class BreakPlanner
{
    public function minutes(int $studyMinutes): int
    {
        if ($studyMinutes < 1 || $studyMinutes > 240) {
            throw new InvalidArgumentException('Choose between 1 and 240 minutes.');
        }

        return min(30, 5 * intdiv($studyMinutes + 24, 25));
    }
}
