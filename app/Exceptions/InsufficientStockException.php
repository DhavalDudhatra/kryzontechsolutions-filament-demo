<?php

namespace App\Exceptions;

use RuntimeException;

/** Thrown when a stock-out would drive a warehouse balance below zero. */
class InsufficientStockException extends RuntimeException {}
