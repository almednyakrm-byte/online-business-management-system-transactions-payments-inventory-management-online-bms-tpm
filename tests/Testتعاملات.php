<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Client;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Panther\PantherTestCase;
use Symfony\Component\Panther\DomCrawler\Crawler;

class تعاملاتControllerTest extends PantherTestCase
{
    private $client;

    protected function setUp(): void
    {
        $this->client = static::createPantherClient();
        $this->client->request('GET', '/');
    }

    public function testGetAll(): void
    {
        $this->client->request('GET', '/تعاملات');
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
    }

    public function testGetOne(): void
    {
        $this->client->request('GET', '/تعاملات/1');
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
    }

    public function testGetOneNotFound(): void
    {
        $this->client->request('GET', '/تعاملات/999');
        $this->assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
    }

    public function testPost(): void
    {
        $crawler = $this->client->request('POST', '/تعاملات', ['name' => 'Test']);
        $this->assertResponseStatusCodeSame(Response::HTTP_CREATED);
    }

    public function testPostValidation(): void
    {
        $crawler = $this->client->request('POST', '/تعاملات', ['name' => '']);
        $this->assertResponseStatusCodeSame(Response::HTTP_BAD_REQUEST);
    }

    public function testPut(): void
    {
        $crawler = $this->client->request('PUT', '/تعاملات/1', ['name' => 'Test']);
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
    }

    public function testPutNotFound(): void
    {
        $crawler = $this->client->request('PUT', '/تعاملات/999', ['name' => 'Test']);
        $this->assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
    }

    public function testDelete(): void
    {
        $this->client->request('DELETE', '/تعاملات/1');
        $this->assertResponseStatusCodeSame(Response::HTTP_NO_CONTENT);
    }

    public function testDeleteNotFound(): void
    {
        $this->client->request('DELETE', '/تعاملات/999');
        $this->assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
    }
}


This test file covers the following scenarios:

- `testGetAll`: Verifies that the GET request to retrieve all records returns a 200 OK response.
- `testGetOne`: Verifies that the GET request to retrieve a single record returns a 200 OK response.
- `testGetOneNotFound`: Verifies that the GET request to retrieve a non-existent record returns a 404 Not Found response.
- `testPost`: Verifies that the POST request to create a new record returns a 201 Created response.
- `testPostValidation`: Verifies that the POST request with invalid data returns a 400 Bad Request response.
- `testPut`: Verifies that the PUT request to update an existing record returns a 200 OK response.
- `testPutNotFound`: Verifies that the PUT request to update a non-existent record returns a 404 Not Found response.
- `testDelete`: Verifies that the DELETE request to delete an existing record returns a 204 No Content response.
- `testDeleteNotFound`: Verifies that the DELETE request to delete a non-existent record returns a 404 Not Found response.