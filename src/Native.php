<?php

declare(strict_types=1);

namespace AstroEph;

/**
 * Finds the compiled library and calls it.
 *
 * Structures are passed as arrays of one, which PHP hands over as pointers.
 *
 * @internal
 */
final class Native
{
    private const TEXT_SIZE = 512;

    private static ?\FFI $library = null;

    /** @var array<string, \FFI\CType> */
    private static array $types = [];

    public static function library(): \FFI
    {
        return self::$library ??= self::load();
    }

    private static function load(): \FFI
    {
        if (!\extension_loaded('ffi')) {
            throw new \RuntimeException('astroeph needs the PHP extension "ffi"');
        }
        $arm = \in_array(\strtolower(\php_uname('m')), ['arm64', 'aarch64'], true);
        $system = match (\PHP_OS_FAMILY) {
            'Windows' => 'windows',
            'Darwin' => 'macos',
            default => \strtolower(\PHP_OS_FAMILY),
        } . ($arm ? '-arm64' : '-x64');
        $file = match (\PHP_OS_FAMILY) {
            'Windows' => 'astroeph.dll',
            'Darwin' => 'libastroeph.dylib',
            default => 'libastroeph.so',
        };
        $path = \dirname(__DIR__) . "/prebuilt/$system/$file";
        if (!\is_file($path)) {
            throw new \RuntimeException("astroeph has no compiled library for $system");
        }
        $wrong = "$path does not belong to this version of astroeph: build it again with "
            . 'tools/build.sh, or install the package again';
        try {
            $library = \FFI::cdef((string) \file_get_contents(__DIR__ . '/native.h'), $path);
        } catch (\FFI\Exception $e) {
            if (\str_contains($e->getMessage(), 'restricted')) {
                throw new \RuntimeException(
                    'FFI is off for web requests: see "On a web server" in the README of astroeph',
                    0,
                    $e,
                );
            }
            // An old build lacks functions of native.h.
            throw new \RuntimeException($wrong, 0, $e);
        }
        if ($library->aeph_interface() !== $library->AEPH_INTERFACE) {
            throw new \RuntimeException($wrong);
        }
        return $library;
    }

    /**
     * Space for a C type. Types are kept: PHP leaks memory when a pointer is read from an array whose
     * type was made for it alone.
     */
    public static function make(string $type): \FFI\CData
    {
        $known = self::$types[$type] ??= self::library()->type($type);
        return self::library()->new($known);
    }

    /** Space for a list of any length. */
    public static function makeList(string $type, int $count): \FFI\CData
    {
        return self::library()->new("{$type}[$count]");
    }

    public static function call(string $function, mixed ...$arguments): void
    {
        self::check(self::library()->$function(...$arguments));
    }

    /** As call, but false if nothing was found. */
    public static function found(string $function, mixed ...$arguments): bool
    {
        $status = self::library()->$function(...$arguments);
        if ($status === ErrorCode::NotFound) {
            return false;
        }
        self::check($status);
        return true;
    }

    private static function check(int $status): void
    {
        if ($status !== 0) {
            $buffer = self::make('char[' . self::TEXT_SIZE . ']');
            self::library()->aeph_last_error($buffer, self::TEXT_SIZE);
            throw new AstroEphException(\FFI::string($buffer), $status);
        }
    }

    /**
     * The structure a function writes.
     *
     * @template T of object
     * @param class-string<T> $class
     * @return T
     */
    public static function one(string $class, string $function, mixed ...$arguments): object
    {
        $out = self::make(self::structure($class) . '[1]');
        $arguments[] = $out;
        self::call($function, ...$arguments);
        return $class::fromNative($out[0]);
    }

    /**
     * As one, or null if nothing was found.
     *
     * @template T of object
     * @param class-string<T> $class
     * @return T|null
     */
    public static function maybe(string $class, string $function, mixed ...$arguments): ?object
    {
        $out = self::make(self::structure($class) . '[1]');
        $arguments[] = $out;
        return self::found($function, ...$arguments) ? $class::fromNative($out[0]) : null;
    }

    /**
     * The list a function returns, read and released.
     *
     * @template T of object
     * @param class-string<T> $class
     * @return list<T>
     */
    public static function many(string $class, string $function, mixed ...$arguments): array
    {
        $out = self::make(self::structure($class) . ' *[1]');
        $count = self::make('size_t[1]');
        \array_push($arguments, $out, $count);
        self::call($function, ...$arguments);
        $list = [];
        try {
            for ($i = 0; $i < $count[0]; $i++) {
                $list[] = $class::fromNative($out[0][$i]);
            }
        } finally {
            self::library()->aeph_free($out[0]);
        }
        return $list;
    }

    /** The number a function writes. */
    public static function number(string $function, mixed ...$arguments): float
    {
        $out = self::make('double[1]');
        $arguments[] = $out;
        self::call($function, ...$arguments);
        return $out[0];
    }

    /** The text a function writes. */
    public static function text(string $function, mixed ...$arguments): string
    {
        $buffer = self::make('char[' . self::TEXT_SIZE . ']');
        \array_push($arguments, $buffer, self::TEXT_SIZE);
        self::call($function, ...$arguments);
        return \FFI::string($buffer);
    }

    /** The number that belongs to a name. */
    public static function codeOf(string $function, string $name): int
    {
        $out = self::make('int32_t[1]');
        self::call($function, $name, $out);
        return $out[0];
    }

    /** @param class-string $class */
    private static function structure(string $class): string
    {
        $name = \substr($class, \strlen(__NAMESPACE__) + 1);
        if ($name === 'CivilTime') {
            return 'aeph_date_time';
        }
        return 'aeph' . \strtolower((string) \preg_replace('/(?=[A-Z])/', '_', $name));
    }

    /** @return list<float> */
    public static function floats(\FFI\CData $numbers, int $count): array
    {
        $list = [];
        for ($i = 0; $i < $count; $i++) {
            $list[] = $numbers[$i];
        }
        return $list;
    }

    public static function bytes(string $bytes): \FFI\CData
    {
        $length = \strlen($bytes);
        $copy = self::makeList('uint8_t', $length + 1);
        \FFI::memcpy($copy, $bytes, $length);
        return $copy;
    }

    public static function code(Body|int $body): int
    {
        return $body instanceof Body ? $body->value : self::whole($body, ErrorCode::BadCode);
    }

    /** @param array<Body|int> $bodies */
    public static function codes(array $bodies): \FFI\CData
    {
        $codes = self::makeList('int32_t', \max(1, \count($bodies)));
        $i = 0;
        foreach ($bodies as $body) {
            $codes[$i++] = self::code($body);
        }
        return $codes;
    }

    /** @param array<float|int> $numbers */
    public static function numbers(array $numbers): \FFI\CData
    {
        $list = self::makeList('double', \max(1, \count($numbers)));
        $i = 0;
        foreach ($numbers as $number) {
            if (!\is_float($number) && !\is_int($number)) {
                throw new AstroEphException('a list of numbers is needed', ErrorCode::NotFinite);
            }
            $list[$i++] = (float) $number;
        }
        return $list;
    }

    /**
     * Year, month, day, hour and minute for the library.
     *
     * @return list<int>
     */
    public static function dateParts(int|float ...$parts): array
    {
        return \array_map(
            static fn (int|float $part): int => self::whole($part, ErrorCode::InvalidDate),
            \array_values($parts),
        );
    }

    /** Refuses what the library's 32-bit numbers would cut. */
    private static function whole(int|float $number, int $error): int
    {
        $whole = (int) $number;
        if ($whole != $number || $whole < -0x80000000 || $whole > 0x7FFFFFFF) {
            throw new AstroEphException("$number is not a whole number of the library", $error);
        }
        return $whole;
    }

    public static function star(Star $star): \FFI\CData
    {
        $n = self::make('aeph_star[1]');
        self::writeStar($star, $n[0]);
        return $n;
    }

    private static function writeStar(Star $star, \FFI\CData $n): void
    {
        $n->ra_deg = $star->raDeg;
        $n->dec_deg = $star->decDeg;
        $n->epoch_jd = $star->epochJd;
        $n->pm_ra_mas_yr = $star->pmRaMasYr;
        $n->pm_dec_mas_yr = $star->pmDecMasYr;
        $n->parallax_mas = $star->parallaxMas;
        $n->radial_velocity_km_s = $star->radialVelocityKmS;
    }

    /** The body of a target; 0 if it is a star. */
    public static function bodyOf(Body|Star|int $what): int
    {
        return $what instanceof Star ? 0 : self::code($what);
    }

    /** The star of a target; null if it is a body. */
    public static function starOf(Body|Star|int $what): ?\FFI\CData
    {
        return $what instanceof Star ? self::star($what) : null;
    }

    /** null is the tropical zodiac. */
    public static function zodiac(Ayanamsha|CustomAyanamsha|null $sidereal): ?\FFI\CData
    {
        if ($sidereal === null) {
            return null;
        }
        $n = self::make('aeph_zodiac[1]');
        if ($sidereal instanceof Ayanamsha) {
            $n[0]->kind = $sidereal->value;
            return $n;
        }
        $n[0]->kind = $sidereal->kind;
        $n[0]->epoch = $sidereal->epoch;
        $n[0]->value = $sidereal->value;
        if ($sidereal->star !== null) {
            self::writeStar($sidereal->star, $n[0]->star);
        }
        return $n;
    }
}
