<?php

namespace Tests\Feature;

use Tests\TestCase;

class FioApiTest extends TestCase
{
    public function test_get_fio_returns_answer(): void
    {
        $this->getJson('/api/fio')
            ->assertOk()
            ->assertExactJson([
                'fio' => 'Халилов Артем Эдуардович',
                'message' => 'Ваше ФИО Халилов Артем Эдуардович',
            ]);
    }

    public function test_get_fio_accepts_fio_query_param(): void
    {
        $this->getJson('/api/fio?fio=' . urlencode('Халилов Артем'))
            ->assertOk()
            ->assertJsonPath('message', 'Ваше ФИО Халилов Артем Эдуардович');
    }

    public function test_post_fio_returns_answer(): void
    {
        $this->postJson('/api/fio', ['fio' => 'Халилов Артем Эдуардович'])
            ->assertOk()
            ->assertJson([
                'fio' => 'Халилов Артем Эдуардович',
                'message' => 'Ваше ФИО Халилов Артем Эдуардович',
            ]);
    }

    public function test_post_fio_requires_fio_field(): void
    {
        $this->postJson('/api/fio', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors('fio');
    }
}
