<?php

declare(strict_types=1);

namespace AppTest\Http\Runtime;

use Psr\Container\ContainerExceptionInterface;
use RuntimeException;

final class AsyncContainerException extends RuntimeException implements ContainerExceptionInterface {}
