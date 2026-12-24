<?php
declare(strict_types=1);

final class HttpClient
{
    /** @var array<string,string> */
    private array $cookies = [];

    /**
     * @param array<string,string> $fields
     * @return array{status:int,headers:list<string>,body:string}
     */
    public function request(string $method, string $path, array $fields = []): array
    {
        $config = $GLOBALS['pixelpostTestConfig'];
        $url = rtrim($config['base_url'], '/') . $path;
        $header = '';
        if ($this->cookies !== []) {
            $pairs = [];
            foreach ($this->cookies as $name => $value) {
                $pairs[] = $name . '=' . $value;
            }
            $header .= 'Cookie: ' . implode('; ', $pairs) . "\r\n";
        }
        $opts = [
            'http' => [
                'method' => $method,
                'ignore_errors' => true,
                'follow_location' => 0,
                'timeout' => 20,
                'header' => $header,
            ],
        ];
        if ($method === 'POST') {
            $opts['http']['header'] .= "Content-Type: application/x-www-form-urlencoded\r\n";
            $opts['http']['content'] = http_build_query($fields);
        }
        $body = file_get_contents($url, false, stream_context_create($opts));
        if ($body === false) {
            $body = '';
        }
        $headers = $http_response_header ?? [];
        $this->storeCookies($headers);
        return [
            'status' => $this->statusCode($headers),
            'headers' => $headers,
            'body' => $body,
        ];
    }

    public function cookie(string $name): ?string
    {
        return $this->cookies[$name] ?? null;
    }

    public function dropCookie(string $name): void
    {
        unset($this->cookies[$name]);
    }

    /**
     * @return array<string,string>
     */
    public function cookies(): array
    {
        return $this->cookies;
    }

    /**
     * @param array<string,string> $fields
     * @param array<string,string|list<string>> $fields
     * @param array{name:string,tmp:string,type:string}|null $file
     * @return array{status:int,headers:list<string>,body:string}
     */
    public function postMultipart(string $path, array $fields, ?array $file = null): array
    {
        $config = $GLOBALS['pixelpostTestConfig'];
        $url = rtrim($config['base_url'], '/') . $path;
        $boundary = '----PixelPostTest' . bin2hex(random_bytes(8));
        $body = '';
        foreach ($fields as $name => $value) {
            $values = is_array($value) ? $value : [$value];
            $fieldName = is_array($value) ? $name . '[]' : $name;
            foreach ($values as $item) {
                $body .= '--' . $boundary . "\r\n";
                $body .= 'Content-Disposition: form-data; name="' . $fieldName . "\"\r\n\r\n";
                $body .= $item . "\r\n";
            }
        }
        if ($file !== null) {
            $body .= '--' . $boundary . "\r\n";
            $body .= 'Content-Disposition: form-data; name="' . $file['name'] . '"; filename="' . basename($file['tmp']) . "\"\r\n";
            $body .= 'Content-Type: ' . $file['type'] . "\r\n\r\n";
            $body .= (string) file_get_contents($file['tmp']) . "\r\n";
        }
        $body .= '--' . $boundary . "--\r\n";

        $header = 'Content-Type: multipart/form-data; boundary=' . $boundary . "\r\n";
        if ($this->cookies !== []) {
            $pairs = [];
            foreach ($this->cookies as $name => $value) {
                $pairs[] = $name . '=' . $value;
            }
            $header = 'Cookie: ' . implode('; ', $pairs) . "\r\n" . $header;
        }
        $opts = [
            'http' => [
                'method' => 'POST',
                'ignore_errors' => true,
                'follow_location' => 0,
                'timeout' => 20,
                'header' => $header,
                'content' => $body,
            ],
        ];
        $response = file_get_contents($url, false, stream_context_create($opts));
        if ($response === false) {
            $response = '';
        }
        $headers = $http_response_header ?? [];
        $this->storeCookies($headers);
        return [
            'status' => $this->statusCode($headers),
            'headers' => $headers,
            'body' => $response,
        ];
    }

    public function csrfToken(string $html): string
    {
        if (preg_match('/name="pp_csrf"\s+value="([^"]+)"/', $html, $matches) !== 1) {
            throw new RuntimeException('CSRF token was not found in the response.');
        }
        return html_entity_decode($matches[1], ENT_QUOTES);
    }

    /**
     * @param list<string> $headers
     */
    public function setCookieHeader(array $headers, string $name): ?string
    {
        foreach ($headers as $header) {
            if (stripos($header, 'Set-Cookie:') !== 0) {
                continue;
            }
            $cookie = trim(substr($header, strlen('Set-Cookie:')));
            if (stripos($cookie, $name . '=') === 0) {
                return $cookie;
            }
        }
        return null;
    }

    /**
     * @param list<string> $headers
     */
    private function storeCookies(array $headers): void
    {
        foreach ($headers as $header) {
            if (stripos($header, 'Set-Cookie:') !== 0) {
                continue;
            }
            $cookie = trim(substr($header, strlen('Set-Cookie:')));
            $pair = explode(';', $cookie)[0];
            $parts = explode('=', $pair, 2);
            if (count($parts) !== 2) {
                continue;
            }
            $name = trim($parts[0]);
            $value = $parts[1];
            if ($value === '' || stripos($cookie, 'Max-Age=0') !== false) {
                unset($this->cookies[$name]);
                continue;
            }
            $this->cookies[$name] = $value;
        }
    }

    /**
     * @param list<string> $headers
     */
    private function statusCode(array $headers): int
    {
        foreach ($headers as $header) {
            if (preg_match('#^HTTP/\S+\s+(\d{3})#', $header, $matches) === 1) {
                return (int) $matches[1];
            }
        }
        return 0;
    }
}
