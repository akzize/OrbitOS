<?php

test('the page renders the palette stored in the cookie', function () {
    $response = $this->withUnencryptedCookie('palette', 'sand')->get(route('login'));

    $response->assertOk();
    $response->assertSee('data-palette="sand"', false);
});

test('the page falls back to the default palette', function (?string $cookie) {
    $request = $cookie === null ? $this : $this->withUnencryptedCookie('palette', $cookie);

    $response = $request->get(route('login'));

    $response->assertOk();
    $response->assertSee('data-palette="paper"', false);
})->with([
    'no cookie' => [null],
    'unknown palette' => ['neon'],
    'markup injection' => ['"><script>alert(1)</script>'],
]);
