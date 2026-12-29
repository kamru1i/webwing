<?php

require_once __DIR__.'/../app/Support/VercelBootstrap.php';

App\Support\VercelBootstrap::prepare();

require __DIR__.'/../public/index.php';
