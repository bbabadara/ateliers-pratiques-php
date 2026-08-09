<?php
declare(strict_types=1);

class StockException extends Exception
{
    public function __construct()
    {
        parent::__construct('Ce livre est actuellement indisponible.');
    }
}
