<?php

declare(strict_types=1);

namespace HiTechCloud\Paymenter\Extension\Tests;

use HiTechCloud\Paymenter\Testing\ServerTestCase;
use Paymenter\Extensions\Servers\HiTechCloudStorage\HiTechCloudStorage;

final class ExtensionTest extends ServerTestCase
{
    protected function extensionClass(): string
    {
        return HiTechCloudStorage::class;
    }

    public function testMetadata(): void
    {
        $attr = (new \ReflectionClass(HiTechCloudStorage::class))->getAttributes(\App\Attributes\ExtensionMeta::class)[0]->newInstance();
        self::assertSame('HiTechCloud Storage & Backup', $attr->name);
        self::assertSame('storage', HiTechCloudStorage::GROUP);
    }
}
