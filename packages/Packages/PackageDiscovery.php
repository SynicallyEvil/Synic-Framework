<?php

namespace Synic\Packages\Packages;

/**
 * Discovers package metadata without requiring Composer at runtime.
 * A package may provide packages/Foo/synic.json with name/version metadata.
 */
final class PackageDiscovery
{
    public function discover(string $packagesPath): array
    {
        $found = [];
        foreach (glob(rtrim($packagesPath, '/\\') . '/*/synic.json') ?: [] as $file) {
            $data = json_decode((string)file_get_contents($file), true);
            if (!is_array($data) || empty($data['name'])) continue;
            $data['_file'] = $file;
            $found[] = $data;
        }
        return $found;
    }

    public function register(PackageRegistry $registry, string $packagesPath): PackageRegistry
    {
        foreach ($this->discover($packagesPath) as $package) {
            $registry->register($package['name'], $package['version'] ?? 'dev', $package);
        }
        return $registry;
    }
}
