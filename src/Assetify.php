<?php

namespace Larawise\Assetify;

use Illuminate\Config\Repository;
use Illuminate\Support\Arr;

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
class Assetify
{
    /**
     * The configuration array for assets.
     *
     * @var array
     */
    protected $config;

    /**
     * An instance of the AssetBuilder class used for building assets.
     *
     * @var AssetifyBuilder
     */
    protected $builder;

    /**
     * List of script assets.
     *
     * @var array
     */
    protected $scripts = [];

    /**
     * List of style assets.
     *
     * @var array
     */
    protected $styles = [];

    /**
     * The status of VueJS scripts.
     *
     * @var bool
     */
    protected $vue = false;

    /**
     * Scripts appended to header or footer.
     *
     * @var array
     */
    protected $appendedScripts = [
        'header' => [],
        'footer' => [],
    ];

    /**
     * List of styles appended directly.
     *
     * @var array
     */
    protected $appendedStyles = [];

    /**
     * The build version string.
     *
     * @var string
     */
    protected $build = '';

    /**
     * Create a new assetify instance.
     *
     * @param Repository $config
     * @param AssetifyBuilder $builder
     *
     * @return void
     */
    public function __construct(Repository $config, AssetifyBuilder $builder)
    {
        $this->config = $config->get('assetify');
        $this->scripts = $this->config['scripts'];
        $this->styles = $this->config['styles'];
        $this->builder = $builder;
    }

    /**
     * Add scripts to the asset list.
     *
     * @param array|string $assets
     *
     * @return static
     */
    public function pushScripts($assets)
    {
        $this->scripts = array_merge($this->scripts, (array) $assets);

        return $this;
    }

    /**
     * Add styles to the asset list.
     *
     * @param array|string $assets
     *
     * @return static
     */
    public function pushStyles($assets)
    {
        $this->styles = array_merge($this->styles, (array) $assets);

        return $this;
    }

    /**
     * Add styles directly to the appended styles list.
     *
     * @param array|string $assets
     * @param array $attributes
     *
     * @return static
     */
    public function pushStylesDirectly($assets, $attributes = [])
    {
        foreach ((array) $assets as &$item) {
            $item = ltrim(trim($item), '/');

            if (! in_array($item, $this->appendedStyles)) {
                $this->appendedStyles[$item] = [
                    'src' => $item,
                    'attributes' => $attributes,
                ];
            }
        }

        return $this;
    }

    /**
     * Add scripts directly to the appended scripts list.
     *
     * @param array|string $assets
     * @param string $location
     * @param array $attributes
     *
     * @return static
     */
    public function pushScriptsDirectly($assets, $location = 'footer', $attributes = [])
    {
        foreach ((array)$assets as &$item) {
            $item = ltrim(trim($item), '/');

            if (! in_array($item, $this->appendedScripts[$location])) {
                $this->appendedScripts[$location][$item] = [
                    'src' => $item,
                    'attributes' => $attributes,
                ];
            }
        }

        return $this;
    }

    /**
     * Remove styles from the asset list.
     *
     * @param array|string $assets
     *
     * @return static
     */
    public function forgetStyles($assets)
    {
        if (empty($this->styles)) {
            return $this;
        }

        foreach ((array)$assets as $rem) {
            $index = array_search($rem, $this->styles);

            if ($index === false) {
                continue;
            }

            Arr::forget($this->styles, $index);
        }

        return $this;
    }

    /**
     * Remove scripts from the asset list.
     *
     * @param array|string $assets
     *
     * @return static
     */
    public function forgetScripts($assets)
    {
        if (empty($this->scripts)) {
            return $this;
        }

        foreach ((array)$assets as $rem) {
            $index = array_search($rem, $this->scripts);

            if ($index === false) {
                continue;
            }

            Arr::forget($this->scripts, $index);
        }

        return $this;
    }

    /**
     * Remove appended items directly from the scripts list based on location.
     *
     * @param array|string $assets
     * @param string|null $location
     *
     * @return static
     */
    public function forgetItemDirectly($assets, $location = null)
    {
        foreach ((array)$assets as $item) {
            $item = ltrim(trim($item), '/');
            if ($location && in_array($location, ['header', 'footer'])) {
                Arr::forget($this->appendedScripts[$location], $item);
            } else {
                Arr::forget($this->appendedScripts['header'], $item);
                Arr::forget($this->appendedScripts['footer'], $item);
            }
        }

        return $this;
    }

    /**
     * Get all scripts in the current module based on location (header or footer).
     *
     * @param string|null $location
     *
     * @return array
     */
    public function scripts($location = null)
    {
        $scripts = [];
        $this->scripts = array_unique($this->scripts);

        foreach ($this->scripts as $script) {
            $configName = 'resources.scripts.' . $script;
            if (!empty($location) && $location !== Arr::get($this->config, $configName . '.location')) {
                continue; // Skip assets that don't match this location
            }
            $scripts = array_merge($scripts, $this->scriptItem($location, $configName, $script));
        }

        return array_merge($scripts, Arr::get($this->appendedScripts, $location, []));
    }

    /**
     * Get all CSS styles in the current module. Append the last CSS styles to the current module.
     *
     * @param array $lastStyles
     *
     * @return array
     */
    public function styles($lastStyles = [])
    {
        $styles = [];
        if (!empty($lastStyles)) {
            $this->styles = array_merge($this->styles, $lastStyles);
        }
        $this->styles = array_unique($this->styles);

        foreach ($this->styles as $style) {
            $configName = 'resources.styles.' . $style;
            $styles = array_merge($styles, $this->source($configName));
        }

        return array_merge($styles, $this->appendedStyles);
    }

    /**
     * Convert a script asset to its HTML representation.
     *
     * @param string $name
     *
     * @return string|null
     */
    public function scriptToHtml($name)
    {
        return $this->itemToHtml($name, 'script');
    }

    /**
     * Convert a style asset to its HTML representation.
     *
     * @param string $name
     *
     * @return string|null
     */
    public function styleToHtml($name)
    {
        return $this->itemToHtml($name);
    }

    /**
     * Get a script item based on location and configuration name.
     *
     * @param string $location
     * @param string $configName
     * @param string $script
     *
     * @return array
     */
    protected function scriptItem($location, $configName, $script)
    {
        $scripts = $this->source($configName, $location);
        if (Arr::get($this->config, $configName . '.include_style')) {
            $this->pushStyles([$script]);
        }
        return $scripts;
    }

    /**
     * Convert an asset item to its HTML representation.
     *
     * @param string $name
     * @param string $type
     *
     * @return string
     */
    protected function itemToHtml($name, $type = 'style')
    {
        $html = '';
        if (!in_array($type, ['style', 'script'])) {
            return $html;
        }

        $configName = 'resources.' . $type . 's.' . $name;
        if (!Arr::has($this->config, $configName)) {
            return $html;
        }

        $src = $this->sourceLink($configName);
        foreach ((array)$src as $item) {
            $html .= $this->builder->{$type}($item, ['class' => 'hidden'])->toHtml();
        }

        return $html;
    }

    /**
     * Get the source URL for an asset item based on its configuration name.
     *
     * @param string $configName
     *
     * @return array|string
     */
    protected function sourceLink($configName)
    {
        if (!Arr::has($this->config, $configName)) {
            return '';
        }

        $src = Arr::get($this->config, $configName . '.src.local');
        if ($this->isUsingCdn($configName)) {
            $src = Arr::get($this->config, $configName . '.src.cdn');
        }

        return $src;
    }

    /**
     * Determine if the asset should use CDN based on its configuration name.
     *
     * @param string $configName
     *
     * @return bool
     */
    protected function isUsingCdn($configName)
    {
        return Arr::get($this->config, $configName . '.use_cdn', false) && !$this->config['offline'];
    }

    /**
     * Get the source details for an asset item based on its configuration name and location.
     *
     * @param string $configName
     * @param string|null $location
     *
     * @return array
     */
    protected function source($configName, $location = null)
    {
        $isUsingCdn = $this->isUsingCdn($configName);
        $attributes = $isUsingCdn ? [] : Arr::get($this->config, $configName . '.attributes', []);
        $src = $this->sourceLink($configName);
        $scripts = [];

        foreach ((array)$src as $s) {
            if (!$s) {
                continue;
            }

            $scripts[] = [
                'src' => $s,
                'attributes' => $attributes,
            ];
        }

        if (empty($src) && $isUsingCdn && $location === 'header' && Arr::has($this->config, $configName . '.fallback')) {
            $scripts[] = [
                'src' => $src,
                'fallback' => Arr::get($this->config, $configName . '.fallback'),
                'fallbackURL' => Arr::get($this->config, $configName . '.src.local'),
            ];
        }

        return $scripts;
    }

    /**
     * Get the build version string.
     *
     * @return string
     */
    public function version()
    {
        return $this->build = $this->config['version_status'] ? '?v=' . $this->config['version'] : '';
    }

    /**
     * Get the asset builder instance.
     *
     * @return AssetifyBuilder
     */
    public function builder()
    {
        return $this->builder;
    }

    /**
     * Enable the use of Vue.js by pushing the necessary scripts.
     *
     * @return self
     */
    public function vue()
    {
        // Add Vue.js and application-specific scripts to the stack
        $this->pushScripts(['vue', 'vue-app']);

        // Set the internal flag to true
        $this->vue = true;

        return $this;
    }

    /**
     * Check if Vue.js is enabled.
     *
     * @return bool
     */
    public function hasVue()
    {
        // Return the internal flag indicating if Vue.js is enabled
        return $this->vue;
    }

    /**
     * Disable the use of Vue.js by removing the necessary scripts.
     *
     * @return self
     */
    public function disableVue()
    {
        // Remove Vue.js and application-specific scripts from the stack
        $this->forgetScripts(['vue', 'vue-app']);

        // Set the internal flag to false
        $this->vue = false;

        return $this;
    }

    /**
     * Render the header assets including styles and scripts.
     *
     * @param array $lastStyles
     *
     * @return string
     */
    public function renderHeader($lastStyles = [])
    {
        $styles = $this->styles($lastStyles);

        $headScripts = $this->scripts('header');

        return view('assetify::header', compact('styles', 'headScripts'))->render();
    }

    /**
     * Render the footer assets including scripts.
     *
     * @return string
     */
    public function renderFooter()
    {
        $bodyScripts = $this->scripts('footer');

        return view('assetify::footer', compact('bodyScripts'))->render();
    }
}
