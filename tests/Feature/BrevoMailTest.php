<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Mail;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Tests\TestCase;

class BrevoMailTest extends TestCase
{
    public function test_the_brevo_mailer_sends_through_the_https_api_with_the_configured_sender(): void
    {
        $requests = [];
        $this->app->instance(HttpClientInterface::class, new MockHttpClient(
            function (string $method, string $url, array $options) use (&$requests): MockResponse {
                $requests[] = compact('method', 'url', 'options');

                return new MockResponse('{"messageId":"<abc@smtp-relay.brevo.com>"}', ['http_code' => 201]);
            }
        ));
        config([
            'mail.default' => 'brevo',
            'mail.mailers.brevo.key' => 'test-key',
            'mail.from' => ['address' => 'no-reply@accountant.appamora.com', 'name' => 'Accountant by AppAmora'],
            'mail.reply_to' => ['address' => 'owner@example.com', 'name' => 'Accountant by AppAmora'],
        ]);

        Mail::raw('Hello', fn ($message) => $message->to('user@example.com')->subject('Check'));

        $this->assertCount(1, $requests);
        $this->assertSame('POST', $requests[0]['method']);
        $this->assertSame('https://api.brevo.com/v3/smtp/email', $requests[0]['url']);
        $this->assertContains('api-key: test-key', $requests[0]['options']['headers']);

        $payload = json_decode($requests[0]['options']['body'], true);
        $this->assertSame('no-reply@accountant.appamora.com', $payload['sender']['email']);
        $this->assertSame('owner@example.com', $payload['replyTo']['email']);
        $this->assertSame('user@example.com', $payload['to'][0]['email']);
    }
}
