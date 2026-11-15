<?php

test('the home page sends visitors to today', function () {
    $response = $this->get(route('home'));

    $response->assertRedirect(route('today'));
});
