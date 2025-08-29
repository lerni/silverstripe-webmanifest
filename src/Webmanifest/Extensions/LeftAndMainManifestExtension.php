<?php

namespace Kraftausdruck\Webmanifest\Extensions;

use SilverStripe\Core\Extension;
use SilverStripe\View\Requirements;

class LeftAndMainManifestExtension extends Extension
{
    protected function onInit(): void
    {
        Requirements::insertHeadTags('<link rel="manifest" href="/site.webmanifest">');
    }
}
