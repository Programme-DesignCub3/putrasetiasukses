<?php

namespace App\Http\Controllers;

use App\Support\SeoMetadataBuilder;
use Illuminate\Contracts\View\View;

class ContactController extends Controller
{
    public function create(SeoMetadataBuilder $metadata): View
    {
        $metadata->build(
            title: __('seo.contact.title').' - '.__('site.company_name'),
            description: __('seo.contact.description'),
            image: asset('assets/og-default.jpg'),
        );

        return view('contact');
    }
}
