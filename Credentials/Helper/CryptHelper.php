<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Credentials\Credentials\Helper;

use Numbers\Credentials\Credentials\Model\Keys;
use Object\Error\EncryptionException;

class CryptHelper
{
    /**
     * @var array
     */
    protected static $cached_profiles = [];

    /**
     * Generate dynamic encryption key
     *
     * @param string $input_key
     * @param string $salt
     * @param int $tenant_id - 0 = global
     * @return string
     */
    public static function generateDynamicEncryptionKey(string $input_key, string $salt, int $tenant_id): string
    {
        // this binds new key to tenant
        $tenant_code = $tenant_id == 0 ? 'global' : ('t' . $tenant_id);
        // this binds new key to environment
        $application_key = \Application::get('crypt.default.tenant.' . $tenant_id . '.encryption_key')
            ?? \Application::get('crypt.default.encryption_key')
            ?? '';
        return hash_hkdf(
            'sha256',
            $input_key . $application_key,
            64,
            'nf-c0-' . $tenant_code. '-aes-256',
            $salt . $application_key,
        );
    }

    /**
     * Prepare key profile
     *
     * @param int $c0_key_id
     * @return array
     */
    public function prepareKeyProfile(int $c0_key_id): array
    {
        if (!isset(self::$cached_profiles[$c0_key_id])) {
            self::$cached_profiles[$c0_key_id] = Keys::getSingleStatic([
                'where' => [
                    'c0_key_tenant_id' => \Tenant::id(),
                    'c0_key_id' => $c0_key_id,
                ]
            ]);
            // crypt object
            $crypt = new \Crypt();
            // ifs its shared key
            if (isset(self::$cached_profiles[$c0_key_id]['c0_key_encryption_key'])) {
                self::$cached_profiles[$c0_key_id]['c0_key_encryption_key'] = $crypt->decrypt(self::$cached_profiles[$c0_key_id]['c0_key_encryption_key']);
                self::$cached_profiles[$c0_key_id]['c0_key_encryption_salt'] = $crypt->decrypt(self::$cached_profiles[$c0_key_id]['c0_key_encryption_salt']);
            } elseif (isset(self::$cached_profiles[$c0_key_id]['c0_key_master_password'])) {
                $new_key = \Session::get('numbers.c0.master_password.' . $c0_key_id . '.encrypted');
                if (isset($new_key)) {
                    $new_key = $crypt->decrypt(base64_decode($new_key));
                    self::$cached_profiles[$c0_key_id]['c0_key_encryption_key'] = sha1($new_key);
                    self::$cached_profiles[$c0_key_id]['c0_key_encryption_salt'] = \Application::get('crypt.default.salt');
                } else {
                    // master password
                    $message = loc('NF.Form.MasterPasswordIsRequiredForNameAndID', 'Master password required for key {key_name} #{key_id}.', [
                        'key_name' => self::$cached_profiles[$c0_key_id]['c0_key_name'],
                        'key_id' => $c0_key_id
                    ]);
                    /*
                    \Session::set('numbers.c0.' . $c0_key_id . '.master_password', [
                        'key_id' => $c0_key_id,
                        'message' => $message,
                        'hash' => self::$cached_profiles[$c0_key_id]['c0_key_master_password'],
                        'encrypted' => null,
                    ]);
                    */
                    throw new EncryptionException($message);
                }
            }
        }
        return self::$cached_profiles[$c0_key_id];
    }

    /**
     * Encrypt
     *
     * @param int $c0_key_id
     * @param string $data
     * @return string
     */
    public function encrypt(int $c0_key_id, string $data): string
    {
        $tenant_id = \Tenant::id();
        $profile = $this->prepareKeyProfile($c0_key_id);
        $encryption_key = self::generateDynamicEncryptionKey(
            $profile['c0_key_encryption_key'],
            $profile['c0_key_encryption_salt'],
            $tenant_id
        );
        $crypt = new \Crypt();
        return $crypt->encrypt($data, $encryption_key);
    }

    /**
     * Decrypt
     *
     * @param int $c0_key_id
     * @param string $data
     * @return string
     */
    public function decrypt(int $c0_key_id, string $data): string|bool
    {
        $tenant_id = \Tenant::id();
        $profile = $this->prepareKeyProfile($c0_key_id);
        $encryption_key = self::generateDynamicEncryptionKey(
            $profile['c0_key_encryption_key'],
            $profile['c0_key_encryption_salt'],
            $tenant_id
        );
        $crypt = new \Crypt();
        return $crypt->decrypt($data, $encryption_key);
    }

    /**
     * Is encrypted
     *
     * @param int $c0_key_id
     * @param string $data
     * @return bool
     */
    public function isEncrypted(int $c0_key_id, string $data): bool
    {
        return $this->decrypt($c0_key_id, $data) !== false;
    }
}
