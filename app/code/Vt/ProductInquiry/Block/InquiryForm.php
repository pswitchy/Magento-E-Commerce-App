<?php
/**
 * Inquiry Form Block
 *
 * Provides data to the inquiry_form.phtml template rendered on the
 * Product Detail Page. Retrieves the current product from the registry
 * and generates the form action URL.
 *
 * @category  Vt
 * @package   Vt_ProductInquiry
 */

declare(strict_types = 1)
;

namespace Vt\ProductInquiry\Block;

use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;
use Magento\Framework\App\RequestInterface;

/**
 * Class InquiryForm
 *
 * Block class for the frontend product inquiry form.
 */
class InquiryForm extends Template
{
    /**
     * @var ProductRepositoryInterface
     */
    private ProductRepositoryInterface $productRepository;

    /**
     * @var RequestInterface
     */
    private RequestInterface $request;

    /**
     * Constructor.
     *
     * @param Context                    $context           Template context
     * @param ProductRepositoryInterface $productRepository Product repository for loading product data
     * @param RequestInterface           $request           HTTP request to get current product ID
     * @param array                      $data              Additional block data
     */
    public function __construct(
        Context $context,
        ProductRepositoryInterface $productRepository,
        RequestInterface $request,
        array $data = []
        )
    {
        parent::__construct($context, $data);
        $this->productRepository = $productRepository;
        $this->request = $request;
    }

    /**
     * Get the form submission URL.
     *
     * @return string
     */
    public function getFormActionUrl(): string
    {
        return $this->getUrl('vtinquiry/index/post');
    }

    /**
     * Get the current product ID from the request.
     *
     * @return int
     */
    public function getProductId(): int
    {
        return (int)$this->request->getParam('id');
    }

    /**
     * Get the current product name.
     *
     * @return string
     */
    public function getProductName(): string
    {
        try {
            $product = $this->productRepository->getById($this->getProductId());
            return $product->getName();
        }
        catch (\Exception $e) {
            return '';
        }
    }
}
