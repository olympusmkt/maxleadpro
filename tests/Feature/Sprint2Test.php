<?php
namespace Tests\Feature;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Agency;
use App\Domain\CRM\DTOs\LeadDTO;
use App\Actions\CRM\CreateLeadAction;
use App\Models\Lead;
class Sprint2Test extends TestCase {
    use RefreshDatabase;
    public function test_can_create_lead_and_calculate_score() {
        $agency = Agency::create(["name" => "Test Agency"]);
        $dto = new LeadDTO(
            agency_id: $agency->id,
            name: "John Doe",
            email: "john@example.com",
            phone: "123456789",
            document: "12345678901",
            domain: "example.com",
            latitude: 10.0,
            longitude: 10.0
        );
        $action = app(CreateLeadAction::class);
        $lead = $action->execute($dto);
        $this->assertInstanceOf(Lead::class, $lead);
        $this->assertEquals("John Doe", $lead->name);
        $this->assertEquals(65, $lead->score); // 10 + 10 + 20 + 15 + 10
        $this->assertDatabaseHas("lead_histories", ["lead_id" => $lead->id, "action" => "CREATED"]);
    }
    public function test_deduplication_prevents_duplicates() {
        $agency = Agency::create(["name" => "Test Agency"]);
        $action = app(CreateLeadAction::class);
        $dto1 = new LeadDTO(agency_id: $agency->id, name: "John", email: "john@example.com");
        $lead1 = $action->execute($dto1);
        $dto2 = new LeadDTO(agency_id: $agency->id, name: "John Clone", email: "john@example.com");
        $lead2 = $action->execute($dto2);
        
        // Should return the exact same lead ID
        $this->assertEquals($lead1->id, $lead2->id);
        $this->assertDatabaseHas("lead_histories", ["lead_id" => $lead1->id, "action" => "DUPLICATE_ATTEMPT"]);
    }
}
