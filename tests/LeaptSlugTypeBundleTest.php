<?php

declare(strict_types=1);

namespace Leapt\SlugTypeBundle\Tests;

use Leapt\SlugTypeBundle\LeaptSlugTypeBundle;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\PrependExtensionInterface;
use Symfony\Component\Filesystem\Filesystem;

final class LeaptSlugTypeBundleTest extends TestCase
{
    private string $frameworkBundleDir;

    protected function setUp(): void
    {
        $this->frameworkBundleDir = sys_get_temp_dir() . '/leapt_slug_type_' . bin2hex(random_bytes(4));
        mkdir($this->frameworkBundleDir . '/Resources/config', 0o777, true);
    }

    protected function tearDown(): void
    {
        (new Filesystem())->remove($this->frameworkBundleDir);
    }

    /**
     * @param array<string, array{path: string}> $extraBundles
     */
    #[DataProvider('provideAssetMapperSetups')]
    public function testAssetMapperPathIsPrepended(bool $hasLegacyConfigFile, array $extraBundles, bool $expectPath): void
    {
        if ($hasLegacyConfigFile) {
            touch($this->frameworkBundleDir . '/Resources/config/asset_mapper.php');
        }

        $builder = new ContainerBuilder();
        $builder->setParameter('kernel.environment', 'test');
        $builder->setParameter('kernel.build_dir', sys_get_temp_dir());
        $builder->setParameter('kernel.bundles_metadata', [
            'FrameworkBundle' => ['path' => $this->frameworkBundleDir],
        ] + $extraBundles);

        $bundle = new LeaptSlugTypeBundle();
        $extension = $bundle->getContainerExtension();
        self::assertInstanceOf(PrependExtensionInterface::class, $extension);
        $builder->registerExtension($extension);
        $extension->prepend($builder);

        $paths = [];
        foreach ($builder->getExtensionConfig('framework') as $config) {
            if (\is_array($config) && \is_array($config['asset_mapper'] ?? null) && \is_array($config['asset_mapper']['paths'] ?? null)) {
                $paths += $config['asset_mapper']['paths'];
            }
        }

        self::assertSame($expectPath, \in_array('@leapt/slug-type-bundle', $paths, true));
    }

    /**
     * @return iterable<string, array{bool, array<string, array{path: string}>, bool}>
     */
    public static function provideAssetMapperSetups(): iterable
    {
        yield 'Symfony < 8.2: FrameworkBundle provides the AssetMapper config' => [true, [], true];
        yield 'Symfony >= 8.2: AssetMapperBundle is registered' => [false, ['AssetMapperBundle' => ['path' => '/tmp']], true];
        yield 'AssetMapper is not enabled' => [false, [], false];
    }
}
