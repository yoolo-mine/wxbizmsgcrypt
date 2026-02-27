<?php

namespace YooloMine\WecomCrypto\CallBack;

use YooloMine\WecomCrypto\CallBack\ErrorCode;

/**
 * Prpcrypt class
 * 提供接收和推送给公众平台消息的加解密接口.
 */
class Prpcrypt
{
    private $key = '';
    private $iv = '';

    /**
     * Prpcrypt constructor.
     * @param $k
     */
    public function __construct($k)
    {
        $decoded = base64_decode((string)$k . '=', true);
        $this->key = $decoded === false ? '' : $decoded;
        $this->iv = substr($this->key, 0, 16);
    }

    /**
     * 加密
     *
     * @param $text
     * @param $receiveId
     * @return array
     */
    public function encrypt($text, $receiveId): array
    {
        try {
            //拼接
            $text = $this->getRandomStr() . pack('N', strlen((string)$text)) . (string)$text . (string)$receiveId;
            //添加PKCS#7填充
            $pkc_encoder = new PKCS7Encoder();
            $text = $pkc_encoder->encode($text);
            //加密（返回base64字符串）
            $cipherRaw = openssl_encrypt($text, 'AES-256-CBC', $this->key, OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING, $this->iv);
            if ($cipherRaw === false) {
                return [ErrorCode::EncryptAESError, null];
            }
            $encrypted = base64_encode($cipherRaw);
            return [ErrorCode::OK, $encrypted];
        } catch (\Exception $e) {
            return [ErrorCode::EncryptAESError, null];
        }
    }

    /**
     * 解密
     *
     * @param $encrypted
     * @param $receiveId
     * @return array
     */
    public function decrypt($encrypted, $receiveId): array
    {
        try {
            $cipherRaw = base64_decode((string)$encrypted, true);
            if ($cipherRaw === false) {
                return [ErrorCode::DecodeBase64Error, null];
            }
            $decrypted = openssl_decrypt($cipherRaw, 'AES-256-CBC', $this->key, OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING, $this->iv);
            if ($decrypted === false) {
                return [ErrorCode::DecryptAESError, null];
            }
        } catch (\Exception $e) {
            return [ErrorCode::DecryptAESError, null];
        }
        try {
            //删除PKCS#7填充
            $pkc_encoder = new PKCS7Encoder();
            $result = $pkc_encoder->decode($decrypted);
            if (strlen($result) < 16) {
                return [ErrorCode::IllegalBuffer, null];
            }
            //拆分
            $content = substr($result, 16);
            if (strlen($content) < 4) {
                return [ErrorCode::IllegalBuffer, null];
            }
            $len_list = unpack('N', substr($content, 0, 4));
            $xml_len = isset($len_list[1]) ? (int)$len_list[1] : -1;
            if ($xml_len < 0 || (4 + $xml_len) > strlen($content)) {
                return [ErrorCode::IllegalBuffer, null];
            }
            $xml_content = substr($content, 4, $xml_len);
            $from_receiveId = substr($content, $xml_len + 4);
        } catch (\Exception $e) {
            return [ErrorCode::IllegalBuffer, null];
        }
        if ($from_receiveId != (string)$receiveId) {
            return [ErrorCode::ValidateCorpidError, null];
        }
        return [ErrorCode::OK, $xml_content];
    }

    /**
     * 生成随机字符串
     *
     * @return string
     */
    private function getRandomStr()
    {
        try {
            return random_bytes(16);
        } catch (\Exception $e) {
            $str = '';
            $str_pol = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';
            $max = strlen($str_pol) - 1;
            for ($i = 0; $i < 16; $i++) {
                $str .= $str_pol[mt_rand(0, $max)];
            }
            return $str;
        }
    }
}