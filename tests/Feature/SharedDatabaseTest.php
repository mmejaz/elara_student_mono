<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\File;
use Tests\TestCase;

class SharedDatabaseTest extends TestCase
{
    public function test_migrations_are_only_in_the_main_project(): void
    {
        $this->assertSame([], File::glob(database_path('migrations/*.php')));
    }
}
