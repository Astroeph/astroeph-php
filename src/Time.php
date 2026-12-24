<?php

declare(strict_types=1);

namespace AstroEph;

/**
 * A moment. It never changes; methods return new ones.
 *
 * Year, month, day, hour and minute must be whole numbers. They may be given as `float` only so that
 * 18.75 hours is an error, and not 18 hours as PHP would make of it.
 */
final readonly class Time
{
    public function __construct(
        /** Julian date of a midnight, Terrestrial Time. */
        public float $jd1,
        /** Fraction of the day to add, Terrestrial Time. */
        public float $jd2 = 0.0,
    ) {
    }

    /** @internal */
    public static function fromNative(\FFI\CData $n): self
    {
        return new self($n->jd1, $n->jd2);
    }

    /** @internal */
    public function native(): \FFI\CData
    {
        $n = Native::make('aeph_time[1]');
        $n[0]->jd1 = $this->jd1;
        $n[0]->jd2 = $this->jd2;
        return $n;
    }

    /** From a UTC date and time (Gregorian calendar, from 1961). */
    public static function utc(
        int|float $year,
        int|float $month = 1,
        int|float $day = 1,
        int|float $hour = 0,
        int|float $minute = 0,
        float $second = 0.0,
    ): self {
        $date = [...Native::dateParts($year, $month, $day, $hour, $minute), $second];
        return Native::one(self::class, 'aeph_time_from_utc', ...$date);
    }

    /**
     * From a date (Gregorian calendar) and a local clock that is `$utcOffsetHours` ahead of UTC:
     * 5.75 for Nepal, -5 for New York in winter. Daylight saving time must be in the offset. Works
     * for any year, so use it for birth times; but dates before 15 October 1582 are usually written
     * in the Julian calendar: use `calendar` for them.
     */
    public static function local(
        int|float $year,
        int|float $month,
        int|float $day,
        int|float $hour,
        int|float $minute,
        float $second,
        float $utcOffsetHours,
    ): self {
        $date = [...Native::dateParts($year, $month, $day, $hour, $minute), $second];
        return Native::one(self::class, 'aeph_time_from_local', ...[...$date, $utcOffsetHours]);
    }

    /** From a date in another time scale or calendar, e.g. long ago. */
    public static function calendar(
        int|float $year,
        int|float $month = 1,
        int|float $day = 1,
        int|float $hour = 0,
        int|float $minute = 0,
        float $second = 0.0,
        TimeScale $scale = TimeScale::Ut1,
        Calendar $calendar = Calendar::Standard,
    ): self {
        $date = [...Native::dateParts($year, $month, $day, $hour, $minute), $second];
        return Native::one(
            self::class,
            'aeph_time_from_calendar',
            $scale->value,
            ...[...$date, $calendar->value],
        );
    }

    /** From a Julian date; `$fraction` is added, for full precision. */
    public static function julianDate(
        float $jd,
        float $fraction = 0.0,
        TimeScale $scale = TimeScale::Ut1,
    ): self {
        return Native::one(self::class, 'aeph_time_from_jd', $scale->value, $jd, $fraction);
    }

    /** From a PHP date in any time zone. */
    public static function fromDateTime(\DateTimeInterface $date): self
    {
        $utc = \DateTimeImmutable::createFromInterface($date)->setTimezone(new \DateTimeZone('UTC'));
        [$year, $month, $day, $hour, $minute, $second, $micro] = \array_map(
            \intval(...),
            \explode(' ', $utc->format('Y n j G i s u')),
        );
        return self::local($year, $month, $day, $hour, $minute, $second + $micro / 1e6, 0.0);
    }

    /** Now, from the system clock. */
    public static function now(): self
    {
        return self::fromDateTime(new \DateTimeImmutable());
    }

    /** The UTC date and time (Gregorian calendar, from 1961). */
    public function toUtc(): CivilTime
    {
        return Native::one(CivilTime::class, 'aeph_time_to_utc', $this->native());
    }

    /**
     * The date (Gregorian calendar, in every year) and time on a clock `$utcOffsetHours` ahead of
     * UTC.
     */
    public function toLocal(float $utcOffsetHours): CivilTime
    {
        return Native::one(
            CivilTime::class,
            'aeph_time_to_local',
            $this->native(),
            $utcOffsetHours,
        );
    }

    /** The date in another time scale or calendar: the reverse of `calendar`. */
    public function toCalendar(
        TimeScale $scale = TimeScale::Ut1,
        Calendar $calendar = Calendar::Standard,
    ): CivilTime {
        return Native::one(
            CivilTime::class,
            'aeph_time_to_calendar',
            $this->native(),
            $scale->value,
            $calendar->value,
        );
    }

    /** As a PHP date in UTC, to the microsecond. */
    public function toDateTime(): \DateTimeImmutable
    {
        $d = $this->toLocal(0.0);
        $micro = (int) \round($d->second * 1e6);
        return (new \DateTimeImmutable('now', new \DateTimeZone('UTC')))
            ->setDate($d->year, $d->month, $d->day)
            ->setTime($d->hour, $d->minute, \intdiv($micro, 1_000_000), $micro % 1_000_000);
    }

    /** Julian date in a time scale. */
    public function toJulianDate(TimeScale $scale = TimeScale::Ut1): float
    {
        $a = Native::make('double[1]');
        $b = Native::make('double[1]');
        Native::call('aeph_time_to_jd', $this->native(), $scale->value, $a, $b);
        return $a[0] + $b[0];
    }

    public function addSeconds(float $seconds): self
    {
        return Native::one(self::class, 'aeph_time_add_seconds', $this->native(), $seconds);
    }

    public function addDays(float $days): self
    {
        return $this->addSeconds($days * 86400.0);
    }

    /** Days from `$other` to this moment. */
    public function daysSince(self $other): float
    {
        return ($this->jd1 - $other->jd1) + ($this->jd2 - $other->jd2);
    }
}
