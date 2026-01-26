<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Ticket;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class TicketService
{
    public function createTicket(array $data, array $files = []): Ticket
    {
        return DB::transaction(function () use ($data, $files) {
            $customer = Customer::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'phone' => $data['phone']
                ]
            );

            $ticket = Ticket::create([
                'customer_id' => $customer->id,
                'subject' => $data['subject'],
                'message' => $data['message'],
                'status' => 'new',
            ]);

            if (!empty($files)) {
                foreach ($files as $file) {
                    if ($file instanceof UploadedFile && $file->isValid()) {
                        $ticket->addMedia($file)
                            ->toMediaCollection('files');
                    }
                }
            }

            return $ticket;
        });
    }
}
