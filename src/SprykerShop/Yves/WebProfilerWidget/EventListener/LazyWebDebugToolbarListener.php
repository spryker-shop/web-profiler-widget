<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerShop\Yves\WebProfilerWidget\EventListener;

use Spryker\Service\Container\ContainerInterface;
use SprykerShop\Yves\WebProfilerWidget\Plugin\Application\WebDebugToolbarUrlGenerator;
use Symfony\Bundle\WebProfilerBundle\EventListener\WebDebugToolbarListener;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\ResponseEvent;
use Symfony\Component\HttpKernel\KernelEvents;

/**
 * Creates the Twig environment (and with it all Twig plugins) on the first response only.
 * Resolving Twig at application boot makes Twig plugins read the quote before the customer is authenticated.
 */
class LazyWebDebugToolbarListener implements EventSubscriberInterface
{
    protected const string SERVICE_TWIG = 'twig';

    protected ?WebDebugToolbarListener $webDebugToolbarListener = null;

    public function __construct(protected ContainerInterface $container)
    {
    }

    /**
     * @return array<string, mixed>
     */
    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::RESPONSE => ['onKernelResponse', -128],
        ];
    }

    public function onKernelResponse(ResponseEvent $event): void
    {
        $this->getWebDebugToolbarListener()->onKernelResponse($event);
    }

    protected function getWebDebugToolbarListener(): WebDebugToolbarListener
    {
        if ($this->webDebugToolbarListener === null) {
            $this->webDebugToolbarListener = $this->createWebDebugToolbarListener();
        }

        return $this->webDebugToolbarListener;
    }

    protected function createWebDebugToolbarListener(): WebDebugToolbarListener
    {
        return new WebDebugToolbarListener(
            $this->container->get(static::SERVICE_TWIG),
            false,
            WebDebugToolbarListener::ENABLED,
            new WebDebugToolbarUrlGenerator(),
        );
    }
}
