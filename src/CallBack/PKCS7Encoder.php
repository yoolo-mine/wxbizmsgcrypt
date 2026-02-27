<?php

namespace YooloMine\WecomCrypto\CallBack;

class PKCS7Encoder
{
    public const BLOCK_SIZE = 32;

    /**
     * @param $text
     * @return string 补齐明文字符串
     */
    public function encode($text): string
    {
        $text = (string)$text;
        $text_length = strlen($text);
        //计算需要填充的位数
        $amount_to_pad = self::BLOCK_SIZE - ($text_length % self::BLOCK_SIZE);
        if ($amount_to_pad == 0) {
            $amount_to_pad = self::BLOCK_SIZE;
        }
        //获得补位所用的字符
        $pad_chr = chr($amount_to_pad);
        $tmp = str_repeat($pad_chr, $amount_to_pad);
        return $text . $tmp;
    }

    /**
     * 对解密后的明文进行补位删除
     * @param $text
     * @return string
     */
    public function decode($text): string
    {
        $text = (string)$text;
        $pad = ord(substr($text, -1));
        if ($pad < 1 || $pad > self::BLOCK_SIZE) {
            $pad = 0;
        }
        return substr($text, 0, (strlen($text) - $pad));
    }
}