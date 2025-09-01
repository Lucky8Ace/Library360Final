<?php
// DEV-ONLY STUBS FOR INTELEPHENSE
// These are NOT loaded at runtime; they only help the VS Code indexer.

namespace MongoDB\BSON {

    /**
     * Minimal stub for ObjectId.
     * Real implementation is provided by the MongoDB PHP extension.
     */
    final class ObjectId implements \Stringable {
        public function __construct(?string $id = null) {}
        public function __toString(): string { return ''; }
        public function getTimestamp(): int { return 0; }
    }

    /**
     * Stub for UTCDateTime.
     */
    final class UTCDateTime implements \Stringable {
        /** @param int|string|\DateTimeInterface|null $milliseconds */
        public function __construct($milliseconds = null) {}
        public function toDateTime(): \DateTimeInterface { return new \DateTime(); }
        public function __toString(): string { return ''; }
    }
}
