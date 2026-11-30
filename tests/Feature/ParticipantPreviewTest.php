<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Tests\TestCase;

class ParticipantPreviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_preview_keeps_certificate_information_and_participants(): void
    {
        Storage::fake('local');

        $spreadsheet = new Spreadsheet();
        $spreadsheet->getActiveSheet()->fromArray([
            ['No', 'Nama Peserta', 'Asal Instansi'],
            [1, 'Ayu Lestari', 'Universitas Contoh'],
        ]);

        $filePath = tempnam(sys_get_temp_dir(), 'ecertify-');
        (new Xlsx($spreadsheet))->save($filePath);

        try {
            $response = $this->actingAs(User::factory()->create([
                'phone' => '081234567890',
            ]))
                ->post(route('participants.preview'), [
                    'template' => 'modern-blue',
                    'organization_name' => 'Organisasi Contoh',
                    'event_name' => 'Seminar Contoh',
                    'event_date' => '2026-11-16',
                    'description' => 'Deskripsi kegiatan',
                    'signer_name' => 'Nama Penandatangan',
                    'signer_position' => 'Ketua',
                    'quantity' => 1,
                    'excel_file' => UploadedFile::fake()->createWithContent(
                        'peserta.xlsx',
                        file_get_contents($filePath)
                    ),
                    'signature' => UploadedFile::fake()->createWithContent(
                        'signature.png',
                        base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jf5sAAAAASUVORK5CYII=')
                    ),
                ]);
        } finally {
            unlink($filePath);
        }

        $response->assertOk()
            ->assertViewIs('certificates.participants-preview')
            ->assertViewHas('participants', function (array $participants): bool {
                if (count($participants) !== 1) {
                    return false;
                }

                $first = $participants[0];

                return ($first['name'] ?? null) === 'Ayu Lestari'
                    && ($first['institution'] ?? null) === 'Universitas Contoh'
                    && !empty($first['certificate_id'])
                    && !empty($first['certificate_number'])
                    && !empty($first['verification_code'])
                    && !empty($first['signer_qr_image']);
            })
            ->assertViewHas('certificateData.organization_name', 'Organisasi Contoh')
            ->assertSee('Sertifikat Siap Diunduh')
            ->assertSee('Organisasi Contoh')
            ->assertSee('Ayu Lestari')
            ->assertSee('Seminar Contoh')
            ->assertDontSee('Preview Data Peserta');

        $this->get(route('certificates.create', 'modern-blue'))
            ->assertOk()
            ->assertSee('value="Organisasi Contoh"', false)
            ->assertSee('1 data peserta tersimpan')
            ->assertSee('Tanda tangan tersimpan');

        $pdf = $this->get(route('certificates.download', 0));
        $pdf->assertOk()
            ->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $pdf->getContent());
    }
}
