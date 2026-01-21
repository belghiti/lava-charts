<?php

namespace Khill\Lavacharts\Support;

use Carbon\Carbon;

class JavascriptDate extends Carbon
{
    /**
     * JavascriptDate constructor.
     *
     * @param DateTimeInterface|string|null $time
     * @param DateTimeZone|string|null      $timezone
     */
    public function __construct($time = null, $timezone = null)
    {
        parent::__construct($time, $timezone);
    }

    /**
     * Create a new JavascriptDate instance.
     *
     * @param int|null $year
     * @param int|null $month
     * @param int|null $day
     * @param int|null $hour
     * @param int|null $minute
     * @param int|null $second
     * @param mixed    $timezone
     * @return static
     */
    public static function createFromJs($year = null, $month = null, $day = null, $hour = null, $minute = null, $second = null, $timezone = null)
    {
        $defaults = array_combine(array(
            'year',
            'month',
            'day',
            'hour',
            'minute',
            'second',
        ), explode('-', date('Y-n-j-G-i-s', time())));

        $year   = $year   !== null ? $year   : $defaults['year'];
        $month  = $month  !== null ? $month + 1 : $defaults['month'];
        $day    = $day    !== null ? $day    : $defaults['day'];
        $hour   = $hour   !== null ? $hour   : $defaults['hour'];
        $minute = $minute !== null ? $minute : $defaults['minute'];
        $second = $second !== null ? $second : $defaults['second'];

        return new static(sprintf('%s-%s-%s %s:%02s:%02s', $year, $month, $day, $hour, $minute, $second), $timezone);
    }

}
