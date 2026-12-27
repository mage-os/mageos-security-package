<?php
/**
 * Copyright 2026 Mage-OS
 * All Rights Reserved.
 */

declare(strict_types=1);

namespace Magento\ReCaptchaValidation\Test\Unit\Model\RequestMethod;

use Magento\ReCaptchaValidation\Model\RequestMethod\Curl;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class CurlTest extends TestCase
{
    /**
     * @var resource
     */
    private $server;

    /**
     * @var string
     */
    private string $address;

    protected function setUp(): void
    {
        $this->server = stream_socket_server('tcp://127.0.0.1:0');
        $this->address = stream_socket_get_name($this->server, false);
    }

    protected function tearDown(): void
    {
        fclose($this->server);
    }

    /**
     * The TLS handshake counts towards the connect timeout, so a silent server exhausts it over https.
     */
    public function testGivesUpWhenConnectingStalls(): void
    {
        $this->assertTimesOut(new Curl(connectTimeout: 1, timeout: 8), 'https://' . $this->address);
    }

    public function testGivesUpWhenServerNeverResponds(): void
    {
        $this->assertTimesOut(new Curl(connectTimeout: 8, timeout: 1), 'http://' . $this->address);
    }

    #[DataProvider('statusDataProvider')]
    public function testTreatsOnlyHttpErrorStatusAsFailure(int $status, int $expectedResult): void
    {
        self::assertSame($expectedResult, $this->requestAnsweredWith($status));
    }

    public static function statusDataProvider(): array
    {
        return [
            'success' => [200, CURLE_OK],
            'bad request' => [400, CURLE_HTTP_RETURNED_ERROR],
            'forbidden' => [403, CURLE_HTTP_RETURNED_ERROR],
            'server error' => [500, CURLE_HTTP_RETURNED_ERROR],
            'unavailable' => [503, CURLE_HTTP_RETURNED_ERROR],
        ];
    }

    /**
     * The low speed limit ends the transfer after 8 seconds should the configured timeouts not apply.
     */
    private function assertTimesOut(Curl $curl, string $url): void
    {
        $handle = $curl->init($url);
        $curl->setoptArray($handle, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_NOPROXY => '*',
            CURLOPT_LOW_SPEED_LIMIT => 1,
            CURLOPT_LOW_SPEED_TIME => 8,
        ]);

        $start = microtime(true);
        $response = $curl->exec($handle);
        $elapsed = microtime(true) - $start;

        self::assertFalse($response);
        self::assertSame(CURLE_OPERATION_TIMEDOUT, curl_errno($handle));
        self::assertLessThan(5, $elapsed);
    }

    /**
     * Drive the transfer with curl_multi so that this process can also answer as the server.
     */
    private function requestAnsweredWith(int $status): int
    {
        $curl = new Curl(connectTimeout: 5, timeout: 5);
        $handle = $curl->init('http://' . $this->address);
        $curl->setoptArray($handle, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_NOPROXY => '*',
        ]);

        $multi = curl_multi_init();
        curl_multi_add_handle($multi, $handle);
        $connection = null;
        do {
            curl_multi_exec($multi, $running);
            curl_multi_select($multi, 0.05);
            $connection ??= $this->respondToPendingConnection($status);
        } while ($running);

        $result = curl_multi_info_read($multi)['result'];
        curl_multi_remove_handle($multi, $handle);

        return $result;
    }

    /**
     * @return resource|null
     */
    private function respondToPendingConnection(int $status)
    {
        $read = [$this->server];
        $write = $except = null;
        if (!stream_select($read, $write, $except, 0)) {
            return null;
        }

        $connection = stream_socket_accept($this->server);
        $body = '{"success": true}';
        fwrite(
            $connection,
            "HTTP/1.1 $status Status\r\nContent-Length: " . strlen($body) . "\r\nConnection: close\r\n\r\n$body"
        );

        return $connection;
    }
}
