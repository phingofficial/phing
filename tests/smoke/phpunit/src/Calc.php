<?php

class Calc
{
    public function sign(int $n): string
    {
        if ($n > 0) {
            return 'positive';
        }

        if ($n < 0) {
            return 'negative';
        }

        return 'zero';
    }
}
