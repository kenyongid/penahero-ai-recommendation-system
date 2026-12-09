<?php

namespace Tests\Feature;

use App\Models\ChatSession;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ChatbotProtectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_session_requests_are_limited_before_reaching_gemini(): void
    {
        $cookieName = config('session.cookie');
        $first = $this->postJson(route('chatbot.message'), [])->assertUnprocessable();
        $this->withCookies([$cookieName => $first->getCookie($cookieName)->getValue()])->withCredentials();

        for ($attempt = 1; $attempt < 6; $attempt++) {
            $this->postJson(route('chatbot.message'), [])->assertUnprocessable();
        }

        $this->postJson(route('chatbot.message'), [])->assertTooManyRequests();
    }

    public function test_only_expired_chat_records_are_pruned(): void
    {
        $record = ['session_id' => 'fixture', 'user_query' => 'Contoh pertanyaan', 'system_response' => 'Contoh jawaban'];
        $expired = DB::table('chat_sessions')->insertGetId([...$record, 'created_at' => now()->subDays(31)]);
        $retained = DB::table('chat_sessions')->insertGetId([...$record, 'created_at' => now()->subDays(29)]);

        $this->artisan('model:prune', ['--model' => [ChatSession::class]])->assertSuccessful();

        $this->assertDatabaseMissing('chat_sessions', ['id' => $expired]);
        $this->assertDatabaseHas('chat_sessions', ['id' => $retained]);
    }
}
