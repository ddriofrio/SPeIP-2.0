<?php

namespace Tests\Unit\Catalogos;

use App\Support\Catalogos\MetasOds;
use Tests\TestCase;

class MetasOdsTest extends TestCase
{
    public function test_de_devuelve_las_metas_oficiales_del_ods_1(): void
    {
        $metas = MetasOds::de(1);

        $this->assertCount(7, $metas);
        $this->assertArrayHasKey('1.1', $metas);
        $this->assertStringContainsString('erradicar la pobreza extrema', $metas['1.1']);
    }

    public function test_de_devuelve_arreglo_vacio_si_el_ods_no_existe(): void
    {
        $metas = MetasOds::de(99);

        $this->assertSame([], $metas);
    }
}
