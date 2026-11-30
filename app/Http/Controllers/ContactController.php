<?php

namespace App\Http\Controllers;

use App\Http\Requests\User\StoreContactRequest;
use App\Models\Contact;

class ContactController extends Controller
{
    public function store(StoreContactRequest $request)
    {
        $data = $request->validated();

        Contact::create([
            'name'    => $data['name'],
            'email'   => $data['email'],
            'message' => $data['message'],
            'is_read' => false,
        ]);

        return redirect()
            ->to(route('shop.index') . '#contact-section')
            ->with('success', __('messages.contact_sent_success'));
    }
}
