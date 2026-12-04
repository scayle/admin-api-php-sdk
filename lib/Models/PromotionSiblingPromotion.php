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
 * @property bool $enabled
 * @property string[] $allowList The list of promotion ids that can be applied together with this promotion
 * @property string[] $blockList The list of promotion ids that can not be applied together with this promotion
 * @property string $level The level on which promotion is applied. Deprecated and has no effect. Stacking mode is decided by `itemStackingMode`.
 * @property string $itemStackingMode How many promotions can apply to the same item. The Promotion Engine uses `multiple` when this field is omitted.
 */
class PromotionSiblingPromotion extends ApiObject
{
    /** @var array<string, bool|string> */
    protected array $defaultValues = [
        'itemStackingMode' => 'multiple',
    ];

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
