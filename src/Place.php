<?php

declare(strict_types=1);

namespace AstroEph;

/** A place on the Earth. */
final readonly class Place
{
    public function __construct(
        /** Degrees, north positive. */
        public float $latitudeDeg,
        /** Degrees, east positive. */
        public float $longitudeDeg,
        /** Metres above sea level. */
        public float $heightM = 0.0,
    ) {
    }

    /** @internal */
    public function native(): \FFI\CData
    {
        $n = Native::make('aeph_place[1]');
        $n[0]->latitude_deg = $this->latitudeDeg;
        $n[0]->longitude_deg = $this->longitudeDeg;
        $n[0]->height_m = $this->heightM;
        return $n;
    }
}
