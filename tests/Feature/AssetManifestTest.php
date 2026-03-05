<?php

namespace Tests\Feature;

use Tests\TestCase;

class AssetManifestTest extends TestCase
{
    public function test_vite_manifest_exists(): void
    {
        $manifestPath = public_path('build/manifest.json');

        if (!file_exists($manifestPath)) {
            $manifestPath = public_path('build/.vite/manifest.json');
        }

        $this->assertFileExists($manifestPath);
    }
}
