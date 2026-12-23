<?php

namespace Tests\Unit;

use Expose\Client\Logger\LoggedRequest;
use GuzzleHttp\Psr7\Request;
use Laminas\Http\Request as LaminasRequest;
use Tests\TestCase;
use GuzzleHttp\Psr7\Message;

class LoggedRequestTest extends TestCase
{
    /** @test */
    public function it_retrieves_the_request_id()
    {
        $rawRequest = Message::toString(new Request('GET', '/expose', [
            'X-Expose-Request-ID' => 'example-request',
        ]));
        $parsedRequest = LaminasRequest::fromString($rawRequest);

        $loggedRequest = new LoggedRequest($rawRequest, $parsedRequest);
        $this->assertSame('example-request', $loggedRequest->id());
    }

    /** @test */
    public function it_does_not_crash_on_an_empty_cookie_header()
    {
        $rawRequest = "POST /webhooks/test HTTP/1.1\r\nHost: example.com\r\nCookie:\r\nX-After: yes\r\nX-Expose-Request-ID: after-cookie\r\nContent-Length: 0\r\n\r\n";
        $parsedRequest = LaminasRequest::fromString($rawRequest);

        $loggedRequest = new LoggedRequest($rawRequest, $parsedRequest);

        // Headers after the malformed one must still be readable.
        $this->assertSame('after-cookie', $loggedRequest->id());
    }

    /** @test */
    public function it_retrieves_the_request_for_chrome_extensions()
    {
        $rawRequest = Message::toString(new Request('GET', '/expose', [
            'Origin' => 'chrome-extension://expose',
            'X-Expose-Request-ID' => 'example-request',
        ]));
        $parsedRequest = LaminasRequest::fromString($rawRequest);

        $loggedRequest = new LoggedRequest($rawRequest, $parsedRequest);
        $this->assertSame('example-request', $loggedRequest->id());
    }

    /** @test */
    public function it_returns_post_data_for_json_payloads()
    {
        $postData = [
            'name' => 'Marcel',
            'project' => 'expose',
        ];

        $rawRequest = Message::toString(new Request('GET', '/expose', [
            'Content-Type' => 'application/json',
        ], json_encode($postData)));
        $parsedRequest = LaminasRequest::fromString($rawRequest);

        $loggedRequest = new LoggedRequest($rawRequest, $parsedRequest);

        $this->assertSame([
            [
                'name' => 'name',
                'value' => 'Marcel',
            ],
            [
                'name' => 'project',
                'value' => 'expose',
            ],
        ], $loggedRequest->getPostData());
    }

    /** @test */
    public function it_returns_the_raw_request()
    {
        $rawRequest = Message::toString(new Request('GET', '/expose', [
            'X-Expose-Request-ID' => 'example-request',
        ]));
        $parsedRequest = LaminasRequest::fromString($rawRequest);

        $loggedRequest = new LoggedRequest($rawRequest, $parsedRequest);
        $this->assertSame($rawRequest, $loggedRequest->getRequestData());
    }

    /** @test */
    public function it_returns_the_parsed_request()
    {
        $rawRequest = Message::toString(new Request('GET', '/expose', [
            'X-Expose-Request-ID' => 'example-request',
        ]));
        $parsedRequest = LaminasRequest::fromString($rawRequest);

        $loggedRequest = new LoggedRequest($rawRequest, $parsedRequest);
        $this->assertSame($parsedRequest, $loggedRequest->getRequest());
    }
}
