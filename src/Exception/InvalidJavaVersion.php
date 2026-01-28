<?php

/*
 * This file is part of the PHPJasper.
 *
 * (c) Daniel Rodrigues (geekcom)
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

declare(strict_types=1);

namespace PHPJasper\Exception;

use Exception;

/**
 * Exception thrown when Java version is incompatible
 */
class InvalidJavaVersion extends Exception
{
    /**
     * @param string $message
     * @param int $code
     * @param Exception|null $previous
     */
    public function __construct(
        string $message = '',
        int $code = 0,
        ?Exception $previous = null
    ) {
        if (empty($message)) {
            $message = 'Java 17 or higher is required for JasperReports 7';
        }
        parent::__construct($message, $code, $previous);
    }
}
