<?php

namespace App\Tests\Behat;

use Behat\Behat\Context\Context;
use PHPUnit\Framework\Assert;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Component\HttpKernel\KernelInterface;

final class FeatureContext implements Context
{
    private KernelBrowser $client;

    private array $jsonResponse = [];

    public function __construct(
        private KernelInterface $kernel
    ) {
    }

    /**
     * @BeforeScenario
     */
    public function setUp(): void
    {
        $this->client = new KernelBrowser($this->kernel);
    }

    /**
     * @When I request :request
     */
    public function iRequest(string $request): void
    {
        [$method, $uri] = explode(' ', $request, 2);

        $this->client->request($method, $uri);

        $content = $this->client->getResponse()->getContent();

        $this->jsonResponse = json_decode($content, true) ?? [];
    }

    /**
     * @Then the response status code should be :statusCode
     */
    public function theResponseStatusCodeShouldBe(int $statusCode): void
    {
        Assert::assertSame(
            $statusCode,
            $this->client->getResponse()->getStatusCode()
        );
    }

    /**
     * @Then the JSON response should contain :key
     */
    public function theJsonResponseShouldContain(string $key): void
    {
        Assert::assertArrayHasKey($key, $this->jsonResponse);
    }
}