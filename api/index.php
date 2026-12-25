<?php

/**
 * Serverless entrypoint vercel-php — meneruskan request Laravel.
 * File statis (build/, images/, favicon, robots.txt) dilewati via routes vercel.json.
 */
require __DIR__.'/../public/index.php';
