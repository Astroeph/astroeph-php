<?php

declare(strict_types=1);

namespace AstroEph;

/** How rising and setting are defined. */
final readonly class RiseSetOptions
{
    public function __construct(
        public Refraction $refraction = Refraction::Standard,
        /** Edge of the disc. */
        public Limb $limb = Limb::Upper,
        /** Apparent altitude of the horizon, degrees. */
        public float $horizonAltitudeDeg = 0.0,
        /** For Refraction::Bennett. */
        public float $pressureHpa = 1010.0,
        /** For Refraction::Bennett. */
        public float $temperatureC = 10.0,
    ) {
    }

    /**
     * The Sun's "rise" and "set" are the begin of morning twilight and the end of evening twilight.
     */
    public static function twilight(Twilight $twilight): self
    {
        return new self(Refraction::None, Limb::Center, -6.0 * ($twilight->value + 1));
    }

    /** @internal */
    public function native(): \FFI\CData
    {
        $n = Native::make('aeph_rise_set_options[1]');
        $n[0]->refraction = $this->refraction->value;
        $n[0]->limb = $this->limb->value;
        $n[0]->horizon_altitude_deg = $this->horizonAltitudeDeg;
        $n[0]->pressure_hpa = $this->pressureHpa;
        $n[0]->temperature_c = $this->temperatureC;
        return $n;
    }
}
