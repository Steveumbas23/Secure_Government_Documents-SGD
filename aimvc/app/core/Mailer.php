<?php
class Mailer
{
    private $host;
    private $port;
    private $user;
    private $pass;
    private $encryption;
    private $fromEmail;
    private $fromName;
    private $timeout = 30;
    private $logFile;

    public function __construct()
    {
        $this->host = SMTP_HOST;
        $this->port = SMTP_PORT;
        $this->user = SMTP_USER;
        $this->pass = SMTP_PASS;
        $this->encryption = strtolower(SMTP_ENCRYPTION);
        $this->fromEmail = SMTP_FROM_EMAIL ?: $this->user;
        $this->fromName = SMTP_FROM_NAME;
        $this->logFile = dirname(__DIR__) . '/storage/logs/email.log';
    }

    public function canSend(): bool
    {
        return $this->host !== '' && $this->user !== '' && $this->pass !== '' && $this->fromEmail !== '';
    }

    public function send(string $to, string $subject, string $body): bool
    {
        if (!$this->canSend()) {
            $this->logFailure('SMTP credentials incomplete.');
            return false;
        }

        $stream = $this->openConnection();
        if (!$stream) {
            $this->logFailure("Unable to connect to {$this->host}:{$this->port}");
            return false;
        }

        try {
            $this->expectResponse($stream, 220);
            $this->writeCommand($stream, $this->ehloHost());
            $this->expectResponse($stream, 250);

            // STARTTLS untuk Brevo
            if ($this->encryption === 'tls') {
                $this->writeCommand($stream, "STARTTLS\r\n");
                $this->expectResponse($stream, 220);

                if (!stream_socket_enable_crypto($stream, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                    throw new RuntimeException("TLS handshake gagal.");
                }

                $this->writeCommand($stream, $this->ehloHost());
                $this->expectResponse($stream, 250);
            }

            // Login ke SMTP Brevo
            $this->writeCommand($stream, "AUTH LOGIN\r\n");
            $this->expectResponse($stream, 334);

            $this->writeCommand($stream, base64_encode($this->user) . "\r\n");
            $this->expectResponse($stream, 334);

            $this->writeCommand($stream, base64_encode($this->pass) . "\r\n");
            $this->expectResponse($stream, 235);

            // From & To
            $this->writeCommand($stream, "MAIL FROM:<{$this->fromEmail}>\r\n");
            $this->expectResponse($stream, 250);

            $this->writeCommand($stream, "RCPT TO:<{$to}>\r\n");
            $this->expectResponse($stream, 250);

            // Data email
            $this->writeCommand($stream, "DATA\r\n");
            $this->expectResponse($stream, 354);

            $headers = $this->buildHeaders($to, $subject);
            $message = $headers . "\r\n" . $body . "\r\n.\r\n";

            $this->writeCommand($stream, $message);
            $this->expectResponse($stream, 250);

            // QUIT
            $this->writeCommand($stream, "QUIT\r\n");
            $this->expectResponse($stream, 221);

            fclose($stream);
            return true;

        } catch (Throwable $e) {
            $this->logFailure("ERROR: " . $e->getMessage());
            fclose($stream);
            return false;
        }
    }


    private function openConnection()
    {
        $scheme = $this->encryption === 'ssl' ? 'ssl' : 'tcp';
        $remoteSocket = "{$scheme}://{$this->host}:{$this->port}";

        $errno = 0;
        $errstr = '';

        $stream = stream_socket_client(
            $remoteSocket,
            $errno,
            $errstr,
            $this->timeout,
            STREAM_CLIENT_CONNECT
        );

        if (!$stream) {
            $this->logFailure("stream_socket_client gagal: $errstr");
            return false;
        }

        stream_set_timeout($stream, $this->timeout);
        return $stream;
    }

    private function writeCommand($stream, $command)
    {
        fwrite($stream, $command);
    }

    private function expectResponse($stream, int $expected)
    {
        $response = $this->readResponse($stream);
        if (intval(substr($response, 0, 3)) !== $expected) {
            throw new RuntimeException("Unexpected SMTP response: {$response}");
        }
    }

    private function readResponse($stream)
    {
        $response = '';
        while ($line = fgets($stream, 515)) {
            $response .= $line;
            if ($line[3] === ' ') break;
        }
        return trim($response);
    }

    private function ehloHost()
    {
        return "EHLO localhost\r\n";
    }

    private function buildHeaders(string $to, string $subject)
    {
        return implode("\r\n", [
            "Date: " . date('r'),
            "From: {$this->fromName} <{$this->fromEmail}>",
            "To: {$to}",
            "Subject: =?UTF-8?B?" . base64_encode($subject) . "?=",
            "MIME-Version: 1.0",
            "Content-Type: text/plain; charset=UTF-8",
            "Content-Transfer-Encoding: 8bit"
        ]);
    }

    private function logFailure($msg)
    {
        $dir = dirname($this->logFile);
        if (!is_dir($dir)) mkdir($dir, 0777, true);

        file_put_contents($this->logFile, "[" . date('Y-m-d H:i:s') . "] $msg\n", FILE_APPEND);
    }
}
