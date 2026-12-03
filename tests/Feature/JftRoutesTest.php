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
            ->assertSee("mode: 'book'", false);
        $this->get('/study/kotoba')->assertStatus(200)->assertSee('Kosakata JFT-Basic');
        $this->get('/study/bunpou')->assertStatus(200)->assertSee('Tata Bahasa JFT-Basic');
        $this->get('/exam')
            ->assertStatus(200)
            ->assertSee('Pilih Paket Soal Ujian')
            ->assertSee('CHICHI 父 UPDATE');
    }

    public function test_cbt_redirects_when_no_active_exam_session(): void
    {
        $this->get('/exam/cbt')->assertRedirect(route('exam.index'));
        $this->get('/exam/result')->assertRedirect(route('exam.index'));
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
