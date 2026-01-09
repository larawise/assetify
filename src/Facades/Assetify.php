<?php

namespace Larawise\Assetify\Facades;

use Illuminate\Support\Facades\Facade;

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
 *
 * @method static \Larawise\Assetify\Assetify pushScripts(array|string $assets)
 * @method static \Larawise\Assetify\Assetify pushStyles(array|string $assets)
 * @method static \Larawise\Assetify\Assetify pushStylesDirectly(array|string $assets, array $attributes)
 * @method static \Larawise\Assetify\Assetify pushScriptsDirectly(array|string $assets, string $location, array $attributes)
 * @method static \Larawise\Assetify\Assetify forgetStyles(array|string $assets)
 * @method static \Larawise\Assetify\Assetify forgetScripts(array|string $assets)
 * @method static \Larawise\Assetify\Assetify forgetItemDirectly(array|string $assets, ?string $location = null)
 * @method static array scripts(?string $location = null)
 * @method static array styles(array $lastStyles = [])
 * @method static string scriptToHtml(string $name)
 * @method static string styleToHtml(string $name)
 * @method static string version()
 * @method static \Larawise\Assetify\Assetify vue()
 * @method static \Larawise\Assetify\Assetify disableVue()
 * @method static bool hasVue()
 * @method static \Larawise\Assetify\AssetifyBuilder builder()
 * @method static string renderHeader(array $lastStyles = [])
 * @method static string renderFooter()
 *
 * @see \Larawise\Assetify\Assetify
 */
class Assetify extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'assetify';
    }
}
