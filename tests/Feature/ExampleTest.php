<?php

test('the home page redirects to the panel', function () {
    $response = $this->get('/');

    $response->assertRedirect('/panel');
});
