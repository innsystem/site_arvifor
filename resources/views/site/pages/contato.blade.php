@extends('site.base')

@section('title', $contactPage->seo_title)

@section('description', $contactPage->seo_description)

@section('image', asset('images/corte-a-laser.jpg'))

@section('content')
    <section class="page-hero page-hero-plain" aria-labelledby="contato-titulo">
        <div class="container-xl">
            <p class="hero-kicker reveal" data-reveal="down">{{ $contactPage->hero_kicker }}</p>
            <h1 class="reveal" id="contato-titulo" data-reveal="up">{{ $contactPage->hero_title }}</h1>
            <p class="page-hero-lead reveal" data-reveal="fade">{{ $contactPage->hero_lead }}</p>
        </div>
    </section>

    <section class="page-body">
        <div class="container-xl">
            <div class="row g-4 g-lg-5">
                <div class="col-lg-5">
                    <ul class="contact-list reveal" data-reveal="left">
                        @if ($settings->displayedContactPhone() !== '')
                        <li>
                            <a href="tel:{{ $settings->telHref($settings->displayedContactPhone()) }}">
                                <i class="bi bi-telephone-fill" aria-hidden="true"></i>
                                {{ $settings->displayedContactPhone() }}
                            </a>
                        </li>
                        @endif
                        @if ($settings->whatsappUrl() !== '')
                        <li>
                            <a href="{{ $settings->whatsappUrl() }}" target="_blank" rel="noopener noreferrer">
                                <i class="bi bi-whatsapp" aria-hidden="true"></i>
                                WhatsApp
                            </a>
                        </li>
                        @endif
                        @if (filled($settings->contact_email))
                        <li>
                            <a href="mailto:{{ $settings->contact_email }}">
                                <i class="bi bi-envelope-fill" aria-hidden="true"></i>
                                {{ $settings->contact_email }}
                            </a>
                        </li>
                        @endif
                        @if ($settings->mapsUrl() !== '')
                        <li>
                            <a href="{{ $settings->mapsUrl() }}" target="_blank" rel="noopener noreferrer">
                                <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>
                                {{ $settings->address }}
                            </a>
                        </li>
                        @endif
                        @if (filled($settings->business_hours))
                        <li>
                            <span>
                                <i class="bi bi-clock-fill" aria-hidden="true"></i>
                                {{ $settings->business_hours }}
                            </span>
                        </li>
                        @endif
                    </ul>
                </div>
                <div class="col-lg-7">
                    <x-site.orcamento-form class="reveal" data-reveal="right" data-reveal-delay="120" />
                </div>
            </div>
        </div>
    </section>
@endsection
