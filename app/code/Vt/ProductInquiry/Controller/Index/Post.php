<?php
/**
 * Frontend Inquiry Post Controller
 *
 * Handles the form submission from the Product Detail Page inquiry form.
 * Validates the input, creates an Inquiry model, persists it via the
 * Repository, and redirects back to the product page with a success
 * or error message.
 *
 * Route: vtinquiry/index/post (POST)
 *
 * @category  Vt
 * @package   Vt_ProductInquiry
 */

declare(strict_types = 1)
;

namespace Vt\ProductInquiry\Controller\Index;

use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Controller\Result\RedirectFactory;
use Magento\Framework\Controller\Result\Redirect;
use Magento\Framework\Message\ManagerInterface;
use Vt\ProductInquiry\Api\InquiryRepositoryInterface;
use Vt\ProductInquiry\Model\InquiryFactory;

/**
 * Class Post
 *
 * Processes the product inquiry form submission.
 */
class Post implements HttpPostActionInterface
{
    /**
     * @var RequestInterface
     */
    private RequestInterface $request;

    /**
     * @var RedirectFactory
     */
    private RedirectFactory $redirectFactory;

    /**
     * @var ManagerInterface
     */
    private ManagerInterface $messageManager;

    /**
     * @var InquiryRepositoryInterface
     */
    private InquiryRepositoryInterface $inquiryRepository;

    /**
     * @var InquiryFactory
     */
    private InquiryFactory $inquiryFactory;

    /**
     * Constructor.
     *
     * @param RequestInterface           $request           HTTP request object
     * @param RedirectFactory            $redirectFactory   Factory for redirect results
     * @param ManagerInterface           $messageManager    Message manager for flash messages
     * @param InquiryRepositoryInterface $inquiryRepository Repository to persist inquiries
     * @param InquiryFactory             $inquiryFactory    Factory for Inquiry model instances
     */
    public function __construct(
        RequestInterface $request,
        RedirectFactory $redirectFactory,
        ManagerInterface $messageManager,
        InquiryRepositoryInterface $inquiryRepository,
        InquiryFactory $inquiryFactory
        )
    {
        $this->request = $request;
        $this->redirectFactory = $redirectFactory;
        $this->messageManager = $messageManager;
        $this->inquiryRepository = $inquiryRepository;
        $this->inquiryFactory = $inquiryFactory;
    }

    /**
     * Execute the controller action.
     *
     * Validates required fields, creates and saves an inquiry entity,
     * then redirects back to the referring product page.
     *
     * @return Redirect
     */
    public function execute(): Redirect
    {
        /** @var Redirect $redirect */
        $redirect = $this->redirectFactory->create();

        $productId = (int)$this->request->getParam('product_id');
        $customerName = trim((string)$this->request->getParam('customer_name'));
        $customerEmail = trim((string)$this->request->getParam('customer_email'));
        $message = trim((string)$this->request->getParam('message'));

        // Basic server-side validation
        if (!$productId || empty($customerName) || empty($customerEmail) || empty($message)) {
            $this->messageManager->addErrorMessage(
                __('Please fill in all required fields.')
            );
            return $redirect->setRefererUrl();
        }

        if (!filter_var($customerEmail, FILTER_VALIDATE_EMAIL)) {
            $this->messageManager->addErrorMessage(
                __('Please enter a valid email address.')
            );
            return $redirect->setRefererUrl();
        }

        try {
            $inquiry = $this->inquiryFactory->create();
            $inquiry->setProductId($productId);
            $inquiry->setCustomerName($customerName);
            $inquiry->setCustomerEmail($customerEmail);
            $inquiry->setMessage($message);
            $inquiry->setStatus('pending');

            $this->inquiryRepository->save($inquiry);

            $this->messageManager->addSuccessMessage(
                __('Your inquiry has been submitted successfully. We will get back to you soon!')
            );
        }
        catch (\Exception $e) {
            $this->messageManager->addErrorMessage(
                __('An error occurred while submitting your inquiry. Please try again.')
            );
        }

        return $redirect->setRefererUrl();
    }
}
