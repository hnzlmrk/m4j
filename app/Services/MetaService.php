<?php

namespace App\Services;

use DOMDocument;
use Exception;

class MetaService
{
    public static $meta = [];
    private static $dom = null;

    /**
     * Get meta data from HTML content.
     *
     * @param string $html The HTML content to parse for meta tags.
     *
     * @throws Exception
     */
    public static function getFrom($html)
    {
        try {
            // Convert HTML to UTF-8 encoding if not already UTF-8
            if (mb_detect_encoding($html, 'UTF-8', true) === false) {
                $html = mb_convert_encoding($html, 'UTF-8');
            }

            // Increase memory limit and initialize DOMDocument
            ini_set('memory_limit', '512M');
            self::$dom = new DOMDocument('1.0', 'UTF-8');
            libxml_use_internal_errors(true);
            self::$dom->loadHTML('<?xml encoding="utf-8" ?>' . $html);
            libxml_clear_errors();

            // Initialize meta array and fetch meta tags
            self::$meta = [];
            self::getMetaTitle();
            self::getMetaDescription();
            self::getMetaKeywords();
            self::getMetaImage();
            self::getMetaVideo();
            self::getMetaAudio();
        } catch (Exception $e) {
            throw new Exception("Error parsing HTML content: " . $e->getMessage(), $e->getCode(), $e);
        }

        return self::$meta;
    }

    /**
     * Get the meta title from the HTML content.
     *
     * @return string|null The meta title or null if not found.
     */
    protected static function getMetaTitle()
    {
        $nodes = self::$dom->getElementsByTagName('title');
        self::$meta['title'] = $nodes->length > 0 ? $nodes->item(0)->nodeValue : null;
    }

    /**
     * Get the meta description from the HTML content.
     *
     * @return string|null The meta description or null if not found.
     */
    protected static function getMetaDescription()
    {
        self::$meta['description'] = self::getMetaTagContent('name', 'description');
    }

    /**
     * Get the meta keywords from the HTML content.
     *
     * @return string|null The meta keywords or null if not found.
     */
    protected static function getMetaKeywords()
    {
        $keywords = self::getMetaTagContent('name', 'keywords');
        if (is_null($keywords)) {
            $keywords = self::getMetaTagContent('name', 'news_keywords');
        }
        self::$meta['keywords'] = $keywords;
    }

    /**
     * Get the meta image URL from the HTML content.
     *
     * @return string|null The meta image URL or null if not found.
     */
    protected static function getMetaImage()
    {
        self::$meta["image"] = self::getMetaTagContent('property', 'og:image');
    }

    /**
     * Get the meta video URL from the HTML content.
     *
     * @return string|null The meta video URL or null if not found.
     */
    protected static function getMetaVideo()
    {
        self::$meta["video"] = self::getMetaTagContent('property', 'og:video');
    }

    /**
     * Get the meta audio URL from the HTML content.
     *
     * @return string|null The meta audio URL or null if not found.
     */
    protected static function getMetaAudio()
    {
        self::$meta["audio"] = self::getMetaTagContent('property', 'og:audio');
    }

    /**
     * Helper function to get the content of a meta tag based on attribute name and value.
     *
     * @param string $attributeName The attribute name of the meta tag.
     * @param string $attributeValue The attribute value of the meta tag.
     *
     * @return string|null The content of the meta tag or null if not found.
     */
    protected static function getMetaTagContent($attributeName, $attributeValue)
    {
        $metaTags = self::$dom->getElementsByTagName('meta');
        foreach ($metaTags as $metaTag) {
            if ($metaTag->getAttribute($attributeName) === $attributeValue) {
                return $metaTag->getAttribute('content');
            }
        }
        return null;
    }
}
