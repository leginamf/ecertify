<?php

namespace Tests\Feature;

use App\Models\Certificate;
use App\Models\CertificateBatch;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use ZipArchive;

class UserDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_dashboard_and_subscription(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('user.subscription.index'))->assertRedirect(route('login'));
        $this->post(route('user.subscription.buy'), ['quantity' => 5])->assertRedirect(route('login'));
    }

    public function test_user_can_view_dashboard_download_pdf_zip_and_reopen_preview(): void
    {
        $owner = User::factory()->create([
            'phone' => '081234567890',
            'organization_name' => 'HIMA TRPL',
            'free_certificates_used' => 2,
            'free_quota_limit' => 5,
            'paid_quota' => 10,
        ]);
        $otherUser = User::factory()->create(['phone' => '089876543210']);

        $batch = CertificateBatch::create([
            'user_id' => $owner->id,
            'template' => 'modern-blue',
            'organization_name' => 'HIMA TRPL',
            'event_name' => 'Workshop Laravel',
            'event_date' => '2026-12-10',
            'description' => 'Pelatihan backend Laravel.',
            'signer_name' => 'Daffa',
            'signer_position' => 'Ketua',
        ]);

        $cert1 = Certificate::create([
            'certificate_batch_id' => $batch->id,
            'user_id' => $owner->id,
            'certificate_number' => '001/SERT/HIMA-B1/XII/2026',
            'verification_code' => 'VERIFY0001',
            'recipient_name' => 'Ahmad Fauzi',
            'institution' => 'Politeknik Mardira',
        ]);

        $cert2 = Certificate::create([
            'certificate_batch_id' => $batch->id,
            'user_id' => $owner->id,
            'certificate_number' => '002/SERT/HIMA-B1/XII/2026',
            'verification_code' => 'VERIFY0002',
            'recipient_name' => 'Siti Rahma',
            'institution' => 'Universitas Majalengka',
        ]);

        // Dashboard index + search
        $this->actingAs($owner)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Workshop Laravel')
            ->assertSee('Ahmad Fauzi')
            ->assertSee('001/SERT/HIMA-B1/XII/2026')
            ->assertSee('13'); // 3 free remaining + 10 paid

        // Ownership guard for other user
        $this->actingAs($otherUser)
            ->get(route('dashboard.certificates.download', $cert1))
            ->assertForbidden();

        $this->actingAs($otherUser)
            ->get(route('dashboard.batches.zip', $batch))
            ->assertForbidden();

        // Owner download single PDF
        $pdfRes = $this->actingAs($owner)
            ->get(route('dashboard.certificates.download', $cert1));
        $pdfRes->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $pdfRes->getContent());
        $this->assertSame(1, $cert1->fresh()->download_count);

        // Owner download batch ZIP
        $zipRes = $this->actingAs($owner)
            ->get(route('dashboard.batches.zip', $batch));
        $zipRes->assertOk();
        $zipBytes = $zipRes->streamedContent();
        $this->assertStringStartsWith('PK', $zipBytes);
        $this->assertSame(1, $cert2->fresh()->download_count);

        // Owner reopen batch in preview
        $this->actingAs($owner)
            ->get(route('dashboard.batches.preview', $batch))
            ->assertRedirect(route('participants.preview.show'));
    }
}
