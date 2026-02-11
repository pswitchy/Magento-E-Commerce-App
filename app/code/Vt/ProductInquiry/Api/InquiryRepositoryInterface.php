<?php
/**
 * Inquiry Repository Interface
 *
 * Service contract for CRUD operations on Product Inquiry entities.
 * This interface is the stable API surface — consumed by controllers,
 * the REST API (via webapi.xml), and any third-party integrations.
 *
 * @category  Vt
 * @package   Vt_ProductInquiry
 * @api
 */

declare(strict_types = 1)
;

namespace Vt\ProductInquiry\Api;

use Magento\Framework\Api\SearchCriteriaInterface;
use Vt\ProductInquiry\Api\Data\InquiryInterface;
use Vt\ProductInquiry\Api\Data\InquirySearchResultsInterface;

/**
 * Interface InquiryRepositoryInterface
 */
interface InquiryRepositoryInterface
{
    /**
     * Save an inquiry.
     *
     * @param \Vt\ProductInquiry\Api\Data\InquiryInterface $inquiry
     * @return \Vt\ProductInquiry\Api\Data\InquiryInterface
     * @throws \Magento\Framework\Exception\CouldNotSaveException
     */
    public function save(InquiryInterface $inquiry): InquiryInterface;

    /**
     * Retrieve an inquiry by ID.
     *
     * @param int $inquiryId
     * @return \Vt\ProductInquiry\Api\Data\InquiryInterface
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getById(int $inquiryId): InquiryInterface;

    /**
     * Retrieve inquiries matching the specified search criteria.
     *
     * @param \Magento\Framework\Api\SearchCriteriaInterface $searchCriteria
     * @return \Vt\ProductInquiry\Api\Data\InquirySearchResultsInterface
     */
    public function getList(SearchCriteriaInterface $searchCriteria): InquirySearchResultsInterface;

    /**
     * Delete an inquiry.
     *
     * @param \Vt\ProductInquiry\Api\Data\InquiryInterface $inquiry
     * @return bool true on success
     * @throws \Magento\Framework\Exception\CouldNotDeleteException
     */
    public function delete(InquiryInterface $inquiry): bool;

    /**
     * Delete an inquiry by ID.
     *
     * @param int $inquiryId
     * @return bool true on success
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     * @throws \Magento\Framework\Exception\CouldNotDeleteException
     */
    public function deleteById(int $inquiryId): bool;
}
