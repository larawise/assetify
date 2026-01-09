<?php

namespace Larawise\Assetify;

use Illuminate\Contracts\Routing\UrlGenerator;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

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
class AssetifyBuilder
{
    /**
     * The URL generator instance.
     *
     * @var UrlGenerator
     */
    protected $url;

    /**
     * Create a new builder instance.
     *
     * @param UrlGenerator $url
     *
     * @return void
     */
    public function __construct($url)
    {
        $this->url = $url;
    }

    /**
     * Generate an HTML script tag to include a JavaScript file.
     *
     * @param string $url
     * @param array $attributes
     * @param bool|null $secure
     *
     * @return HtmlString
     */
    public function script($url, $attributes = [], $secure = null)
    {
        // If the URL is empty, return an empty HtmlString
        if (Str::of($url)->trim()->isEmpty()) {
            return new HtmlString();
        }

        // Set the 'src' attribute with the asset URL
        $attributes['src'] = $this->url->asset($url, $secure);

        // Generate the <script> tag
        $attributesString = $this->attributes($attributes);
        return $this->toHtmlString("<script{$attributesString}></script>");
    }

    /**
     * Generate an HTML link tag to include a CSS file.
     *
     * @param string $url
     * @param array $attributes
     * @param bool|null $secure
     *
     * @return HtmlString
     */
    public function style($url, $attributes = [], $secure = null)
    {
        // If the URL is empty, return an empty HtmlString
        if (Str::of($url)->trim()->isEmpty()) {
            return new HtmlString();
        }

        // Default attributes for <link> tag
        $defaults = [
            'media' => 'all',
            'type' => 'text/css',
            'rel' => 'stylesheet',
        ];

        // Merge default attributes with user-provided attributes
        $attributes = array_merge($defaults, $attributes);

        // Set the 'href' attribute with the asset URL
        $attributes['href'] = $this->url->asset($url, $secure);

        // Generate the <link> tag
        $attributesString = $this->attributes($attributes);
        return $this->toHtmlString("<link{$attributesString}>");
    }

    /**
     * Build an HTML attribute string from an array of attributes.
     *
     * @param array $attributes
     *
     * @return string
     */
    protected function attributes($attributes)
    {
        $html = [];

        // Iterate through the attributes array
        foreach ($attributes as $key => $value) {
            // Generate the attribute element
            $element = is_numeric($key) ? $key : $this->attributeElement($key, $value);

            // Skip empty elements
            if (empty($element)) {
                continue;
            }

            // Add the attribute to the HTML array
            $html[] = $element;
        }

        // Return the attribute string
        return count($html) > 0 ? ' ' . implode(' ', $html) : '';
    }

    /**
     * Convert a string to an HtmlString object.
     *
     * @param string|null $html
     *
     * @return HtmlString
     */
    protected function toHtmlString($html)
    {
        return new HtmlString($html);
    }

    /**
     * Build a single HTML attribute element.
     *
     * @param string $key
     * @param array|bool|string|null $value
     *
     * @return string|null
     */
    protected function attributeElement($key, $value)
    {
        // Treat boolean attributes as HTML properties
        if (is_bool($value) && $key !== 'value') {
            return $value ? $key : '';
        }

        // Handle array values for the 'class' attribute
        if (is_array($value) && $key === 'class') {
            return 'class="' . implode(' ', $value) . '"';
        }

        // Return the attribute string if the value is not empty
        if (Str::of($value)->isNotEmpty()) {
            return $key . '="' . e($value, false) . '"';
        }

        // Return null for empty attributes
        return null;
    }
}
