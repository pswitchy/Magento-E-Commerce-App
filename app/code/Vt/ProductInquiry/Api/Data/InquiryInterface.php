<?php
/**
 * Inquiry Data Interface
 *
 * Service contract defining the data structure for a Product Inquiry entity.
 * All external code (REST API, other modules) depends on this interface,
 * not the concrete model — ensuring loose coupling and backward compatibility.
 *
 * @category  Vt
 * @package   Vt_ProductInquiry
 * @api
 */

declare(strict_types = 1)
;

namespace Vt\ProductInquiry\Api\Data;

/**
 * Interface InquiryInterface
 *
 * Represents a single product inquiry record.
 */
interface InquiryInterface
{
    /**
     * Table column constants — used as getter/setter keys throughout the module.
     */
    public const INQUIRY_ID = 'inquiry_id';
    public const PRODUCT_ID = 'product_id';
    public const CUSTOMER_NAME = 'customer_name';
    public const CUSTOMER_EMAIL = 'customer_email';
    public const MESSAGE = 'message';
    public const STATUS = 'status';
    public const CREATED_AT = 'created_at';
    public const UPDATED_AT = 'updated_at';

    /**
     * Get inquiry ID.
     *
     * @return int|null
     */
    public function getInquiryId(): ?int;

    /**
     * Set inquiry ID.
     *
     * @param int $inquiryId
     * @return $this
     */
    public function setInquiryId(int $inquiryId): self;

    /**
     * Get product ID.
     *
     * @return int|null
     */
    public function getProductId(): ?int;

    /**
     * Set product ID.
     *
     * @param int $productId
     * @return $this
     */
    public function setProductId(int $productId): self;

    /**
     * Get customer name.
     *
     * @return string|null
     */
    public function getCustomerName(): ?string;

    /**
     * Set customer name.
     *
     * @param string $customerName
     * @return $this
     */
    public function setCustomerName(string $customerName): self;

    /**
     * Get customer email.
     *
     * @return string|null
     */
    public function getCustomerEmail(): ?string;

    /**
     * Set customer email.
     *
     * @param string $customerEmail
     * @return $this
     */
    public function setCustomerEmail(string $customerEmail): self;

    /**
     * Get inquiry message.
     *
     * @return string|null
     */
    public function getMessage(): ?string;

    /**
     * Set inquiry message.
     *
     * @param string $message
     * @return $this
     */
    public function setMessage(string $message): self;

    /**
     * Get inquiry status.
     *
     * @return string|null
     */
    public function getStatus(): ?string;

    /**
     * Set inquiry status.
     *
     * @param string $status
     * @return $this
     */
    public function setStatus(string $status): self;

    /**
     * Get creation timestamp.
     *
     * @return string|null
     */
    public function getCreatedAt(): ?string;

    /**
     * Get last update timestamp.
     *
     * @return string|null
     */
    public function getUpdatedAt(): ?string;
}
