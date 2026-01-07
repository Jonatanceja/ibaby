@extends('_layouts.master')

@section('body')
<section class="container max-w-6xl mx-auto px-6 py-10 md:py-12">
    <div class="flex flex-col-reverse mb-10 lg:flex-row lg:mb-24">
        <div class="mt-8">
            <h1 id="intro-docs-template">Step-by-Step Guide</h1>

            <h2 id="intro-powered-by-jigsaw" class="font-light mt-4">{{ $page->siteDescription }}</h2>

            <p class="text-lg md:max-w-2xl">Dear manufacturing partners, through this document we outline all the steps to ensure the business is a success from beginning to end. Please read and understand any point. We remain at your disposal for any questions or clarifications.</p>

            <div class="flex my-10">
                <a href="/docs/getting-started" title="{{ $page->siteName }} getting started" class="bg-blue-500 hover:bg-blue-600 font-normal text-white hover:text-white rounded-sm mr-4 py-2 px-6">Get Started</a>

                <a href="docs/about-ibaby" title="Jigsaw by Tighten" class="bg-gray-300 hover:bg-gray-600 text-midnight-500 font-normal hover:text-white rounded-sm py-2 px-6">About iBaby</a>
            </div>
        </div>

        <img src="/assets/img/hero-image.svg" alt="{{ $page->siteName }} large logo" class="mx-auto mb-6 lg:mb-0 h-96">
    </div>

    <hr class="block my-8 border lg:hidden">

    <div class="md:flex -mx-4">
    <div class="mb-8 mx-3 px-2 md:w-1/3">
        <img src="/assets/img/icon-window.svg" class="h-12 w-12" alt="window icon">

        <h3 id="intro-laravel" class="text-2xl text-blue-900 mb-0">Submission <br>Guidelines</h3>

        <p>Essential protocols for submitting official documentation, including Commercial Invoices, Packing Lists, and product photography to ensure smooth processing.</p>
        <a href="/docs/submission-guidelines">Read documentation</a>
    </div>

    <div class="mb-8 mx-3 px-2 md:w-1/3">
        <img src="/assets/img/icon-terminal.svg" class="h-12 w-12" alt="terminal icon">

        <h3 id="intro-markdown" class="text-2xl text-blue-900 mb-0">Order confirmation & Production</h3>

        <p>A step-by-step guide covering product configuration, fabric selection, labeling, and the final approval processes required to initiate manufacturing.</p>
        <a href="/docs/order-confirmation-production">Read documentation</a>
    </div>

    <div class="mx-3 px-2 md:w-1/3">
        <img src="/assets/img/icon-stack.svg" class="h-12 w-12" alt="stack icon">

        <h3 id="intro-mix" class="text-2xl text-blue-900 mb-0">About <br>iBaby </h3>

        <p>Learn about our commitment to safety, innovation, and quality control in the manufacturing of ergonomic baby products for modern families.</p>
        <a href="/docs/about-ibaby">Learn about us</a>
    </div>
</div>
</section>
@endsection
