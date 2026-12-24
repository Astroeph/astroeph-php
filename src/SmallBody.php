<?php

declare(strict_types=1);

namespace AstroEph;

/** An asteroid or comet followed along its orbit; from Engine::smallBody. */
final class SmallBody
{
    /** @internal */
    public function __construct(private ?\FFI\CData $pointer)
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
            Native::library()->aeph_small_body_close($this->pointer);
            $this->pointer = null;
        }
    }

    /** @internal */
    public function handle(): \FFI\CData
    {
        return $this->pointer
            ?? throw new AstroEphException('this small body is closed', ErrorCode::Null);
    }
}
