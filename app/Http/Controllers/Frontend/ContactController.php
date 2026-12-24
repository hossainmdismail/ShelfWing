<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Requests\StoreContactRequest;
use App\Models\ContactSubmission;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends SiteController
{
    public function show(): View
    {
        return view('pages.contact', [
            ...$this->shared('contact'),
            'interests' => ContactSubmission::interests(),
        ]);
    }

    public function store(StoreContactRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['consent']);
        $data['interest'] = ContactSubmission::interests()[$data['interest']];
        ContactSubmission::create([...$data, 'consented_at' => now()]);

        return redirect()->to(route('contact').'#contact-form')->with('contact_sent', true);
    }
}
