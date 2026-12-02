<?php

namespace App\Http\Requests\Karyawan;

use App\Models\Ticket;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateTicketRequest extends StoreTicketRequest
{
    public function authorize(): bool
    {
        /** @var Ticket $ticket */
        $ticket = $this->route('ticket');

        return (int) $ticket->id_karyawan === (int) $this->user()->id_user;
    }

    public function rules(): array
    {
        /** @var Ticket $ticket */
        $ticket = $this->route('ticket');

        return parent::rules() + [
            'hapus_lampiran' => ['nullable', 'array'],
            'hapus_lampiran.*' => [
                'integer',
                Rule::exists('lampiran_ticket', 'id_lampiran')->where('id_ticket', $ticket->id_ticket),
            ],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            /** @var Ticket $ticket */
            $ticket = $this->route('ticket');

            $dihapus = count((array) $this->input('hapus_lampiran', []));
            $baru = count((array) $this->file('lampiran', []));
            $sisa = max(0, $ticket->lampiran()->count() - $dihapus);

            if ($sisa + $baru > 3) {
                $validator->errors()->add('lampiran', 'Total lampiran maksimal 3 file. Hapus lampiran lama terlebih dahulu.');
            }
        });
    }
}
