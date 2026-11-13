<?php

test('welcome page loads without errors', function () {
    visit('/')->assertNoSmoke();
});
