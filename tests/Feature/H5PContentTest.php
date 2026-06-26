<?php

namespace Tests\Feature;

use Tests\TestCase;

class H5PContentTest extends TestCase
{
    public function test_index_requires_authentication(): void
    {
        $response = $this->get(route('h5p.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_create_requires_authentication(): void
    {
        $response = $this->get(route('h5p.create'));

        $response->assertRedirect(route('login'));
    }

    public function test_delete_requires_authentication(): void
    {
        $response = $this->delete(route('h5p.delete', 1));

        $response->assertRedirect(route('login'));
    }
}
