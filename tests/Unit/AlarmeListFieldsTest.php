<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class AlarmeListFieldsTest extends TestCase
{
    /**
     * A tela de edicao preenche o formulario com `alarme[name]` para cada campo
     * com `name`. Se a listagem deixar de devolver algum desses campos, os
     * valores sao apagados e um posterior save grava NULL no banco.
     */
    public function testListagemDeAlarmesDevolveEnderecoELocalVinculado(): void
    {
        $source = (string) file_get_contents(__DIR__ . '/../../api/v2/api_alarmes.php');

        $expected = [
            'AS bairro',
            'AS cidade',
            'AS uf',
            'AS cep',
            'AS local_id',
            'LEFT JOIN locais l ON l.id = COALESCE(a.alarme_local_id, lc.local_id)',
        ];

        foreach ($expected as $needle) {
            $this->assertStringContainsString(
                $needle,
                $source,
                'api_alarmes deve devolver "' . $needle . '" para a edicao de alarmes.'
            );
        }
    }
}
