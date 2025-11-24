<?php declare(strict_types=1);

namespace ProductListingEnhancer;

use Shopware\Core\Framework\Plugin;
use Shopware\Core\Framework\Plugin\Context\ActivateContext;
use Shopware\Core\Framework\Plugin\Context\DeactivateContext;
use Shopware\Core\Framework\Plugin\Context\InstallContext;
use Shopware\Core\Framework\Plugin\Context\UninstallContext;
use Shopware\Core\Framework\Plugin\Context\UpdateContext;
use Shopware\Core\System\CustomField\CustomFieldTypes;
use \Shopware\Core\Framework\DataAbstractionLayer\Search\Criteria;
use \Shopware\Core\Framework\DataAbstractionLayer\Search\Filter\EqualsFilter;

class ProductListingEnhancer extends Plugin
{
      public function install(InstallContext $installContext): void
    {
        parent::install($installContext);
        $this->createCustomFields($installContext);
    }

    public function uninstall(UninstallContext $uninstallContext): void
    {
        parent::uninstall($uninstallContext);

        if ($uninstallContext->keepUserData()) {
            return;
        }

        $this->removeCustomFields($uninstallContext);
    }

    private function createCustomFields(InstallContext $context): void
    {
        //
        $customFieldSetRepository = $this->container->get('custom_field_set.repository');

        // if doesn't exists create new one
        $customFieldSetRepository->upsert([
            [
                'name' => 'product_listing_enhancer', // technical name
                'config' => [
                    'label' => [
                        'en-GB' => 'Product Listing Enhancer',
                        'de-DE' => 'Produktlisten-Erweiterer'
                    ]
                ],
                'customFields' => [
                    [
                        'name' => 'product_listing_enhancer_additional_text',
                        'type' => CustomFieldTypes::HTML,
                        'config' => [
                            'type' => 'html',
                            'label' => [
                                'en-GB' => 'Additional Description Text',
                                'de-DE' => 'Zusätzlicher Beschreibungstext'
                            ],
                            'customFieldType' => 'textEditor',
                            'customFieldPosition' => 1, // display order in admin
                            'componentName' => 'sw-text-editor',  // vue component to use
                        ]
                    ]
                ],
                'relations' => [
                    [
                        'entityName' => 'product' // attach to product
                    ]
                ]
            ]
        ], $context->getContext());
    }

    private function removeCustomFields(UninstallContext $context): void
    {
        $customFieldSetRepository = $this->container->get('custom_field_set.repository');

        $criteria = new Criteria();
        $criteria->addFilter(
            new EqualsFilter('name', 'product_listing_enhancer')
        );

        $customFieldSetIds = $customFieldSetRepository->searchIds($criteria, $context->getContext());

        if ($customFieldSetIds->getTotal() > 0) {
            $ids = array_map(static function ($id) {
                return ['id' => $id];
            }, $customFieldSetIds->getIds());

            $customFieldSetRepository->delete($ids, $context->getContext());
        }
    }

    public function activate(ActivateContext $activateContext): void
    {
        // Activate entities, such as a new payment method
        // Or create new entities here, because now your plugin is installed and active for sure
    }

    public function deactivate(DeactivateContext $deactivateContext): void
    {
        // Deactivate entities, such as a new payment method
        // Or remove previously created entities
    }

    public function update(UpdateContext $updateContext): void
    {
        // Update necessary stuff, mostly non-database related
    }

    public function postInstall(InstallContext $installContext): void
    {
    }

    public function postUpdate(UpdateContext $updateContext): void
    {
    }
}
