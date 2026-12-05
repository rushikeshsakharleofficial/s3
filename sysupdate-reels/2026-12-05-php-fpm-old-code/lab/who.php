<?php
// Lab-only probe. Bound to 127.0.0.1 by nginx. Returns three facts, never phpinfo().
header('Content-Type: text/plain');
printf("pool=%s pid=%d php=%s\n", getenv('LAB_POOL') ?: '?', getmypid(), PHP_VERSION);
