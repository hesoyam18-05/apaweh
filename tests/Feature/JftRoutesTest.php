<?php

namespace Tests\Feature;

use Tests\TestCase;

class JftRoutesTest extends TestCase
{
    public function test_home_and_study_pages_load_successfully(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('JFT-Basic');
        $this->get('/study/kanji')
            ->assertStatus(200)
            ->assertSee('Kanji Buku JFT')
            ->assertSee('Day Awal')
            ->assertSee('Halaman tabel Kanji Buku JFT')
            ->assertSee('Daftar kanji untuk Day ini belum tersedia.')
            ->assertDontSee('Materi Asli')
            ->assertDontSee('kanji_book/')
            ->assertSee("mode: 'book'", false);
        $this->get('/study/kotoba')
            ->assertOk()
            ->assertSee('Day 01 · 55 kosakata')
            ->assertDontSee('kotobaApp(', false);
        $this->get('/study/kotoba?mode=regular')
            ->assertOk()
            ->assertSee('Kosakata JFT-Basic (Kotoba)')
            ->assertSee('kotobaApp(', false);
        $this->get('/study/bunpou')->assertStatus(200)->assertSee('Tata Bahasa JFT-Basic');
        $this->get('/study/perubahan-kata')
            ->assertStatus(200)
            ->assertSee('Perubahan Kata Kerja')
            ->assertSee('かのうけい')
            ->assertSee('けんじょうご')
            ->assertSee('Kata Sifat');
        $this->get('/study/tanggal-satuan')
            ->assertStatus(200)
            ->assertSee('Tanggal, Bulan, Tahun')
            ->assertSee('ついたち')
            ->assertSee('いっかい');
        $this->get('/study/partikel')
            ->assertStatus(200)
            ->assertSee('Partikel Bahasa Jepang')
            ->assertSee('Kuis Isian');
        $this->get('/study/kaiwa')
            ->assertStatus(200)
            ->assertSee('Percakapan Harian')
            ->assertSee('Kuis Respons Kaiwa');
        $this->get('/study/kosoado')
            ->assertStatus(200)
            ->assertSee('こそあど')
            ->assertSee('Posisi');
        $this->get('/exam')
            ->assertStatus(200)
            ->assertSee('Pilih Paket Soal Ujian')
            ->assertSee('Acak Sesuai Pedoman JFT-Basic')
            ->assertSee('CHICHI 父 UPDATE');
    }

    public function test_cbt_redirects_when_no_active_exam_session(): void
    {
        $this->get('/exam/cbt')->assertRedirect(route('exam.index'));
        $this->get('/exam/result')->assertRedirect(route('exam.index'));
    }

    public function test_kotoba_book_shows_transcribed_vocabulary_and_study_modes_for_the_selected_day(): void
    {
        $this->get('/study/kotoba?mode=book&day=23')
            ->assertOk()
            ->assertSee('Kotoba Buku JFT')
            ->assertSee('Day 23 · 71 kosakata')
            ->assertSee('Cara Baca')
            ->assertSee('Flashcard')
            ->assertSee('Day Awal')
            ->assertSee('Day Akhir')
            ->assertSee('Jumlah Soal')
            ->assertSee('air mata')
            ->assertSee('terus-menerus')
            ->assertViewHas('selectedBookDay', fn (array $day): bool => $day['day'] === 23)
            ->assertViewHas('quizCards', fn (array $cards): bool => in_array([
                'day' => 1,
                'kanji' => '洗面台',
                'reading' => 'せんめんだい',
                'meaning' => 'wastafel',
            ], $cards, true))
            ->assertDontSee('kotoba_book/')
            ->assertDontSee('kotobaApp(', false);
    }

    public function test_kotoba_book_shows_an_empty_state_for_day_without_vocabulary(): void
    {
        $this->get('/study/kotoba?mode=book&day=17')
            ->assertOk()
            ->assertSee('Kosakata untuk hari ini belum tersedia.')
            ->assertSee('Day Awal');
    }

    public function test_kotoba_book_defaults_to_day_one_for_an_unknown_day(): void
    {
        $this->get('/study/kotoba?mode=book&day=99')
            ->assertOk()
            ->assertSee('Day 01 · 55 kosakata')
            ->assertSee('wastafel');
    }

    public function test_full_exam_flow_with_selected_package_from_start_to_certificate_result(): void
    {
        // Start exam with specific PDF package
        $startResponse = $this->post('/exam/start', [
            'package' => 'chichi',
        ]);
        $startResponse->assertRedirect(route('exam.cbt'));

        // Open CBT interface
        $cbtResponse = $this->get('/exam/cbt');
        $cbtResponse->assertStatus(200);
        $cbtResponse->assertSee('CHICHI 父 UPDATE');
        $cbtResponse->assertSee('Question Navigator');
        $cbtResponse->assertDontSee('correct_index');

        // Grab generated exam from session to submit valid answers
        $examSet = session('jft_active_exam');
        $this->assertIsArray($examSet);
        $this->assertSame('chichi', $examSet['metadata']['package_slug']);
        $this->assertCount(39, $examSet['questions']);

        $answers = [];
        foreach ($examSet['questions'] as $q) {
            $answers[$q['id']] = $q['correct_index'];
        }

        // Save intermediate progress via AJAX endpoint
        $this->postJson('/exam/progress', [
            'answers' => [$examSet['questions'][0]['id'] => 0],
            'flags' => [$examSet['questions'][1]['id']],
        ])->assertStatus(200)->assertJson(['saved' => true]);

        // Submit full exam
        $submitResponse = $this->post('/exam/submit', [
            'answers_json' => json_encode($answers),
        ]);
        $submitResponse->assertRedirect(route('exam.result'));

        // Verify result certificate page
        $resultResponse = $this->get('/exam/result');
        $resultResponse->assertStatus(200);
        $resultResponse->assertSee('The Japan Foundation Test for Basic Japanese (JFT-Basic) - Test Result Notification');
        $resultResponse->assertSee('CHICHI 父 UPDATE');
        $resultResponse->assertSee('161');
        $resultResponse->assertSee('PASSED (Level A2 Achieved)');
    }
}
