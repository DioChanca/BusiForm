<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * Sem instalação feita, o site encaminha para o assistente.
     */
    public function test_sem_instalacao_abre_o_assistente(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/install');
    }
}
