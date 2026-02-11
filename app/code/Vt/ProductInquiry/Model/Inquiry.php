<?php
/**
 * Inquiry Model
 *
 * Concrete implementation of InquiryInterface. Extends AbstractModel to
 * inherit Magento's data persistence magic (get/set/save/delete). Each
 * instance represents a single row in the `vt_product_inquiry` table.
 *
 * @category  Vt
 * @package   Vt_ProductInquiry
 */

declare(strict_types = 1)
;

namespace Vt\ProductInquiry\Model;

use Magento\Framework\Model\AbstractModel;
use Vt\ProductInquiry\Api\Data\InquiryInterface;
use Vt\ProductInquiry\Model\ResourceModel\Inquiry as InquiryResource;

/**
 * Class Inquiry
 *
 * Data model for a product inquiry entity.
 */
class Inquiry extends AbstractModel implements InquiryInterface
{
    /**
     * Cache tag constant used for cache invalidation.
     */
    public const CACHE_TAG = 'vt_product_inquiry';

    /**
     * @var string
     */
    protected $_cacheTag = self::CACHE_TAG;

    /**
     * @var string
     */
    protected $_eventPrefix = 'vt_product_inquiry';

    /**
     * Initialize resource model.
     *
     * @return void
     */
    protected function _construct(): void
    {
        $this->_init(InquiryResource::class);
    }

    /**
     * @inheritdoc
     */
    public function getInquiryId(): ?int
    {
        $id = $this->getData(self::INQUIRY_ID);
        return $id !== null ? (int)$id : null;
    }

    /**
     * @inheritdoc
     */
    public function setInquiryId(int $inquiryId): InquiryInterface
    {
        return $this->setData(self::INQUIRY_ID, $inquiryId);
    }

    /**
     * @inheritdoc
     */
    public function getProductId(): ?int
    {
        $id = $this->getData(self::PRODUCT_ID);
        return $id !== null ? (int)$id : null;
    }

    /**
     * @inheritdoc
     */
    public function setProductId(int $productId): InquiryInterface
    {
        return $this->setData(self::PRODUCT_ID, $productId);
    }

    /**
     * @inheritdoc
     */
    public function getCustomerName(): ?string
    {
        return $this->getData(self::CUSTOMER_NAME);
    }

    /**
     * @inheritdoc
     */
    public function setCustomerName(string $customerName): InquiryInterface
    {
        return $this->setData(self::CUSTOMER_NAME, $customerName);
    }

    /**
     * @inheritdoc
     */
    public function getCustomerEmail(): ?string
    {
        return $this->getData(self::CUSTOMER_EMAIL);
    }

    /**
     * @inheritdoc
     */
    public function setCustomerEmail(string $customerEmail): InquiryInterface
    {
        return $this->setData(self::CUSTOMER_EMAIL, $customerEmail);
    }

    /**
     * @inheritdoc
     */
    public function getMessage(): ?string
    {
        return $this->getData(self::MESSAGE);
    }

    /**
     * @inheritdoc
     */
    public function setMessage(string $message): InquiryInterface
    {
        return $this->setData(self::MESSAGE, $message);
    }

    /**
     * @inheritdoc
     */
    public function getStatus(): ?string
    {
        return $this->getData(self::STATUS);
    }

    /**
     * @inheritdoc
     */
    public function setStatus(string $status): InquiryInterface
    {
        return $this->setData(self::STATUS, $status);
    }

    /**
     * @inheritdoc
     */
    public function getCreatedAt(): ?string
    {
        return $this->getData(self::CREATED_AT);
    }

    /**
     * @inheritdoc
     */
    public function getUpdatedAt(): ?string
    {
        return $this->getData(self::UPDATED_AT);
    }
}
