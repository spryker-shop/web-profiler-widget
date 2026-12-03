<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Yves\WebProfilerWidget\EventListener;

use Codeception\Test\Unit;
use Spryker\Service\Container\ContainerInterface;
use SprykerShop\Yves\WebProfilerWidget\EventListener\LazyWebDebugToolbarListener;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\ResponseEvent;
use Symfony\Component\HttpKernel\HttpKernelInterface;
use Symfony\Component\HttpKernel\KernelEvents;
use Twig\Environment;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Yves
 * @group WebProfilerWidget
 * @group EventListener
 * @group LazyWebDebugToolbarListenerTest
 * Add your own group annotations below this line
 */
class LazyWebDebugToolbarListenerTest extends Unit
{
    public function testSubscribesToKernelResponseWithToolbarPriority(): void
    {
        // Act
        $events = LazyWebDebugToolbarListener::getSubscribedEvents();

        // Assert
        $this->assertSame(['onKernelResponse', -128], $events[KernelEvents::RESPONSE]);
    }

    public function testConstructorDoesNotResolveTwigService(): void
    {
        // Arrange
        $containerMock = $this->createMock(ContainerInterface::class);
        $containerMock->expects($this->never())->method('get');

        // Act
        new LazyWebDebugToolbarListener($containerMock);
    }

    public function testResolvesTwigServiceOnFirstResponseOnlyAndInjectsNothingForNonHtmlResponse(): void
    {
        // Arrange
        $containerMock = $this->createMock(ContainerInterface::class);
        $containerMock->expects($this->once())
            ->method('get')
            ->with('twig')
            ->willReturn($this->createMock(Environment::class));

        $listener = new LazyWebDebugToolbarListener($containerMock);
        $kernelMock = $this->createMock(HttpKernelInterface::class);
        $response = new Response('plain', 200, ['Content-Type' => 'text/plain']);

        // Act
        $listener->onKernelResponse(new ResponseEvent($kernelMock, new Request(), HttpKernelInterface::MAIN_REQUEST, $response));
        $listener->onKernelResponse(new ResponseEvent($kernelMock, new Request(), HttpKernelInterface::MAIN_REQUEST, $response));

        // Assert
        $this->assertSame('plain', $response->getContent());
    }
}
