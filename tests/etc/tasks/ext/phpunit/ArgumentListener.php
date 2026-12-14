<?php

class ArgumentListener implements \PHPUnit\Framework\TestListener
{
    use \PHPUnit\Framework\TestListenerDefaultImplementation;

    public function __construct(public string $argument)
    {
    }
}
