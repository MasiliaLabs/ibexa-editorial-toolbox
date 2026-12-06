<?php

declare(strict_types=1);

namespace Masilia\EditorialToolbox\Site;

use Ibexa\Contracts\Core\SiteAccess\ConfigResolverInterface;
use Masilia\Contracts\IbexaSites\CurrentSite;

/**
 * The siteaccess of the admin where the editor of the current site works: the first admin siteaccess of the site, when
 * `masilia/ibexa-sites` is installed and the site of a front siteaccess has one, else the admin_siteaccess setting.
 *
 * @internal
 */
final readonly class AdminSiteaccess
{
    public function __construct(
        private ConfigResolverInterface $config,
        private ?CurrentSite $currentSite = null,
    ) {
    }

    public function name(): string
    {
        return $this->ofTheSite() ?? (string) $this->config->getParameter('admin_siteaccess', 'masilia_editorial_toolbox');
    }

    private function ofTheSite(): ?string
    {
        $siteaccess = $this->currentSite?->siteaccess();
        $site = $this->currentSite?->site();
        if ($siteaccess === null || $site === null || $site->isAdmin($siteaccess)) {
            return null;
        }
        $name = $site->adminSiteaccesses[0]->name ?? $site->adminSiteaccess;

        return $name === null || $name === '' ? null : $name;
    }
}
