<?php

/**
 * Reversible authenticated encryption compatible with the Node.js
 * SecureCrypt implementation.
 */
class SecureCrypt
{
    private const CIPHER = 'aes-256-gcm';
    private const PBKDF2_ALGORITHM = 'sha512';
    private const PBKDF2_ITERATIONS = 100000;
    private const KEY_LENGTH = 32;
    private const SALT_LENGTH = 16;
    private const IV_LENGTH = 12;
    private const TAG_LENGTH = 16;
    private const PAYLOAD_HEADER_LENGTH = self::SALT_LENGTH + self::IV_LENGTH + self::TAG_LENGTH;

    private string $password;
    private string $salt;

    public function __construct(string $password)
    {
        $this->password = $password;
        $this->salt = random_bytes(self::SALT_LENGTH);
    }

    public function encrypt(string $plaintext): string
    {
        $key = $this->deriveKey($this->salt);
        $iv = random_bytes(self::IV_LENGTH);
        $tag = '';

        $ciphertext = openssl_encrypt(
            $plaintext,
            self::CIPHER,
            $key,
            OPENSSL_RAW_DATA,
            $iv,
            $tag,
            '',
            self::TAG_LENGTH
        );

        if ($ciphertext === false || strlen($tag) !== self::TAG_LENGTH) {
            throw new RuntimeException('Encryption failed.');
        }

        return base64_encode($this->salt . $iv . $tag . $ciphertext);
    }

    public function decrypt(string $encrypted): string
    {
        $payload = base64_decode($encrypted, true);

        if ($payload === false) {
            throw new InvalidArgumentException('Invalid Base64 payload.');
        }

        if (strlen($payload) < self::PAYLOAD_HEADER_LENGTH) {
            throw new InvalidArgumentException('Invalid encrypted payload.');
        }

        $salt = substr($payload, 0, self::SALT_LENGTH);
        $iv = substr($payload, self::SALT_LENGTH, self::IV_LENGTH);
        $tag = substr($payload, self::SALT_LENGTH + self::IV_LENGTH, self::TAG_LENGTH);
        $ciphertext = substr($payload, self::PAYLOAD_HEADER_LENGTH);
        $key = $this->deriveKey($salt);

        $plaintext = openssl_decrypt(
            $ciphertext,
            self::CIPHER,
            $key,
            OPENSSL_RAW_DATA,
            $iv,
            $tag,
            ''
        );

        if ($plaintext === false) {
            throw new RuntimeException('Decryption failed.');
        }

        return $plaintext;
    }

    private function deriveKey(string $salt): string
    {
        $key = hash_pbkdf2(
            self::PBKDF2_ALGORITHM,
            $this->password,
            $salt,
            self::PBKDF2_ITERATIONS,
            self::KEY_LENGTH,
            true
        );

        if (strlen($key) !== self::KEY_LENGTH) {
            throw new RuntimeException('Key derivation failed.');
        }

        return $key;
    }
}
