<?php
/**
 * Module Registration
 *
 * Registers the Vt_ProductInquiry module with the Magento framework.
 * This file is discovered by Magento's component registrar during bootstrap.
 *
 * @category  Vt
 * @package   Vt_ProductInquiry
 */

declare(strict_types = 1)
;

use Magento\Framework\Component\ComponentRegistrar;

ComponentRegistrar::register(
    ComponentRegistrar::MODULE,
    'Vt_ProductInquiry',
    __DIR__
);
