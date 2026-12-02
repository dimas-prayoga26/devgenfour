<?php

namespace Tests\Feature;

use App\Models\Intern;
use App\Support\QrCode;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class InternVerificationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_anyone_scanning_a_certificate_sees_the_intern_details(): void
    {
        $intern = Intern::factory()->create([
            'name' => 'Rina Kartika',
            'division' => 'Full Stack Developer',
            'year' => 2026,
            'sequence' => 1,
            'photo_path' => 'interns/rina.jpg',
            'start_date' => '2026-07-01',
            'end_date' => '2026-09-30',
        ]);

        $response = $this->get("/verify/{$intern->id}");

        $response->assertOk()
            ->assertSeeText('Terverifikasi')
            ->assertSeeText('Sertifikat ini asli dan terdaftar resmi di Devgenfour.')
            ->assertSeeTextInOrder(['Peserta Magang · Full Stack Developer', 'Rina Kartika', 'No. Sertifikat', '00012026', 'Tanggal Mulai', '1 Juli 2026', 'Tanggal Selesai', '30 September 2026'])
            ->assertSee(asset('storage/interns/rina.jpg'), false)
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false);
    }

    public function test_download_button_appears_once_the_intern_has_a_certificate(): void
    {
        $generated = Intern::factory()->create();
        $uploaded = Intern::factory()->withCertificate()->create();
        $withoutDivision = Intern::factory()->withoutDivision()->create();

        $this->get("/verify/{$generated->id}")
            ->assertSeeText('Download Sertifikat')
            ->assertSee(route('interns.certificate', $generated), false);
        $this->get("/verify/{$uploaded->id}")
            ->assertSeeText('Download Sertifikat')
            ->assertSee(route('interns.certificate', $uploaded), false);
        $this->get("/verify/{$withoutDivision->id}")
            ->assertOk()
            ->assertDontSeeText('Download Sertifikat');
    }

    public function test_generated_certificate_prints_the_intern_details_with_a_qr_code_to_their_verification_page(): void
    {
        $intern = Intern::factory()->create([
            'name' => 'Rina Kartika',
            'division' => 'Full Stack Developer',
            'year' => 2026,
            'sequence' => 1,
            'start_date' => '2026-07-01',
            'end_date' => '2026-09-30',
            'issue_date' => '2026-10-07',
        ]);

        $response = $this->get("/verify/{$intern->id}/certificate");

        $response->assertOk()
            ->assertSeeTextInOrder(['SERTIFIKAT MAGANG', 'No. Sertifikat: 00012026', 'RINA KARTIKA', 'FULL STACK DEVELOPER', '1 Juli 2026', '30 September 2026', 'Indramayu, 7 Oktober 2026'])
            ->assertSee(QrCode::svgDataUri(route('interns.verify', $intern)), false)
            ->assertSeeText('Cetak / Simpan PDF')
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false);
    }

    public function test_uploaded_certificate_is_downloaded_instead_of_the_generated_one(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('interns/acak.pdf', 'isi sertifikat');
        $intern = Intern::factory()->withCertificate('interns/acak.pdf')->create(['name' => 'Rina Kartika', 'year' => 2026, 'sequence' => 1]);

        $response = $this->get("/verify/{$intern->id}/certificate");

        $response->assertOk()->assertDownload('Sertifikat-00012026-rina-kartika.pdf');
        $this->assertSame('isi sertifikat', $response->streamedContent());
    }

    public function test_intern_without_a_division_has_no_certificate_yet(): void
    {
        $intern = Intern::factory()->withoutDivision()->create();

        $this->get("/verify/{$intern->id}/certificate")->assertNotFound();
    }

    public function test_unknown_certificate_shows_a_not_found_message(): void
    {
        $response = $this->get('/verify/'.Str::uuid7());

        $response->assertNotFound()
            ->assertSeeText('Sertifikat tidak ditemukan')
            ->assertSeeText('Tidak terverifikasi')
            ->assertDontSeeText('Sertifikat ini asli');
    }

    public function test_malformed_code_shows_the_same_not_found_message(): void
    {
        $response = $this->get('/verify/bukan-uuid');

        $response->assertNotFound()->assertSeeText('Sertifikat tidak ditemukan');
    }
}
