<?php
// =============================================
// EXERCICE ATELIER 08 — StockException
// Consignes dans README.md (§5)
// =============================================
class StockException extends Exception
{
    public function __construct()
    {
        parent::__construct('Ce livre est actuellement indisponible.');
    }
}
