<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_application_redirects_home_to_students(): void
    {
        $this->get('/')->assertRedirect(route('students.index'));
    }
}
