<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\ContactPage;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function __invoke(): View
    {
        return view('site.pages.contato', [
            'contactPage' => ContactPage::current(),
        ]);
    }
}
