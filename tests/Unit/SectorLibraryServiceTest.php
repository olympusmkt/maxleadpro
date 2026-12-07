<?php

namespace Tests\Unit;

use App\Services\SectorLibraryService;
use Tests\TestCase;

class SectorLibraryServiceTest extends TestCase
{
    public function test_resolves_common_niches_to_sector_slugs(): void
    {
        $this->assertSame('advogado', SectorLibraryService::slug('Advocacia Empresarial'));
        $this->assertSame('dentista', SectorLibraryService::slug('Clínica Odontológica'));
        $this->assertSame('dentista', SectorLibraryService::slug('Implante Dentário'));
        $this->assertSame('psicologo', SectorLibraryService::slug('Psicóloga Clínica'));
        $this->assertSame('beleza', SectorLibraryService::slug('Salão de Beleza'));
        $this->assertSame('obras', SectorLibraryService::slug('Marcenaria e Móveis Planejados'));
        $this->assertSame('energia-solar', SectorLibraryService::slug('Energia Solar Fotovoltaica'));
        $this->assertSame('marketing', SectorLibraryService::slug('Tráfego Pago & Performance'));
    }

    public function test_falls_back_to_generic_sector(): void
    {
        $this->assertSame('generico', SectorLibraryService::slug('Serviços Especializados'));
        $this->assertSame('generico', SectorLibraryService::slug('Foo Bar Sem Setor'));
        $this->assertSame('generico', SectorLibraryService::slug(null));
    }

    public function test_does_not_match_short_keywords_inside_other_words(): void
    {
        // "pet" não deve casar com "petróleo".
        $this->assertSame('generico', SectorLibraryService::slug('Comércio de Petróleo'));
    }

    public function test_each_sector_has_a_complete_playbook(): void
    {
        foreach (SectorLibraryService::sectors() as $slug => $sector) {
            $this->assertNotEmpty($sector['label'], "Setor {$slug} sem label");
            $this->assertGreaterThanOrEqual(4, count($sector['services']), "Setor {$slug} com poucos serviços");
            $this->assertGreaterThanOrEqual(4, count($sector['benefits']), "Setor {$slug} com poucos benefícios");

            foreach (array_slice($sector['services'], 0, 6) as $service) {
                $this->assertNotEmpty($service[0] ?? null, "Serviço sem título em {$slug}");
                $this->assertNotEmpty($service[1] ?? null, "Serviço sem descrição em {$slug}");
            }
        }
    }
}
