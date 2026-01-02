<?php

namespace Public;

require '../vendor/autoload.php';

class Index
{
    public function index()
    {
        return 'Hello from public/index';
    }
}

$index = new Index();

dump($index->index());
