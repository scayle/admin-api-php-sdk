<?php

declare(strict_types=1);

/*
 * This file is part of the AdminAPI PHP SDK provided by SCAYLE GmbH.
 *
 * (c) SCAYLE GmbH <https://www.scayle.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Scayle\Cloud\AdminApi\Models;

/**
 * @property string $metaTitle The `<title>` used for the filtered shop category page. Mandatory.
 * @property string $metaDescription The `<meta name="description">` used for the filtered shop category page. Mandatory.
 * @property bool $allowSearchEngineIndexing Whether search engines are allowed to index the filtered shop category page. If false, `noindex` should be emitted.
 * @property string $seoHeadline SEO headline rendered on the filtered shop category page. Mandatory.
 * @property string $seoDescription SEO description rendered on the filtered shop category page body. Mandatory.
 * @property string $canonicalUrl Canonical URL for the filtered shop category page.
 */
class ShopCategoryCountrySeoFilterConditionSeo extends ApiObject
{
    /** @var array<string, bool|string> */
    protected array $defaultValues = [];

    /** @var array<string, string> */
    protected array $classMap = [];

    /** @var array<string, string> */
    protected array $collectionClassMap = [];

    /**
     * @var array<string, array{discriminator: string, mapping: array<string, string>}>
     */
    protected array $polymorphic = [];

    /**
     * @var array<string, array{discriminator: string, mapping: array<string, string>}>
     */
    protected array $polymorphicCollections = [];
}
