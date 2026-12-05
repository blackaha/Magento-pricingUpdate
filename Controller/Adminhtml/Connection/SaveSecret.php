<?php
/**
 * Saves a signing secret entered by hand.
 */
declare(strict_types=1);

namespace BlackAha\DynamicPricing\Controller\Adminhtml\Connection;

use BlackAha\DynamicPricing\Model\Settings;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\Controller\Result\Redirect;

/**
 * Manual connection: stores the signing secret shown by the pricing service.
 */
class SaveSecret extends Action implements HttpPostActionInterface
{
    public const ADMIN_RESOURCE = 'BlackAha_DynamicPricing::manage';

    /**
     * @param Context $context
     * @param Settings $settings
     */
    public function __construct(
        Context $context,
        private readonly Settings $settings
    ) {
        parent::__construct($context);
    }

    /**
     * Run the action.
     *
     * @return Redirect
     */
    public function execute(): Redirect
    {
        $secret = trim((string) $this->getRequest()->getPost('dynamic_pricing_secret'));
        $query = [];

        if ($this->settings->isValidSecret($secret)) {
            // The manual way keeps the webhook URL the administrator just copied.
            $this->settings->getWebhookSlug();
            $this->settings->saveSecret($secret);
        } else {
            $query = ['dynamic_pricing_notice' => 'invalid'];
        }

        return $this->resultRedirectFactory->create()->setPath(
            'dynamicpricing/connection/index',
            $query ? ['_query' => $query] : []
        );
    }
}
