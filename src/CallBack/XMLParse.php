<?php

namespace YooloMine\WecomCrypto\CallBack;

class XMLParse
{
    /**
     * 提取出xml数据包中的加密消息
     * @param string $xmltext 待提取的xml字符串
     * @return array 提取出的加密消息字符串
     */
    public function extract($xmltext): array
    {
        try {
            $previous = libxml_use_internal_errors(true);
            $xml = new \DOMDocument();
            $xml->loadXML($xmltext, LIBXML_NONET);
            $array_e = $xml->getElementsByTagName('Encrypt');
            if ($array_e->length < 1 || $array_e->item(0) === null) {
                libxml_clear_errors();
                libxml_use_internal_errors($previous);
                return [ErrorCode::ParseXmlError, null];
            }
            $encrypt = $array_e->item(0)->nodeValue;
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
            return [ErrorCode::OK, $encrypt];
        } catch (\Exception $e) {
            libxml_clear_errors();
            libxml_use_internal_errors($previous ?? false);
            return [ErrorCode::ParseXmlError, null];
        }
    }

    /**
     * 生成xml消息
     * @param string $encrypt 加密后的消息密文
     * @param string $signature 安全签名
     * @param string $timestamp 时间戳
     * @param string $nonce 随机字符串
     */
    public function generate($encrypt, $signature, $timestamp, $nonce): string
    {
        $format = "<xml>
        <Encrypt><![CDATA[%s]]></Encrypt>
        <MsgSignature><![CDATA[%s]]></MsgSignature>
        <TimeStamp>%s</TimeStamp>
        <Nonce><![CDATA[%s]]></Nonce>
        </xml>";
        return sprintf($format, $encrypt, $signature, $timestamp, $nonce);
    }

}