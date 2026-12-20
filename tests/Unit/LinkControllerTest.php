<?php

namespace Tests\Unit;

use App\Http\Controllers\LinkController;
use Tests\TestCase;

class LinkControllerTest extends TestCase
{
    public function test_away_decodes_url_safe_base64_links(): void
    {
        $url = 'https://github.com/radianser';
        $token = rtrim(strtr(base64_encode(rawurlencode($url)), '+/', '-_'), '=');

        $response = (new LinkController)->away('b64-' . $token);

        $this->assertSame($url, $response->getTargetUrl());
    }
}
