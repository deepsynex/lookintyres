<?php

namespace App\Feed;

use RuntimeException;

/** The uploaded file is incomplete or broken; keep serving the last good snapshot and retry. */
class InvalidFeedException extends RuntimeException {}
