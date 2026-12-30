<?php

use App\Support\VercelBootstrap;

require_once __DIR__.'/../app/Support/VercelBootstrap.php';

VercelBootstrap::prepare();

require __DIR__.'/../public/index.php';
