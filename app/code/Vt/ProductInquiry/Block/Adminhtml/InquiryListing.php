<?php
/**
 * Admin Inquiry Listing Block
 *
 * Provides the inquiry collection data to the admin listing template.
 * Loads all inquiries from the database and makes them available for
 * rendering in the admin grid.
 *
 * @category  Vt
 * @package   Vt_ProductInquiry
 */

declare(strict_types = 1)
;

namespace Vt\ProductInquiry\Block\Adminhtml;

use Magento\Backend\Block\Template;
use Magento\Backend\Block\Template\Context;
use Vt\ProductInquiry\Model\ResourceModel\Inquiry\CollectionFactory;
use Vt\ProductInquiry\Model\ResourceModel\Inquiry\Collection;

/**
 * Class InquiryListing
 *
 * Block for the admin product inquiry listing page.
 */
class InquiryListing extends Template
{
    /**
     * @var CollectionFactory
     */
    private CollectionFactory $collectionFactory;

    /**
     * Constructor.
     *
     * @param Context           $context           Backend template context
     * @param CollectionFactory $collectionFactory  Factory for creating inquiry collections
     * @param array             $data              Additional block data
     */
    public function __construct(
        Context $context,
        CollectionFactory $collectionFactory,
        array $data = []
        )
    {
        parent::__construct($context, $data);
        $this->collectionFactory = $collectionFactory;
    }

    /**
     * Get the inquiry collection with newest entries first.
     *
     * @return Collection
     */
    public function getInquiries(): Collection
    {
        $collection = $this->collectionFactory->create();
        $collection->setOrder('created_at', 'DESC');

        return $collection;
    }
}
