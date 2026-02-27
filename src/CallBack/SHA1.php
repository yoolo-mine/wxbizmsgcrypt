<?php

namespace YooloMine\WecomCrypto\CallBack;

use YooloMine\WecomCrypto\CallBack\ErrorCode;

class SHA1
{
    /**
     * 用SHA1算法生成安全签名
     * @param string $token 票据
     * @param string $timestamp 时间戳
     * @param string $nonce 随机字符串
     * @param string $encrypt_msg 密文消息
     * @return array
     */
    public function getSHA1($token, $timestamp, $nonce, $encrypt_msg): array
    {
        //排序
        try {
            $array = [$encrypt_msg, $token, $timestamp, $nonce];
            sort($array, SORT_STRING);
            $str = implode($array);
            return [ErrorCode::OK, sha1($str)];
        } catch (\Exception $e) {
            return [ErrorCode::ComputeSignatureError, null];
        }
    }
}