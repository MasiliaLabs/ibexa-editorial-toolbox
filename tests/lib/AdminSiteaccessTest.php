<?php

declare(strict_types=1);

namespace Masilia\Tests\EditorialToolbox;

use Ibexa\Contracts\Core\SiteAccess\ConfigResolverInterface;
use Masilia\Contracts\IbexaSites\CurrentSite;
use Masilia\Contracts\IbexaSites\Site;
use Masilia\Contracts\IbexaSites\SiteAccessDefinition;
use Masilia\Contracts\IbexaSites\SiteStatus;
use Masilia\EditorialToolbox\Site\AdminSiteaccess;
use PHPUnit\Framework\TestCase;

final class AdminSiteaccessTest extends TestCase
{
    private function config(): ConfigResolverInterface
    {
        $config = $this->createMock(ConfigResolverInterface::class);
        $config->method('getParameter')->willReturnCallback(
            static fn (string $name, ?string $namespace = null): mixed => $name === 'admin_siteaccess' && $namespace === 'masilia_editorial_toolbox' ? 'admin' : null
        );

        return $config;
    }

    private function current(?string $siteaccess, ?Site $site): CurrentSite
    {
        return new readonly class($siteaccess, $site) implements CurrentSite {
            public function __construct(private ?string $name, private ?Site $site)
            {
            }

            public function siteaccess(): ?string
            {
                return $this->name;
            }

            public function site(): ?Site
            {
                return $this->site;
            }
        };
    }

    /** @param list<SiteAccessDefinition> $admins */
    private function site(array $admins, ?string $adminSiteaccess = null): Site
    {
        return new Site('shop_group', 'Shop', SiteStatus::Active, 2, 'brand', [new SiteAccessDefinition('shop', ['eng-GB'], 'shop.example.org')], adminSiteaccess: $adminSiteaccess, adminSiteaccesses: $admins);
    }

    public function testTheSettingAnswersWithoutTheRegistryOfTheSites(): void
    {
        self::assertSame('admin', (new AdminSiteaccess($this->config()))->name());
    }

    public function testTheFirstAdminSiteaccessOfTheSiteComesBeforeTheSetting(): void
    {
        $site = $this->site([new SiteAccessDefinition('admin_shop', ['eng-GB'], 'admin.shop.example.org'), new SiteAccessDefinition('admin_shop_2', ['eng-GB'], 'admin2.shop.example.org')]);

        self::assertSame('admin_shop', (new AdminSiteaccess($this->config(), $this->current('shop', $site)))->name());
    }

    public function testTheAdminSiteaccessNamedOnTheSiteIsUsedWhenItHasNoDefinition(): void
    {
        self::assertSame('legacy_admin', (new AdminSiteaccess($this->config(), $this->current('shop', $this->site([], 'legacy_admin'))))->name());
    }

    public function testTheSettingAnswersWhenNoSiteHasTheSiteaccessOrTheSiteHasNoAdmin(): void
    {
        $config = $this->config();

        self::assertSame('admin', (new AdminSiteaccess($config, $this->current('legacy', null)))->name());
        self::assertSame('admin', (new AdminSiteaccess($config, $this->current(null, null)))->name());
        self::assertSame('admin', (new AdminSiteaccess($config, $this->current('shop', $this->site([]))))->name());
    }

    public function testAnAdminSiteaccessKeepsTheSetting(): void
    {
        $admin = new SiteAccessDefinition('admin_shop', ['eng-GB'], 'admin.shop.example.org');

        self::assertSame('admin', (new AdminSiteaccess($this->config(), $this->current('admin_shop', $this->site([$admin]))))->name());
    }
}
