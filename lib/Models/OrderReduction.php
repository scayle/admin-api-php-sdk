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
 * @property string $id Reduction identifier
 * @property OrderReductionAmount $amount
 * @property string $category The category of the applied reduction. Possible values: sale, campaign, voucher, promotion, promotionCode.
 * @property string $type Possible values: relative, absolute
 * @property string $code Promotion or voucher code (for promotion / voucher reductions)
 * @property string $displayName Display name (for promotion reduction)
 * @property bool $isEffective Whether this reduction is eligible to be advertised under the strict LPL30D rule.
 * When false, sale/campaign presentation should be suppressed for this reduction;
 * the underlying price data is unchanged.
 *
 **Only returned for item-level reductions** (`items[].price.appliedReductions`, see `OrderItemPrice`),
 * and may be omitted there when not available.
 **Never returned for order-level reductions** (`cost.appliedReductions`, see `OrderCost`).
 */
class OrderReduction extends ApiObject
{
    /** @var array<string, bool|string> */
    protected array $defaultValues = [];

    /** @var array<string, string> */
    protected array $classMap = [
        'amount' => OrderReductionAmount::class,
    ];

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
