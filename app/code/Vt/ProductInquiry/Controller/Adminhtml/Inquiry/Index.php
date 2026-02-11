<?php
/**
 * Admin Inquiry Index Controller
 *
 * Renders the admin inquiry listing page. Protected by ACL resource
 * Vt_ProductInquiry::inquiry_view — only admin users with the correct
 * role permissions can access this page.
 *
 * Route: vtinquiry/inquiry/index
 *
 * @category  Vt
 * @package   Vt_ProductInquiry
 */

declare(strict_types = 1)
;

namespace Vt\ProductInquiry\Controller\Adminhtml\Inquiry;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;
use Magento\Framework\View\Result\Page;

/**
 * Class Index
 *
 * Admin controller for displaying the product inquiry listing.
 */
class Index extends Action
{
    /**
     * Authorization level — maps to acl.xml resource.
     *
     * @see \Magento\Backend\App\Action::_isAllowed()
     */
    public const ADMIN_RESOURCE = 'Vt_ProductInquiry::inquiry_view';

    /**
     * @var PageFactory
     */
    private PageFactory $resultPageFactory;

    /**
     * Constructor.
     *
     * @param Context     $context           Backend action context
     * @param PageFactory $resultPageFactory  Factory for creating page result objects
     */
    public function __construct(
        Context $context,
        PageFactory $resultPageFactory
        )
    {
        parent::__construct($context);
        $this->resultPageFactory = $resultPageFactory;
    }

    /**
     * Execute the controller action.
     *
     * @return Page
     */
    public function execute(): Page
    {
        /** @var Page $resultPage */
        $resultPage = $this->resultPageFactory->create();
        $resultPage->setActiveMenu('Vt_ProductInquiry::inquiry_list');
        $resultPage->getConfig()->getTitle()->prepend(__('Product Inquiries'));

        return $resultPage;
    }
}
