<?php

namespace Larawise\Assetify;

use Illuminate\View\Factory;
use Larawise\Packagify\Packagify;
use Larawise\Packagify\PackagifyProvider;

/**
 * Srylius - The ultimate symphony for technology architecture!
 *
 * @package     Larawise
 * @subpackage  Assetify
 * @version     v1.0.0
 * @author      Selçuk Çukur <hk@selcukcukur.com.tr>
 * @copyright   Srylius Teknoloji Limited Şirketi
 *
 * @see https://docs.larawise.com/ Larawise : Docs
 */
class AssetifyProvider extends PackagifyProvider
{
    /**
     * Configure the packagify package.
     *
     * @param Packagify $package
     *
     * @return void
     */
    public function configure(Packagify $package)
    {
        // Set the package name.
        $package->name('assetify');

        // Set the package description.
        $package->description('Assetify');

        // Enable configuration discovery for the Packagify package.
        $package->hasConfigurations();

        // Enable routes discovery for the Packagify package.
        $package->hasRoutes();

        // Enable views discovery for the Packagify package.
        $package->hasViews();

        // Enable singletons discovery for the Packagify package.
        $package->hasSingletons([
            'assetify' => fn ($app) => new Assetify($app['config'], new AssetifyBuilder($this->app['url'])),
        ]);
    }
}
