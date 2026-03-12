<?php

namespace tests\Feature\Api;

use App\Models\Ticket;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class TicketTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    /**
     * Создание тикета
     */
    public function test_create_ticket()
    {
        $data = [
            'name'    => 'Иван Петров',
            'phone'   => '+79001234567',
            'email'   => 'ivan@example.com',
            'subject' => 'Проблема с заказом',
            'message' => 'Не могу войти в личный кабинет',
        ];

        $response = $this->postJson('/api/tickets', $data);

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'id',
                     'customer' => ['name', 'phone', 'email'],
                     'subject',
                     'message',
                     'status',
                 ]);

        $this->assertDatabaseHas('customers', ['phone' => '+79001234567']);
        $this->assertDatabaseHas('tickets', ['subject' => 'Проблема с заказом']);
    }

    /**
     * Ошибка валидации
     */
    public function test_validation_fails()
    {
        $response = $this->postJson('/api/tickets', []);
        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['name', 'phone', 'subject', 'message']);
    }

    /**
     * Неправильный формат номера телефона
     */
    public function test_phone_wrong_format()
    {
        $data = [
            'name'    => 'Тест',
            'phone'   => '12345',
            'subject' => 'Тема',
            'message' => 'Сообщение',
        ];
        $response = $this->postJson('/api/tickets', $data);
        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['phone']);
    }

    /**
     * Повторная отправка дважды в день
     */
    public function test_duplicate_ticket()
    {
        $data = [
            'name'    => 'Иван',
            'phone'   => '+79001112233',
            'subject' => 'Первая',
            'message' => 'Сообщение 1',
        ];
        $this->postJson('/api/tickets', $data)->assertStatus(200);

        $response = $this->postJson('/api/tickets', $data);
        $response->assertStatus(422)
                 ->assertJson(['error' => 'Вы уже отправляли заявку сегодня. Попробуйте завтра.']);
    }

    /**
     * Прикладывание файла
     */
    public function test_attach_files()
    {
        $file = UploadedFile::fake()->image('photo.jpg');
        $data = [
            'name'    => 'Файловый тест',
            'phone'   => '+79009998877',
            'subject' => 'С файлом',
            'message' => 'Текст',
            'files'   => [$file],
        ];

        $response = $this->postJson('/api/tickets', $data);
        $response->assertStatus(200);

        $ticketId = $response->json('id');
        $ticket = Ticket::find($ticketId);
        $this->assertCount(1, $ticket->getMedia('ticket_files'));
    }
}
