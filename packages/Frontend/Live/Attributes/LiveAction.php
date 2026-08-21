<?php

namespace Synic\Packages\Frontend\Live\Attributes;

use Attribute;

/** Mark a public method as callable from the Synic Live browser bridge. */
#[Attribute(Attribute::TARGET_METHOD)]
final class LiveAction {}
