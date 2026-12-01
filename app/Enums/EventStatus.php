<?php

namespace App\Enums;

enum EventStatus: string
{
    /**
     * The event is waiting to be delivered.
     */
    case Pending = 'pending';

    /**
     * The client answered 2xx; no more attempts are needed.
     */
    case Delivered = 'delivered';

    /**
     * The retries ran out or the failure was not retryable.
     */
    case Failed = 'failed';
}
