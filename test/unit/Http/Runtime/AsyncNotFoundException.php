<?php

declare(strict_types=1);

namespace AppTest\Http\Runtime;

use Psr\Container\NotFoundExceptionInterface;
use RuntimeException;

final class AsyncNotFoundException extends RuntimeException implements NotFoundExceptionInterface {}
