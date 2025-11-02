<?php

namespace ProjectTests\Container;

use Project\Container\SomeClassWithoutDependencies;
use Project\Container\SomeClassWithParameter;

class ClassDependingOnAnother
{
    public function __construct(
        private SomeClassWithoutDependencies $one,
        private SomeClassWithParameter $two,
    ){}
}