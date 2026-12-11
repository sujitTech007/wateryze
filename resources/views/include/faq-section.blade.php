@php($visibleFaqs = $preview ? array_slice($faqs, 0, 4) : $faqs)

<section class="faq-section">
    <div class="auto-container">
        <h2 class="faq-title">
            {{ $preview ? 'Frequently Asked Questions' : 'Answers to Common Questions' }}
        </h2>
        <p class="text-center text-muted mb-5">
            Quick answers about Wateryze services, subscriptions, and support.
        </p>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                @foreach ($visibleFaqs as $faq)
                    <details class="bg-white border rounded-3 shadow-sm mb-3 p-3">
                        <summary class="fw-bold">{{ $faq['question'] }}</summary>
                        <p class="mb-0 mt-3">{{ $faq['answer'] }}</p>
                    </details>
                @endforeach

                @if ($preview)
                    <div class="text-center mt-4">
                        <a href="{{ route('faq') }}" class="theme-btn style-two">View all FAQs</a>
                    </div>
                @else
                    <p class="text-center mt-4 mb-0">
                        Still have a question? <a href="{{ route('contact') }}">Contact our team</a>.
                    </p>
                @endif
            </div>
        </div>
    </div>
</section>
