<?php

namespace YooloMine\WecomCrypto\Test;

use PHPUnit\Framework\TestCase;
use YooloMine\WecomCrypto\CallBack\ErrorCode;
use YooloMine\WecomCrypto\WXBizMsgCrypt;

class VerifyURLTest extends TestCase
{
    public function testVerifyURLReturnIllegalAesKeyWhenKeyLengthInvalid()
    {
        $wxcpt = new WXBizMsgCrypt('token', 'too_short', 'corpId');

        $result = $wxcpt->VerifyURL('sig', '1', 'nonce', 'echo');

        $this->assertSame(ErrorCode::IllegalAesKey, $result);
    }
}