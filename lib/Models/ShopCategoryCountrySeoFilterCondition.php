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
 * @property ShopCategoryCountrySeoFilterConditionFilter[] $filters The filters of the condition, one to 5. Each attribute group may appear only once per condition.
 * @property ShopCategoryCountrySeoFilterConditionSeo $seo
 */
class ShopCategoryCountrySeoFilterCondition extends ApiObject
{
    /** @var array<string, bool|string> */
    protected array $defaultValues = [];

    /** @var array<string, string> */
    protected array $classMap = [
        'seo' => ShopCategoryCountrySeoFilterConditionSeo::class,
    ];

    /** @var array<string, string> */
    protected array $collectionClassMap = [
        'filters' => ShopCategoryCountrySeoFilterConditionFilter::class,
    ];

    /**
     * @var array<string, array{discriminator: string, mapping: array<string, string>}>
     */
    protected array $polymorphic = [];

    /**
     * @var array<string, array{discriminator: string, mapping: array<string, string>}>
     */
    protected array $polymorphicCollections = [];
}
