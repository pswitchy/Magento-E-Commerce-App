<?php
/**
 * Inquiry Search Results Interface
 *
 * Extends Magento's SearchResultsInterface to provide type-hinted
 * getItems()/setItems() for InquiryInterface collections. This is
 * required by the web API framework for proper serialization.
 *
 * @category  Vt
 * @package   Vt_ProductInquiry
 * @api
 */

declare(strict_types = 1)
;

namespace Vt\ProductInquiry\Api\Data;

use Magento\Framework\Api\SearchResultsInterface;

/**
 * Interface InquirySearchResultsInterface
 */
interface InquirySearchResultsInterface extends SearchResultsInterface
{
    /**
     * Get inquiries list.
     *
     * @return \Vt\ProductInquiry\Api\Data\InquiryInterface[]
     */
    public function getItems(): array;

    /**
     * Set inquiries list.
     *
     * @param \Vt\ProductInquiry\Api\Data\InquiryInterface[] $items
     * @return $this
     */
    public function setItems(array $items): static;
}
