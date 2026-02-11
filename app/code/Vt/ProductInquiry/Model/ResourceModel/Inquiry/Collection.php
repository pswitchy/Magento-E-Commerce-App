<?php
/**
 * Inquiry Collection
 *
 * Represents a collection of Inquiry models. Used for loading multiple
 * inquiry records with filtering, sorting, and pagination support.
 * The Repository's getList() method delegates to this collection
 * via CollectionProcessorInterface.
 *
 * @category  Vt
 * @package   Vt_ProductInquiry
 */

declare(strict_types = 1)
;

namespace Vt\ProductInquiry\Model\ResourceModel\Inquiry;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;
use Vt\ProductInquiry\Model\Inquiry as InquiryModel;
use Vt\ProductInquiry\Model\ResourceModel\Inquiry as InquiryResource;

/**
 * Class Collection
 *
 * Collection model for product inquiries.
 */
class Collection extends AbstractCollection
{
    /**
     * @var string
     */
    protected $_idFieldName = 'inquiry_id';

    /**
     * Initialize collection: bind Model to ResourceModel.
     *
     * @return void
     */
    protected function _construct(): void
    {
        $this->_init(InquiryModel::class , InquiryResource::class);
    }
}
