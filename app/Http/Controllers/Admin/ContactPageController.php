<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateContactPageRequest;
use App\Models\ContactPage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactPageController extends Controller
{
    public function edit(): View
    {
        return view('admin.contact.edit', [
            'page' => ContactPage::query()->first() ?? new ContactPage(ContactPage::defaults()),
        ]);
    }

    public function update(UpdateContactPageRequest $request): RedirectResponse
    {
        $page = ContactPage::query()->first() ?? new ContactPage;
        $page->fill($request->validated())->save();

        return redirect()
            ->route('admin.contact.edit')
            ->with('success', 'Textos de contato atualizados.');
    }
}
