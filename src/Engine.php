<?php

declare(strict_types=1);

namespace AstroEph;

/**
 * Loaded ephemeris data and everything calculated from it. Load one and use it for everything.
 *
 * Methods throw an AstroEphException when something goes wrong.
 */
final class Engine
{
    private function __construct(private ?\FFI\CData $pointer)
    {
    }

    public function __destruct()
    {
        $this->close();
    }

    private function __clone()
    {
    }

    /** Frees the memory now instead of when the object is no longer used. */
    public function close(): void
    {
        if ($this->pointer !== null) {
            Native::library()->aeph_close($this->pointer);
            $this->pointer = null;
        }
    }

    private function handle(): \FFI\CData
    {
        return $this->pointer
            ?? throw new AstroEphException('this engine is closed', ErrorCode::Null);
    }

    // ---- Data

    /** The data inside this package. */
    public static function loadBuiltIn(): self
    {
        return self::open('aeph_load_built_in');
    }

    /** A data file on disk: .aeph, or a NASA .bsp file. */
    public static function loadFile(string $path): self
    {
        return self::open('aeph_load_file', $path);
    }

    /** A data file already in memory. */
    public static function loadBytes(string $bytes): self
    {
        return self::open('aeph_load_bytes', Native::bytes($bytes), \strlen($bytes));
    }

    private static function open(string $function, mixed ...$arguments): self
    {
        $out = Native::make('aeph_engine *[1]');
        $arguments[] = $out;
        Native::call($function, ...$arguments);
        return new self($out[0]);
    }

    /** Adds another data file; where files overlap, the later one is used. */
    public function addFile(string $path): void
    {
        Native::call('aeph_add_file', $this->handle(), $path);
    }

    /** As addFile, from memory. */
    public function addBytes(string $bytes): void
    {
        Native::call('aeph_add_bytes', $this->handle(), Native::bytes($bytes), \strlen($bytes));
    }

    /**
     * Unpacks the data for the Sun, the Moon and the planets from `$start` to `$end` (up to 500
     * years) ahead of time. Without it the first query there takes some milliseconds longer.
     *
     * It returns when it is done: about half a second for a century. What is unpacked is lost when
     * the PHP process ends, and no other process has it. So this is for programs that keep running
     * (queue workers, long calculations), not for single web requests. All engines of the process
     * with the built-in data share it; an engine with a data file keeps its own.
     */
    public function prepare(Time $start, Time $end): void
    {
        Native::call('aeph_prepare', $this->handle(), $start->native(), $end->native());
    }

    /**
     * First and last moment for which the data give a body and everything it is given relative to;
     * null if there is none. Seen from the Earth it needs data from minutes to hours earlier, as
     * light takes time.
     *
     * @return array{Time, Time}|null
     */
    public function coverage(Body|int $body): ?array
    {
        $start = Native::make('aeph_time[1]');
        $end = Native::make('aeph_time[1]');
        $found = Native::found('aeph_coverage', $this->handle(), Native::code($body), $start, $end);
        return $found ? [Time::fromNative($start[0]), Time::fromNative($end[0])] : null;
    }

    /** Delta T (TT - UT1) and its uncertainty. */
    public function deltaT(Time $time): DeltaT
    {
        return Native::one(DeltaT::class, 'aeph_get_delta_t', $this->handle(), $time->native());
    }

    /** Uses the same Delta T (seconds) at every time; null: the built-in one. */
    public function setFixedDeltaT(?float $seconds): void
    {
        if ($seconds === null) {
            Native::call('aeph_reset_delta_t', $this->handle());
        } else {
            Native::call('aeph_set_fixed_delta_t', $this->handle(), $seconds);
        }
    }

    /** Adjusts historical Delta T to another tidal acceleration of the Moon (arcsec/century²). */
    public function setTidalAcceleration(float $arcsecPerCentury2): void
    {
        Native::call('aeph_set_tidal_acceleration', $this->handle(), $arcsecPerCentury2);
    }

    // ---- Positions

    /**
     * Where a body is in the zodiac and how it moves, seen from the Earth's centre or from a
     * place.
     */
    public function position(
        Body|int $body,
        Time $time,
        ?Place $place = null,
        Ayanamsha|CustomAyanamsha|null $sidereal = null,
    ): Position {
        return Native::one(
            Position::class,
            'aeph_get_position',
            $this->handle(),
            Native::code($body),
            $time->native(),
            $place?->native(),
            Native::zodiac($sidereal),
        );
    }

    /**
     * Several bodies at once, e.g. a whole chart: faster than one by one. The result has the keys
     * of `$bodies`.
     *
     * @param array<Body|int> $bodies
     * @return array<Position>
     */
    public function positions(
        array $bodies,
        Time $time,
        ?Place $place = null,
        Ayanamsha|CustomAyanamsha|null $sidereal = null,
    ): array {
        $handle = $this->handle();
        $count = \count($bodies);
        if ($count === 0) {
            return [];
        }
        $out = Native::makeList('aeph_position', $count);
        Native::call(
            'aeph_positions',
            $handle,
            Native::codes($bodies),
            $count,
            $time->native(),
            $place?->native(),
            Native::zodiac($sidereal),
            $out,
        );
        $i = 0;
        foreach ($bodies as $key => $_) {
            $bodies[$key] = Position::fromNative($out[$i++]);
        }
        return $bodies;
    }

    /** Position and velocity in space, seen from another body or from a place. */
    public function observe(
        Body|int $body,
        Time $time,
        Body|Place|int $from = Body::Earth,
        Correction $correction = Correction::Apparent,
        Frame $frame = Frame::TrueEclipticOfDate,
    ): State {
        return Native::one(
            State::class,
            $from instanceof Place ? 'aeph_observe_at' : 'aeph_observe',
            $this->handle(),
            Native::code($body),
            $from instanceof Place ? $from->native() : Native::code($from),
            $time->native(),
            $correction->value,
            $frame->value,
        );
    }

    /** Longitude seen from the Sun, degrees. */
    public function heliocentricLongitude(
        Body|int $body,
        Time $time,
        Ayanamsha|CustomAyanamsha|null $sidereal = null,
    ): float {
        return Native::number(
            'aeph_heliocentric_longitude',
            $this->handle(),
            Native::code($body),
            $time->native(),
            Native::zodiac($sidereal),
        );
    }

    /** Phase, brightness and size of the Moon or a planet. */
    public function appearance(Body|int $body, Time $time): Appearance
    {
        return Native::one(
            Appearance::class,
            'aeph_get_appearance',
            $this->handle(),
            Native::code($body),
            $time->native(),
        );
    }

    /** The constellation a body is in; a place matters only for the Moon. */
    public function constellation(Body|int $body, Time $time, ?Place $place = null): Constellation
    {
        return Native::one(
            Constellation::class,
            'aeph_get_constellation',
            $this->handle(),
            Native::code($body),
            $time->native(),
            $place?->native(),
        );
    }

    /** The orbit of a body at this moment. */
    public function orbit(Body|int $body, Time $time, Frame $frame = Frame::EclipticJ2000): Orbit
    {
        return Native::one(
            Orbit::class,
            'aeph_get_orbit',
            $this->handle(),
            Native::code($body),
            $time->native(),
            $frame->value,
        );
    }

    /** Altitude and azimuth of a body or star. */
    public function altitudeAzimuth(Body|Star|int $what, Place $place, Time $time): Horizontal
    {
        return Native::one(
            Horizontal::class,
            'aeph_altitude_azimuth',
            $this->handle(),
            Native::bodyOf($what),
            Native::starOf($what),
            $place->native(),
            $time->native(),
        );
    }

    /** Apparent place of a star. */
    public function starPosition(
        Star $star,
        Time $time,
        ?Place $place = null,
        Ayanamsha|CustomAyanamsha|null $sidereal = null,
    ): Position {
        return Native::one(
            Position::class,
            'aeph_star_position',
            $this->handle(),
            Native::star($star),
            $time->native(),
            $place?->native(),
            Native::zodiac($sidereal),
        );
    }

    /**
     * Follows an asteroid or comet from its published orbit, for use between `$start` and `$end`.
     */
    public function smallBody(Elements $elements, Time $start, Time $end): SmallBody
    {
        $out = Native::make('aeph_small_body *[1]');
        Native::call(
            'aeph_small_body_open',
            $this->handle(),
            $elements->native(),
            $start->native(),
            $end->native(),
            $out,
        );
        return new SmallBody($out[0]);
    }

    /** Apparent position of an asteroid or comet. */
    public function smallBodyPosition(
        SmallBody $body,
        Time $time,
        ?Place $place = null,
        Ayanamsha|CustomAyanamsha|null $sidereal = null,
    ): Position {
        return Native::one(
            Position::class,
            'aeph_small_body_position',
            $this->handle(),
            $body->handle(),
            $time->native(),
            $place?->native(),
            Native::zodiac($sidereal),
        );
    }

    // ---- Houses and local time

    /** House cusps and angles. Some systems do not exist near the poles. */
    public function houses(
        Place $place,
        Time $time,
        HouseSystem $system,
        Ayanamsha|CustomAyanamsha|null $sidereal = null,
    ): Houses {
        return Native::one(
            Houses::class,
            'aeph_get_houses',
            $this->handle(),
            $place->native(),
            $time->native(),
            $system->value,
            Native::zodiac($sidereal),
        );
    }

    /** How fast the cusps and angles move. */
    public function houseSpeeds(
        Place $place,
        Time $time,
        HouseSystem $system,
        Ayanamsha|CustomAyanamsha|null $sidereal = null,
    ): HouseSpeeds {
        return Native::one(
            HouseSpeeds::class,
            'aeph_get_house_speeds',
            $this->handle(),
            $place->native(),
            $time->native(),
            $system->value,
            Native::zodiac($sidereal),
        );
    }

    /** House of a body from its true place in the sky: 4.5 is the middle of house 4. */
    public function housePosition(
        Body|int $body,
        Place $place,
        Time $time,
        HouseSystem $system,
    ): float {
        return Native::number(
            'aeph_house_position',
            $this->handle(),
            Native::code($body),
            $place->native(),
            $time->native(),
            $system->value,
        );
    }

    /** Gauquelin sector of a body, from 1 to below 37. */
    public function gauquelinSector(Body|int $body, Place $place, Time $time): float
    {
        return Native::number(
            'aeph_gauquelin_sector',
            $this->handle(),
            Native::code($body),
            $place->native(),
            $time->native(),
        );
    }

    /** Local apparent sidereal time, degrees. */
    public function siderealTime(Time $time, float $longitudeDeg): float
    {
        return Native::number(
            'aeph_sidereal_time',
            $this->handle(),
            $time->native(),
            $longitudeDeg,
        );
    }

    /** Sundial time minus mean solar time, seconds. */
    public function equationOfTime(Time $time): float
    {
        return Native::number('aeph_equation_of_time', $this->handle(), $time->native());
    }

    // ---- Events

    /**
     * Times when a body enters a new sign (or another equal division).
     *
     * @return list<Ingress>
     */
    public function ingresses(
        Body|int $body,
        Time $start,
        Time $end,
        float $divisionDeg = 30.0,
        Ayanamsha|CustomAyanamsha|null $sidereal = null,
    ): array {
        return Native::many(
            Ingress::class,
            'aeph_ingresses',
            $this->handle(),
            Native::code($body),
            $divisionDeg,
            $start->native(),
            $end->native(),
            Native::zodiac($sidereal),
        );
    }

    /**
     * Times when a body is at a longitude, e.g. returns to its birth place.
     *
     * @return list<EventTime>
     */
    public function longitudeCrossings(
        Body|int $body,
        float $longitudeDeg,
        Time $start,
        Time $end,
        Ayanamsha|CustomAyanamsha|null $sidereal = null,
    ): array {
        return Native::many(
            EventTime::class,
            'aeph_longitude_crossings',
            $this->handle(),
            Native::code($body),
            $longitudeDeg,
            $start->native(),
            $end->native(),
            Native::zodiac($sidereal),
        );
    }

    /**
     * The same for longitudes seen from the Sun.
     *
     * @return list<EventTime>
     */
    public function heliocentricCrossings(
        Body|int $body,
        float $longitudeDeg,
        Time $start,
        Time $end,
        Ayanamsha|CustomAyanamsha|null $sidereal = null,
    ): array {
        return Native::many(
            EventTime::class,
            'aeph_heliocentric_crossings',
            $this->handle(),
            Native::code($body),
            $longitudeDeg,
            $start->native(),
            $end->native(),
            Native::zodiac($sidereal),
        );
    }

    /**
     * Times when `$first` is exactly this angle ahead of `$second`. For an aspect on either side,
     * also search 360 minus the angle; for several bodies or angles `allAspects` is much faster.
     *
     * @return list<EventTime>
     */
    public function aspects(
        Body|int $first,
        Body|int $second,
        float $angleDeg,
        Time $start,
        Time $end,
    ): array {
        return Native::many(
            EventTime::class,
            'aeph_aspects',
            $this->handle(),
            Native::code($first),
            Native::code($second),
            $angleDeg,
            $start->native(),
            $end->native(),
        );
    }

    /**
     * Every aspect between any two of `$bodies`, in time order: when their longitudes are one of
     * these angles (0 to 180) apart, whichever is ahead.
     *
     * @param array<Body|int> $bodies
     * @param array<float|int> $anglesDeg
     * @return list<Aspect>
     */
    public function allAspects(array $bodies, array $anglesDeg, Time $start, Time $end): array
    {
        return Native::many(
            Aspect::class,
            'aeph_all_aspects',
            $this->handle(),
            Native::codes($bodies),
            \count($bodies),
            Native::numbers($anglesDeg),
            \count($anglesDeg),
            $start->native(),
            $end->native(),
        );
    }

    /**
     * New, quarter and full Moons.
     *
     * @return list<MoonPhase>
     */
    public function moonPhases(Time $start, Time $end): array
    {
        return Native::many(
            MoonPhase::class,
            'aeph_moon_phases',
            $this->handle(),
            $start->native(),
            $end->native(),
        );
    }

    /**
     * Equinoxes and solstices.
     *
     * @return list<Season>
     */
    public function seasons(Time $start, Time $end): array
    {
        return Native::many(
            Season::class,
            'aeph_seasons',
            $this->handle(),
            $start->native(),
            $end->native(),
        );
    }

    /**
     * Times when a planet turns retrograde or direct.
     *
     * @return list<Station>
     */
    public function stations(
        Body|int $body,
        Time $start,
        Time $end,
        Ayanamsha|CustomAyanamsha|null $sidereal = null,
    ): array {
        return Native::many(
            Station::class,
            'aeph_stations',
            $this->handle(),
            Native::code($body),
            $start->native(),
            $end->native(),
            Native::zodiac($sidereal),
        );
    }

    /**
     * Closest and farthest points, e.g. the Moon from the Earth.
     *
     * @return list<DistanceExtreme>
     */
    public function closestAndFarthest(
        Body|int $body,
        Body|int $center,
        Time $start,
        Time $end,
    ): array {
        return Native::many(
            DistanceExtreme::class,
            'aeph_closest_and_farthest',
            $this->handle(),
            Native::code($body),
            Native::code($center),
            $start->native(),
            $end->native(),
        );
    }

    /**
     * Times when a body crosses the ecliptic.
     *
     * @return list<LatitudeEvent>
     */
    public function nodeCrossings(Body|int $body, Time $start, Time $end): array
    {
        return Native::many(
            LatitudeEvent::class,
            'aeph_node_crossings',
            $this->handle(),
            Native::code($body),
            $start->native(),
            $end->native(),
        );
    }

    /**
     * Greatest northern and southern latitudes of a body.
     *
     * @return list<LatitudeEvent>
     */
    public function latitudeExtremes(Body|int $body, Time $start, Time $end): array
    {
        return Native::many(
            LatitudeEvent::class,
            'aeph_latitude_extremes',
            $this->handle(),
            Native::code($body),
            $start->native(),
            $end->native(),
        );
    }

    // ---- Rising and setting

    /** The next rising, setting or transit; null if there is none. */
    public function nextRiseSet(
        Body|int $body,
        Place $place,
        Time $after,
        RiseSetKind $kind,
        RiseSetOptions $options = new RiseSetOptions(),
    ): ?RiseSetEvent {
        return Native::maybe(
            RiseSetEvent::class,
            'aeph_next_rise_set',
            $this->handle(),
            Native::code($body),
            $place->native(),
            $after->native(),
            $kind->value,
            $options->native(),
        );
    }

    /**
     * All risings, settings and transits of a body or star in a period.
     *
     * @return list<RiseSetEvent>
     */
    public function riseSet(
        Body|Star|int $what,
        Place $place,
        Time $start,
        Time $end,
        RiseSetOptions $options = new RiseSetOptions(),
    ): array {
        return Native::many(
            RiseSetEvent::class,
            'aeph_rise_set',
            $this->handle(),
            Native::bodyOf($what),
            Native::starOf($what),
            $place->native(),
            $start->native(),
            $end->native(),
            $options->native(),
        );
    }

    // ---- Eclipses, occultations and transits

    /**
     * Solar eclipses anywhere on Earth.
     *
     * @return list<SolarEclipse>
     */
    public function solarEclipses(Time $start, Time $end): array
    {
        return Native::many(
            SolarEclipse::class,
            'aeph_solar_eclipses',
            $this->handle(),
            $start->native(),
            $end->native(),
        );
    }

    /**
     * Solar eclipses with their maximum at the place between `$start` and `$end`; the Sun may be
     * below the horizon.
     *
     * @return list<LocalSolarEclipse>
     */
    public function solarEclipsesAt(Place $place, Time $start, Time $end): array
    {
        return Native::many(
            LocalSolarEclipse::class,
            'aeph_solar_eclipses_at',
            $this->handle(),
            $place->native(),
            $start->native(),
            $end->native(),
        );
    }

    /** How much of the Sun is covered at a place and moment. */
    public function solarEclipseView(Place $place, Time $time): SolarEclipseView
    {
        return Native::one(
            SolarEclipseView::class,
            'aeph_get_solar_eclipse_view',
            $this->handle(),
            $place->native(),
            $time->native(),
        );
    }

    /** Where the middle of the Moon's shadow is; null if it misses the Earth. */
    public function solarEclipseCenter(Time $time): ?CentralPoint
    {
        return Native::maybe(
            CentralPoint::class,
            'aeph_solar_eclipse_center',
            $this->handle(),
            $time->native(),
        );
    }

    /** The edges of the path of totality (or of the annular eclipse) at a moment; null outside. */
    public function solarEclipseLimits(Time $time): ?PathLimits
    {
        return Native::maybe(
            PathLimits::class,
            'aeph_solar_eclipse_limits',
            $this->handle(),
            $time->native(),
        );
    }

    /**
     * Lunar eclipses.
     *
     * @return list<LunarEclipse>
     */
    public function lunarEclipses(
        Time $start,
        Time $end,
        ShadowRule $shadow = ShadowRule::Danjon,
    ): array {
        return Native::many(
            LunarEclipse::class,
            'aeph_lunar_eclipses',
            $this->handle(),
            $start->native(),
            $end->native(),
            $shadow->value,
        );
    }

    /**
     * Lunar eclipses with what a place sees; check its visibility.
     *
     * @return list<LocalLunarEclipse>
     */
    public function lunarEclipsesAt(
        Place $place,
        Time $start,
        Time $end,
        ShadowRule $shadow = ShadowRule::Danjon,
    ): array {
        return Native::many(
            LocalLunarEclipse::class,
            'aeph_lunar_eclipses_at',
            $this->handle(),
            $place->native(),
            $start->native(),
            $end->native(),
            $shadow->value,
        );
    }

    /** How deep the Moon is in the Earth's shadow at a moment. */
    public function lunarEclipseView(
        Time $time,
        ShadowRule $shadow = ShadowRule::Danjon,
    ): LunarEclipseView {
        return Native::one(
            LunarEclipseView::class,
            'aeph_get_lunar_eclipse_view',
            $this->handle(),
            $time->native(),
            $shadow->value,
        );
    }

    /**
     * Times when the Moon covers a planet or star somewhere on Earth.
     *
     * @return list<Occultation>
     */
    public function occultations(Body|Star|int $what, Time $start, Time $end): array
    {
        return Native::many(
            Occultation::class,
            'aeph_occultations',
            $this->handle(),
            Native::bodyOf($what),
            Native::starOf($what),
            $start->native(),
            $end->native(),
        );
    }

    /**
     * Times when the Moon covers a planet or star at a place.
     *
     * @return list<LocalOccultation>
     */
    public function occultationsAt(Body|Star|int $what, Place $place, Time $start, Time $end): array
    {
        return Native::many(
            LocalOccultation::class,
            'aeph_occultations_at',
            $this->handle(),
            Native::bodyOf($what),
            Native::starOf($what),
            $place->native(),
            $start->native(),
            $end->native(),
        );
    }

    /**
     * Transits of Mercury or Venus across the Sun, seen from the Earth's centre.
     *
     * @return list<Transit>
     */
    public function transits(Body|int $planet, Time $start, Time $end): array
    {
        return Native::many(
            Transit::class,
            'aeph_transits',
            $this->handle(),
            Native::code($planet),
            $start->native(),
            $end->native(),
        );
    }

    /**
     * Transits of Mercury or Venus across the Sun, seen from a place.
     *
     * @return list<LocalTransit>
     */
    public function transitsAt(Body|int $planet, Place $place, Time $start, Time $end): array
    {
        return Native::many(
            LocalTransit::class,
            'aeph_transits_at',
            $this->handle(),
            Native::code($planet),
            $place->native(),
            $start->native(),
            $end->native(),
        );
    }

    // ---- First and last visibility

    /**
     * First and last visibility of a planet or star. The arcus visionis is how far below the
     * horizon the Sun must be; Mercury to Saturn have a default.
     *
     * @return list<HeliacalEvent>
     */
    public function heliacalEvents(
        Body|Star|int $what,
        Place $place,
        Time $start,
        Time $end,
        float $arcusVisionisDeg = 0.0,
    ): array {
        return Native::many(
            HeliacalEvent::class,
            'aeph_heliacal_events',
            $this->handle(),
            Native::bodyOf($what),
            Native::starOf($what),
            $place->native(),
            $start->native(),
            $end->native(),
            $arcusVisionisDeg,
        );
    }

    /** Can the thin Moon be seen at the next sunset? Yallop's method. */
    public function crescent(
        Place $place,
        Time $start,
        CrescentSession $session = CrescentSession::Evening,
    ): ?Crescent {
        return Native::maybe(
            Crescent::class,
            'aeph_get_crescent',
            $this->handle(),
            $place->native(),
            $start->native(),
            $session->value,
        );
    }

    /** The same by Odeh's method. */
    public function crescentOdeh(
        Place $place,
        Time $start,
        CrescentSession $session = CrescentSession::Evening,
    ): ?CrescentOdeh {
        return Native::maybe(
            CrescentOdeh::class,
            'aeph_get_crescent_odeh',
            $this->handle(),
            $place->native(),
            $start->native(),
            $session->value,
        );
    }
}
