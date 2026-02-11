<?php
/**
 * Inquiry Resource Model
 *
 * Handles direct database interaction for the Inquiry entity.
 * Maps the model to the `vt_product_inquiry` table with `inquiry_id`
 * as the primary key. The resource model is never called directly —
 * it is used internally by the Model and Repository.
 *
 * @category  Vt
 * @package   Vt_ProductInquiry
 */

declare(strict_types = 1)
;

namespace Vt\ProductInquiry\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

/**
 * Class Inquiry
 *
 * Resource model for the vt_product_inquiry table.
 */
class Inquiry extends AbstractDb
{
    /**
     * Table name constant.
     */
    public const TABLE_NAME = 'vt_product_inquiry';

    /**
     * Primary key field name.
     */
    public const PRIMARY_KEY = 'inquiry_id';

    /**
     * Initialize resource model.
     *
     * @return void
     */
    protected function _construct(): void
    {
        $this->_init(self::TABLE_NAME, self::PRIMARY_KEY);
    }
}
