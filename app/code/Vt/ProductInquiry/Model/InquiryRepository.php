<?php
/**
 * Inquiry Repository
 *
 * Concrete implementation of InquiryRepositoryInterface. Provides CRUD
 * operations for Product Inquiry entities using the Resource Model for
 * persistence and CollectionProcessorInterface for search-criteria-based
 * querying.
 *
 * @category  Vt
 * @package   Vt_ProductInquiry
 */

declare(strict_types=1);

namespace Vt\ProductInquiry\Model;

use Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface;
use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;
use Vt\ProductInquiry\Api\Data\InquiryInterface;
use Vt\ProductInquiry\Api\Data\InquirySearchResultsInterface;
use Vt\ProductInquiry\Api\Data\InquirySearchResultsInterfaceFactory;
use Vt\ProductInquiry\Api\InquiryRepositoryInterface;
use Vt\ProductInquiry\Model\ResourceModel\Inquiry as InquiryResource;
use Vt\ProductInquiry\Model\ResourceModel\Inquiry\CollectionFactory;

/**
 * Class InquiryRepository
 *
 * Repository pattern implementation for product inquiries.
 */
class InquiryRepository implements InquiryRepositoryInterface
{
    /**
     * @var InquiryResource
     */
    private InquiryResource $resource;

    /**
     * @var InquiryFactory
     */
    private InquiryFactory $inquiryFactory;

    /**
     * @var CollectionFactory
     */
    private CollectionFactory $collectionFactory;

    /**
     * @var CollectionProcessorInterface
     */
    private CollectionProcessorInterface $collectionProcessor;

    /**
     * @var InquirySearchResultsInterfaceFactory
     */
    private InquirySearchResultsInterfaceFactory $searchResultsFactory;

    /**
     * Constructor.
     *
     * @param InquiryResource                      $resource             Resource model for DB operations
     * @param InquiryFactory                       $inquiryFactory       Factory for creating Inquiry instances
     * @param CollectionFactory                    $collectionFactory    Factory for creating collections
     * @param CollectionProcessorInterface         $collectionProcessor  Processes SearchCriteria on collections
     * @param InquirySearchResultsInterfaceFactory $searchResultsFactory Factory for search result objects
     */
    public function __construct(
        InquiryResource $resource,
        InquiryFactory $inquiryFactory,
        CollectionFactory $collectionFactory,
        CollectionProcessorInterface $collectionProcessor,
        InquirySearchResultsInterfaceFactory $searchResultsFactory
    ) {
        $this->resource = $resource;
        $this->inquiryFactory = $inquiryFactory;
        $this->collectionFactory = $collectionFactory;
        $this->collectionProcessor = $collectionProcessor;
        $this->searchResultsFactory = $searchResultsFactory;
    }

    /**
     * @inheritdoc
     */
    public function save(InquiryInterface $inquiry): InquiryInterface
    {
        try {
            /** @var Inquiry $inquiry */
            $this->resource->save($inquiry);
        } catch (\Exception $exception) {
            throw new CouldNotSaveException(
                __('Could not save the inquiry: %1', $exception->getMessage()),
                $exception
            );
        }

        return $inquiry;
    }

    /**
     * @inheritdoc
     */
    public function getById(int $inquiryId): InquiryInterface
    {
        $inquiry = $this->inquiryFactory->create();
        $this->resource->load($inquiry, $inquiryId);

        if (!$inquiry->getInquiryId()) {
            throw new NoSuchEntityException(
                __('Inquiry with ID "%1" does not exist.', $inquiryId)
            );
        }

        return $inquiry;
    }

    /**
     * @inheritdoc
     */
    public function getList(SearchCriteriaInterface $searchCriteria): InquirySearchResultsInterface
    {
        $collection = $this->collectionFactory->create();
        $this->collectionProcessor->process($searchCriteria, $collection);

        /** @var InquirySearchResultsInterface $searchResults */
        $searchResults = $this->searchResultsFactory->create();
        $searchResults->setSearchCriteria($searchCriteria);
        $searchResults->setItems($collection->getItems());
        $searchResults->setTotalCount($collection->getSize());

        return $searchResults;
    }

    /**
     * @inheritdoc
     */
    public function delete(InquiryInterface $inquiry): bool
    {
        try {
            /** @var Inquiry $inquiry */
            $this->resource->delete($inquiry);
        } catch (\Exception $exception) {
            throw new CouldNotDeleteException(
                __('Could not delete the inquiry: %1', $exception->getMessage()),
                $exception
            );
        }

        return true;
    }

    /**
     * @inheritdoc
     */
    public function deleteById(int $inquiryId): bool
    {
        return $this->delete($this->getById($inquiryId));
    }
}
