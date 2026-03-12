<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Ticket;
use Illuminate\Http\UploadedFile;

class TicketService
{
    public function __construct(
        protected CustomerService $customerService,
    ) {
    }

    public function createTicket(array $data, ?array $files = []): Ticket
    {
        if ($this->hasRecentTicket($data['phone'])) {
            throw new \Exception('Вы уже отправляли заявку сегодня. Попробуйте завтра.');
        }

        $customer = $this->customerService->firstOrCreate([
            'name'  => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'] ?? null,
        ]);

        $ticket = Ticket::create([
            'customer_id' => $customer->id,
            'subject' => $data['subject'],
            'message' => $data['message'],
            'status' => 'new',
        ]);

        if ($files) {
            foreach ($files as $file) {
                if ($file instanceof UploadedFile && $file->isValid()) {
                    $ticket->addMedia($file)->toMediaCollection('ticket_files');
                }
            }
        }

        return $ticket;
    }

    protected function hasRecentTicket(string $phone): bool
    {
        $customer = Customer::where('phone', $phone)->first();
        if (!$customer) return false;

        return $customer->tickets()
            ->whereDate('created_at', today())
            ->exists();
    }
}
